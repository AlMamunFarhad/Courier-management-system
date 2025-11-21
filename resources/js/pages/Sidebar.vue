<!-- ======================== Sidebar.vue ======================== -->
<template>
    <aside class="sidebar d-flex flex-column p-3 vh-100 position-sticky top-0">
        <div class="brand d-flex align-items-center mb-4">
            <div
                class="logo rounded-circle d-flex align-items-center justify-content-center me-2"
            >
                📦
            </div>
            <div>
                <h5 class="mb-0">CourierSys</h5>
                <small class="text-muted">Admin Panel</small>
            </div>
        </div>

        <nav class="nav flex-column gap-2">
            <a
                href="/dashboard"
                class="nav-link d-flex align-items-center p-2 rounded"
                :class="{ active: isActive('/dashboard') }"
                >📦 Packages</a
            >
            <a
                href="/track"
                class="nav-link d-flex align-items-center p-2 rounded"
                >📈 Track</a
            >
        </nav>
    </aside>
</template>

<script>
export default {
    name: "Sidebar",
    methods: {
        isActive(path) {
            return window.location.pathname === path;
        },
    },
};
</script>

<style scoped>
.sidebar {
    width: 260px;
    background: white;
    border-right: 1px solid rgba(15, 23, 42, 0.03);
}
.logo {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: white;
}
.nav-link {
    color: #334155;
    text-decoration: none;
}
.nav-link.active {
    background: linear-gradient(90deg, #eef2ff, #eef8ff);
    font-weight: 600;
}
</style>
