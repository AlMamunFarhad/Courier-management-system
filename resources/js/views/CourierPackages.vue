<template>
    <div class="container mt-4">
        <h4>My Assigned Packages</h4>

        <div v-if="loading" class="py-3">Loading...</div>

        <div v-else>
            <ul class="list-group">
                <li
                    v-for="p in filteredPackages"
                    :key="p.id"
                    class="list-group-item d-flex justify-content-between align-items-start"
                >
                    <div>
                        <div class="fw-bold">
                            {{ p.tracking_number }}
                            <small class="text-muted">#{{ p.id }}</small>
                        </div>
                        <div>
                            <small
                                >{{ p.sender_name }} →
                                {{ p.receiver_name }}</small
                            >
                        </div>
                        <div>
                            <small>{{
                                truncate(p.delivery_address, 80)
                            }}</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="mb-2">
                            <span :class="badgeClass(p.status)">{{
                                p.status
                            }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button
                                v-if="p.status !== 'In Transit'"
                                class="btn btn-sm btn-outline-warning"
                                @click="updateStatus(p, 'In Transit')"
                            >
                                Mark In Transit
                            </button>
                            <button
                                v-if="p.status !== 'Delivered'"
                                class="btn btn-sm btn-success"
                                @click="updateStatus(p, 'Delivered')"
                            >
                                Mark Delivered
                            </button>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import axios from "@/plugins/axios";
import { useRouter } from "vue-router";
import { useAuth } from "@/composables/useAuth";

const router = useRouter();
const { user, fetchUser } = useAuth();

const packages = ref([]);
const loading = ref(false);
const search = ref("");

// fetch user and redirect if not courier
onMounted(async () => {
    await fetchUser();
    if (!user.value) {
        return router.push("/login");
    }

    if (user.value.role !== "courier") {
        // prevent non-courier from accessing this page
        return router.push("/dashboard");
    }

    await loadPackages();
});

// --- computed for filtering/search if needed
const filteredPackages = computed(() => {
    const q = (search.value || "").toLowerCase().trim();
    if (!q) return packages.value;
    return packages.value.filter((p) => {
        return (
            String(p.tracking_number || "")
                .toLowerCase()
                .includes(q) ||
            String(p.sender_name || "")
                .toLowerCase()
                .includes(q) ||
            String(p.receiver_name || "")
                .toLowerCase()
                .includes(q)
        );
    });
});

// --- helpers ---
function truncate(s, n = 60) {
    if (!s) return "";
    return s.length > n ? s.slice(0, n) + "…" : s;
}

function badgeClass(status) {
    if (status === "Delivered") return "badge bg-success";
    if (status === "In Transit") return "badge bg-warning text-dark";
    if (status === "Cancelled") return "badge bg-danger";
    return "badge bg-secondary";
}

// --- API calls ---
async function loadPackages() {
    loading.value = true;
    try {
        const res = await axios.get("/my-packages"); // backend returns only assigned packages
        packages.value = res.data || [];
    } catch (e) {
        console.error(e);
        alert("Failed to load packages");
    } finally {
        loading.value = false;
    }
}

async function updateStatus(pkg, status) {
    try {
        // role-aware endpoint: backend ensures courier can update only their packages
        await axios.put(`/packages/${pkg.id}/status`, { status });
        await loadPackages();
    } catch (e) {
        console.error(e);
        alert(e.response?.data?.message || "Failed to update status");
    }
}
</script>

<style scoped>
.badge {
    padding: 0.35em 0.6em;
    font-size: 0.85em;
}
</style>
