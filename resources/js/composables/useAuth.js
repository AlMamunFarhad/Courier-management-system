import { ref } from 'vue';
import axios from '@/plugins/axios';

const user = ref(null);
const loading = ref(false);

export async function fetchUser() {
    loading.value = true;
    try {
        const res = await axios.get('/user'); // Laravel /user API route
        user.value = res.data;
    } catch (err) {
        user.value = null;
    } finally {
        loading.value = false;
    }
}

export function useAuth() {
    return { user, loading, fetchUser };
}
