<!-- ======================== Topbar.vue ======================== -->
<template>
    <header
        class="topbar d-flex align-items-center justify-content-between px-4 py-2 bg-white border-bottom"
    >
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0">Dashboard</h5>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="ms-auto">
                <button
                    class="btn btn-outline-danger"
                    @click="logout"
                >
                    Logout
                </button>
            </div>
        </div>
    </header>
</template>

<script>
import axios from 'axios';
import { useRouter } from 'vue-router';

export default {
    name: "Topbar",
    setup() {
        const router = useRouter();

        const logout = async () => {
            try {
                await axios.post('/logout', {}, {
                    headers: { Authorization: `Bearer ${localStorage.getItem('auth_token')}` }
                });
                localStorage.removeItem('auth_token');
                router.push('/login'); // redirect to login
            } catch (err) {
                console.error('Logout failed:', err);
            }
        };

        return { logout };
    }
};
</script>

<style scoped>
.topbar {
    position: sticky;
    top: 0;
    z-index: 20;
}
</style>
