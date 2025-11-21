<template>
    <div class="col-md-3">
    <div class="card p-3">
        <div class="d-flex align-items-center gap-3">
            <div class="display-6">
                <i :class="iconClass"></i>
            </div>
            <div>
                <div class="small text-muted">{{ title }}</div>
                <div class="h5 mb-0">{{ value }}</div>
            </div>
        </div>
    </div>
    </div>
</template>

<script setup>
import { computed } from "vue";
const props = defineProps({
    title: String,
    value: [Number, String],
    icon: String,
    color: { type: String, default: "primary" },
});

const iconClass = computed(() => {
    // If you want you can use bootstrap icons classes
    const map = {
        box: "bi bi-box",
        truck: "bi bi-truck",
        "check-circle": "bi bi-check-circle",
        "x-circle": "bi bi-x-circle",
    };
    return map[props.icon] || "bi bi-info-circle";
});
</script>

<style scoped>
.card {
    border-radius: 12px;
}
.bg-primary {
    background: linear-gradient(135deg, #6366f1, #06b6d4);
}
.bg-warning {
    background: linear-gradient(135deg, #f59e0b, #f97316);
}
.bg-success {
    background: linear-gradient(135deg, #10b981, #059669);
}
.bg-danger {
    background: linear-gradient(135deg, #ef4444, #f97316);
}
</style>
