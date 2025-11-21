<template>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Tracking</th>
          <th>Sender</th>
          <th>Receiver</th>
          <th>Courier</th>
          <th>Pickup</th>
          <th>Delivery</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(pkg, idx) in packages" :key="pkg.id">
          <td>{{ idx + 1 }}</td>
          <td>
            <div class="fw-bold">{{ pkg.tracking_number }}</div>
          </td>
          <td>{{ pkg.sender_name }}</td>
          <td>{{ pkg.receiver_name }}</td>
          <td>
            <span v-if="pkg.courier">{{ pkg.courier.name || pkg.courier.email }}</span>
            <small v-else class="text-muted">—</small>
          </td>
          <td style="max-width:160px">{{ truncate(pkg.pickup_address) }}</td>
          <td style="max-width:160px">{{ truncate(pkg.delivery_address) }}</td>
          <td><span :class="badgeClass(pkg.status)">{{ pkg.status }}</span></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-primary me-1" @click="$emit('edit-package', pkg)">
              <i class="bi bi-pencil"></i>
            </button>

            <button class="btn btn-sm btn-outline-secondary me-1" @click="$emit('assign-courier', pkg)">
              <i class="bi bi-person-plus"></i>
            </button>

            <button class="btn btn-sm btn-outline-danger me-1" @click="$emit('delete-package', pkg)">
              <i class="bi bi-trash"></i>
            </button>

            <div class="btn-group ms-1" role="group">
              <button v-if="isCourier && isAssignedToMe(pkg)"
                      class="btn btn-sm btn-outline-warning dropdown-toggle"
                      data-bs-toggle="dropdown">Update Status</button>

              <button v-else-if="isAdmin"
                      class="btn btn-sm btn-outline-warning dropdown-toggle"
                      data-bs-toggle="dropdown">Change Status</button>

              <ul v-if="(isCourier && isAssignedToMe(pkg)) || isAdmin" class="dropdown-menu dropdown-menu-end">
                <li v-if="isAdmin"><a class="dropdown-item" href="#" @click.prevent="emitStatus(pkg,'Pending')">Pending</a></li>
                <li><a class="dropdown-item" href="#" @click.prevent="emitStatus(pkg,'In Transit')">In Transit</a></li>
                <li><a class="dropdown-item" href="#" @click.prevent="emitStatus(pkg,'Delivered')">Delivered</a></li>
                <li v-if="isAdmin"><a class="dropdown-item" href="#" @click.prevent="emitStatus(pkg,'Cancelled')">Cancelled</a></li>
              </ul>
            </div>
          </td>
        </tr>

        <tr v-if="!packages || packages.length === 0">
          <td colspan="9" class="text-center text-muted py-4">No packages found</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { computed } from 'vue';
const props = defineProps({
  packages: { type: Array, default: () => [] },
  currentUserRole: { type: String, default: 'admin' },
  currentUserId: { type: [Number, String], default: null }
});
const emit = defineEmits(['edit-package','delete-package','update-status','assign-courier']);

const isAdmin = computed(() => props.currentUserRole === 'admin');
const isCourier = computed(() => props.currentUserRole === 'courier');

function truncate(text = '', n = 60) {
  if (!text) return '';
  return text.length > n ? text.slice(0, n) + '…' : text;
}

function badgeClass(status) {
  if (status === 'Delivered') return 'badge bg-success';
  if (status === 'In Transit') return 'badge bg-warning text-dark';
  if (status === 'Cancelled') return 'badge bg-danger';
  return 'badge bg-secondary';
}
function emitStatus(pkg, status) {
  console.log('emitStatus payload:', pkg, status);
  emit('update-status', { id: pkg.id, status, isAdmin });
}

function isAssignedToMe(pkg) {
  return pkg.courier_id && Number(pkg.courier_id) === Number(props.currentUserId);
}
</script>



<style scoped>
.badge {
    padding: 0.45em 0.6em;
    border-radius: 0.5rem;
}


</style>
