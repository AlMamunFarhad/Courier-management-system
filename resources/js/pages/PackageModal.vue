<template>
    <div>
        <div class="modal fade" tabindex="-1" ref="modalEl" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4 shadow-lg">
                    <div class="modal-header border-0">
                        <h5 class="modal-title d-flex align-items-center gap-2">
                            <span
                                v-if="!isEdit"
                                class="badge rounded-pill bg-primary"
                                >New</span
                            >
                            <span v-else class="badge rounded-pill bg-info"
                                >Edit</span
                            >
                            <span class="ms-1">{{
                                isEdit ? "Update Package" : "Create Package"
                            }}</span>
                        </h5>
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary"
                            @click="hide"
                        >
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <form @submit.prevent="submit">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label"
                                        >Tracking Number</label
                                    >
                                    <input
                                        v-model="form.tracking_number"
                                        @input="clearError('tracking_number')"
                                        type="text"
                                        class="form-control form-control-lg rounded"
                                        :class="{
                                            'is-invalid':
                                                errors.tracking_number,
                                        }"
                                        placeholder="e.g. TRK123456"
                                    />
                                    <div class="invalid-feedback">
                                        {{ errors.tracking_number }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label"
                                        >Sender Name</label
                                    >
                                    <input
                                        v-model="form.sender_name"
                                        @input="clearError('sender_name')"
                                        type="text"
                                        class="form-control"
                                        :class="{
                                            'is-invalid': errors.sender_name,
                                        }"
                                    />
                                    <div class="invalid-feedback">
                                        {{ errors.sender_name }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label"
                                        >Receiver Name</label
                                    >
                                    <input
                                        v-model="form.receiver_name"
                                        @input="clearError('receiver_name')"
                                        type="text"
                                        class="form-control"
                                        :class="{
                                            'is-invalid': errors.receiver_name,
                                        }"
                                    />
                                    <div class="invalid-feedback">
                                        {{ errors.receiver_name }}
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label"
                                        >Pickup Address</label
                                    >
                                    <textarea
                                        v-model="form.pickup_address"
                                        @input="clearError('pickup_address')"
                                        rows="2"
                                        class="form-control"
                                        :class="{
                                            'is-invalid': errors.pickup_address,
                                        }"
                                    ></textarea>
                                    <div class="invalid-feedback">
                                        {{ errors.pickup_address }}
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label"
                                        >Delivery Address</label
                                    >
                                    <textarea
                                        v-model="form.delivery_address"
                                        @input="clearError('delivery_address')"
                                        rows="2"
                                        class="form-control"
                                        :class="{
                                            'is-invalid':
                                                errors.delivery_address,
                                        }"
                                    ></textarea>
                                    <div class="invalid-feedback">
                                        {{ errors.delivery_address }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label"
                                        >Assign Courier (optional)</label
                                    >
                                    <select
                                        class="form-select"
                                        v-model="form.courier_id"
                                    >
                                        <option value="">— None —</option>
                                        <option
                                            v-for="c in couriers"
                                            :key="c.id"
                                            :value="c.id"
                                        >
                                            {{ c.name || c.email }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div
                                v-if="generalError"
                                class="alert alert-danger mt-3 small"
                            >
                                {{ generalError }}
                            </div>
                            <div
                                v-if="successMessage"
                                class="alert alert-success mt-3 small"
                            >
                                {{ successMessage }}
                            </div>
                        </div>

                        <div class="modal-footer border-0">
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                @click="hide"
                                :disabled="loading"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="btn btn-primary d-flex align-items-center gap-2"
                                :disabled="loading"
                            >
                                <span
                                    v-if="loading"
                                    class="spinner-border spinner-border-sm"
                                    role="status"
                                    aria-hidden="true"
                                ></span>
                                <span>{{ isEdit ? "Update" : "Create" }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from "vue";
import axios from "@/plugins/axios";

const emit = defineEmits(["saved"]);
const isEdit = ref(false);
const packageId = ref(null);
const form = reactive({
    tracking_number: "",
    sender_name: "",
    receiver_name: "",
    pickup_address: "",
    delivery_address: "",
    courier_id: "",
});
const errors = reactive({});
const loading = ref(false);
const generalError = ref("");
const successMessage = ref("");
const couriers = ref([]);
const bsModal = ref(null);
const modalEl = ref(null);

onMounted(() => {
    // init bootstrap modal if present
    if (window.bootstrap && modalEl.value) {
        bsModal.value = new window.bootstrap.Modal(modalEl.value, {
            keyboard: false,
        });
    }
    fetchCouriers();
});

async function fetchCouriers() {
    try {
        const res = await axios.get("/admin/couriers");
        couriers.value = res.data || [];
    } catch (e) {
        couriers.value = [];
    }
}

function openCreate() {
    reset();
    isEdit.value = false;
    show();
}

function openEdit(pkg) {
    reset();
    isEdit.value = true;
    packageId.value = pkg.id;
    form.tracking_number = pkg.tracking_number ?? "";
    form.sender_name = pkg.sender_name ?? "";
    form.receiver_name = pkg.receiver_name ?? "";
    form.pickup_address = pkg.pickup_address ?? "";
    form.delivery_address = pkg.delivery_address ?? "";
    form.courier_id = pkg.courier_id ?? "";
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

function clearError(field) {
    errors[field] = null;
    generalError.value = "";
    successMessage.value = "";
}

function reset() {
    packageId.value = null;
    Object.keys(errors).forEach((k) => delete errors[k]);
    loading.value = false;
    generalError.value = "";
    successMessage.value = "";
    form.tracking_number = "";
    form.sender_name = "";
    form.receiver_name = "";
    form.pickup_address = "";
    form.delivery_address = "";
    form.courier_id = "";
}

async function submit() {
    // client-side simple validation
    Object.keys(errors).forEach((k) => delete errors[k]);
    generalError.value = "";
    successMessage.value = "";

    if (!form.tracking_number.trim())
        errors.tracking_number = "Tracking number is required.";
    if (!form.sender_name.trim())
        errors.sender_name = "Sender name is required.";
    if (!form.receiver_name.trim())
        errors.receiver_name = "Receiver name is required.";
    if (!form.pickup_address.trim())
        errors.pickup_address = "Pickup address is required.";
    if (!form.delivery_address.trim())
        errors.delivery_address = "Delivery address is required.";
    if (Object.keys(errors).length) return;

    loading.value = true;
    try {
        let res;
        const payload = {
            tracking_number: form.tracking_number,
            sender_name: form.sender_name,
            receiver_name: form.receiver_name,
            pickup_address: form.pickup_address,
            delivery_address: form.delivery_address,
            ...(form.courier_id ? { courier_id: form.courier_id } : {}),
        };

        if (isEdit.value && packageId.value) {
            res = await axios.put(`/packages/${packageId.value}`, payload);
        } else {
            res = await axios.post("/packages", payload);
        }

        successMessage.value =
            res.data?.message || (isEdit.value ? "Updated" : "Created");
        emit("saved", res.data.data ?? res.data);
        setTimeout(() => {
            hide();
            reset();
        }, 600);
    } catch (err) {
        if (err.response && err.response.status === 422) {
            const respErrors = err.response.data.errors || {};
            Object.keys(respErrors).forEach((f) => {
                errors[f] = Array.isArray(respErrors[f])
                    ? respErrors[f].join(" ")
                    : respErrors[f];
            });
        } else {
            generalError.value =
                err.response?.data?.message || "Server error. Try again.";
        }
    } finally {
        loading.value = false;
    }
}

// expose openEdit/openCreate to parent via ref
defineExpose({ openCreate, openEdit, modalEl });
</script>

<style scoped>
.modal-content {
    border-radius: 18px;
}
.modal .form-control:focus {
    box-shadow: none;
    border-color: #5b8def;
}
.badge {
    font-size: 0.75rem;
    padding: 0.45rem 0.6rem;
}
</style>
