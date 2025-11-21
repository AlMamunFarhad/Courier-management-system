<template>
  <div class="dashboard-root d-flex vh-100">
    <sidebar class="flex-shrink-0"></sidebar>
    <div class="flex-grow-1 overflow-auto">
      <topbar></topbar>
      <main class="p-4">
        <div class="container-fluid">
          <div class="row g-3 mb-4">
            <stats-card title="Total Packages" :value="stats.total" icon="box"></stats-card>
            <stats-card title="In Transit" :value="stats.in_transit" icon="truck"></stats-card>
            <stats-card title="Delivered" :value="stats.delivered" icon="check-circle"></stats-card>
            <stats-card title="Cancelled" :value="stats.cancelled" icon="x-circle"></stats-card>
          </div>

          <div class="d-flex align-items-center justify-content-between mb-3 gap-3">
            <div class="d-flex gap-2">
              <button
                v-if="isAdmin"
                class="btn btn-primary btn-sm rounded-pill"
                @click="openCreate"
              >
                Create Package
              </button>
            </div>
            <div class="d-flex align-items-center gap-2">
              <input
                v-model="search"
                @input="fetchPackages"
                placeholder="Search by tracking number or name"
                class="form-control"
                style="min-width: 320px"
              />
            </div>
          </div>

          <packages-table
            :packages="packages"
            :currentUserRole="userRole"
            :currentUserId="userId"
            @update-status="handleStatusUpdate"
            @edit-package="openEditModal"
            @delete-package="confirmDelete"
            @assign-courier="openAssignCourier"
          ></packages-table>
        </div>
      </main>

      <package-modal ref="packageModal" @saved="onSaved"></package-modal>
      <assign-courier-modal ref="assignModal" @assigned="onAssigned"></assign-courier-modal>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from "vue";
import axios from "@/plugins/axios";
import { useRouter } from "vue-router";
import { useAuth } from "@/composables/useAuth";

import Sidebar from "@/pages/Sidebar.vue";
import Topbar from "@/pages/Topbar.vue";
import StatsCard from "@/pages/StatsCard.vue";
import PackagesTable from "@/pages/PackagesTable.vue";
import PackageModal from "@/pages/PackageModal.vue";
import AssignCourierModal from "@/pages/AssignCourierModal.vue";

const router = useRouter();
const { user, fetchUser: getUser } = useAuth();

const userRole = ref("admin");
const userId = ref(null);

const stats = reactive({ total: 0, in_transit: 0, delivered: 0, cancelled: 0 });
const packages = ref([]);
const search = ref("");

const packageModal = ref(null);
const assignModal = ref(null);

const isAdmin = computed(() => userRole.value === "admin");
const isCourier = computed(() => userRole.value === "courier");

// Initialize user info and data
onMounted(async () => {
  await getUser();
  if (user.value) {
    userRole.value = user.value.role || "admin";
    userId.value = user.value.id || null;
  }

  await loadStats();
  await fetchPackages();
});

// --- Methods ---
async function loadStats() {
  try {
    const res = await axios.get("/reports/status");
    const arr = res.data || [];
    const map = { Pending: 0, "In Transit": 0, Delivered: 0, Cancelled: 0 };
    let total = 0;
    arr.forEach((r) => {
      map[r.status] = Number(r.total) || 0;
      total += Number(r.total) || 0;
    });
    stats.total = total;
    stats.in_transit = map["In Transit"] || 0;
    stats.delivered = map["Delivered"] || 0;
    stats.cancelled = map["Cancelled"] || 0;
  } catch (e) {
    console.error("loadStats error", e);
  }
}

let fetchTimeout = null;
async function fetchPackages() {
  if (fetchTimeout) clearTimeout(fetchTimeout);
  fetchTimeout = setTimeout(async () => {
    try {
      const res = await axios.get("/packages", { params: { q: search.value } });
      packages.value = res.data.data || res.data || [];
    } catch (err) {
      if (err.response?.status === 401) {
        localStorage.removeItem("auth_token");
        router.push("/login");
      } else {
        console.error(err);
      }
    }
  }, 220);
}

// Modals
function openCreate() { packageModal.value.openCreate(); }
function openEditModal(pkg) { packageModal.value.openEdit(pkg); }
function openAssignCourier(pkg) { assignModal.value.open(pkg); }
async function onSaved() { await refresh(); }
async function onAssigned() { await refresh(); }
async function refresh() { await loadStats(); await fetchPackages(); }

// --- Status update ---
async function handleStatusUpdate(payload) {
  try {
    // Single route, controller will check role
    await axios.post(`/packages/${payload.id}/status`, { status: payload.status });
    await refresh();
  } catch (e) {
    console.error("Update status failed:", e);
    alert(e.response?.data?.message || "Failed to update status");
  }
}

// --- Delete package ---
async function confirmDelete(pkg) {
  if (!confirm(`Delete package ${pkg.tracking_number}?`)) return;
  try {
    await axios.delete(`/packages/${pkg.id}`);
    await refresh();
  } catch (e) {
    console.error(e);
    alert("Failed to delete package");
  }
}
</script>


<style scoped>
.dashboard-root {
    background: #f6f8fb;
}
.main {
    padding: 2rem;
}
</style>
