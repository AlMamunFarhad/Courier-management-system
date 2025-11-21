<template>
    <div>
        <div class="modal fade" tabindex="-1" ref="modalEl">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title">Assign Courier</h6>
                        <button
                            class="btn btn-sm btn-outline-secondary"
                            @click="hide"
                        >
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div v-if="loading" class="text-center py-3">
                            Loading...
                        </div>

                        <div v-else>
                            <div class="mb-3">
                                <label class="form-label">Select Courier</label>
                                <select
                                    class="form-select"
                                    v-model="selectedCourier"
                                >
                                    <option value="">— choose —</option>
                                    <option
                                        v-for="c in couriers"
                                        :key="c.id"
                                        :value="c.id"
                                    >
                                        {{ c.name || c.email }}
                                    </option>
                                </select>
                            </div>

                            <div v-if="error" class="alert alert-danger small">
                                {{ error }}
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button
                            class="btn btn-outline-secondary"
                            @click="hide"
                            :disabled="busy"
                        >
                            Cancel
                        </button>
                        <button
                            class="btn btn-primary"
                            @click="assign"
                            :disabled="busy || !selectedCourier"
                        >
                            <span
                                v-if="busy"
                                class="spinner-border spinner-border-sm me-2"
                            ></span>
                            Assign
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "@/plugins/axios";
const emit = defineEmits(["assigned"]);
const modalEl = ref(null);
const bsModal = ref(null);
const couriers = ref([]);
const selectedCourier = ref("");
const pkgId = ref(null);
const busy = ref(false);
const loading = ref(false);
const error = ref("");

onMounted(() => {
    if (window.bootstrap && modalEl.value)
        bsModal.value = new window.bootstrap.Modal(modalEl.value, {
            keyboard: false,
        });
});

async function open(pkg) {
    pkgId.value = pkg.id;
    selectedCourier.value = pkg.courier_id || "";
    error.value = "";
    await loadCouriers();
    show();
}

function show() {
    if (bsModal.value) bsModal.value.show();
    else {
        modalEl.value.classList.add("show");
        modalEl.value.style.display = "block";
        document.body.classList.add("modal-open");
    }
}
function hide() {
    if (bsModal.value) bsModal.value.hide();
    else {
        modalEl.value.classList.remove("show");
        modalEl.value.style.display = "none";
        document.body.classList.remove("modal-open");
    }
}

async function loadCouriers() {
    loading.value = true;
    try {
        const res = await axios.get("/admin/couriers");
        couriers.value = res.data || [];
    } catch (e) {
        couriers.value = [];
    } finally {
        loading.value = false;
    }
}

async function assign() {
    if (!pkgId.value || !selectedCourier.value) return;
    busy.value = true;
    error.value = "";
    try {
        const res = await axios.post(`/packages/${pkgId.value}/assign`, {
            courier_id: selectedCourier.value,
        });
        emit("assigned", res.data.data ?? res.data);
        hide();
    } catch (err) {
        error.value = err.response?.data?.message || "Failed to assign courier";
    } finally {
        busy.value = false;
    }
}

defineExpose({ open });
</script>
