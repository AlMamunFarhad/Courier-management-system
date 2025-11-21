<template>
  <div class="container mt-5">
    <h2>Track Your Package</h2>

    <div class="mb-3">
      <input
        type="text"
        v-model="trackingNumber"
        class="form-control"
        placeholder="Enter tracking number"
      />
    </div>

    <button class="btn btn-primary" @click="trackPackage" :disabled="loading">
      <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
      Track
    </button>

    <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>

    <div v-if="trackingPackage" class="card mt-3">
      <div class="card-body">
        <h5 class="card-title">Status: {{ trackingPackage.status }}</h5>
        <p class="card-text">
          <strong>Tracking Number:</strong> {{ trackingPackage.tracking_number }}<br>
          <strong>Sender:</strong> {{ trackingPackage.sender_name }}<br>
          <strong>Receiver:</strong> {{ trackingPackage.receiver_name }}<br>
          <strong>Pickup:</strong> {{ trackingPackage.pickup_address }}<br>
          <strong>Delivery:</strong> {{ trackingPackage.delivery_address }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const trackingNumber = ref('');
const trackingPackage = ref(null);
const error = ref('');
const loading = ref(false);

async function trackPackage() {
  if (!trackingNumber.value) {
    error.value = 'Please enter a tracking number';
    return;
  }

  loading.value = true;
  error.value = '';
  trackingPackage.value = null;

  try {
    const res = await axios.get(`/track/${trackingNumber.value}`);
    trackingPackage.value = res.data;
  } catch (e) {
    error.value = e.response?.data?.message || 'Tracking failed';
  } finally {
    loading.value = false;
  }
}
</script>

<style scoped>
.container {
  max-width: 600px;
}
</style>

