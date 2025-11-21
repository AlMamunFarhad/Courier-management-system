<template>
  <div class="vh-100 d-flex align-items-center justify-content-center bg-soft">
    <div class="card auth-card shadow-lg rounded-4 overflow-hidden w-100" style="max-width:920px;">
      <div class="row g-0">
        <div class="col-md-7 p-4">
          <div class="p-3">
            <h4 class="mb-1">Create Account</h4>
            <p class="text-muted small mb-4">Create your account now — quick & secure</p>

            <form @submit.prevent="submitRegister" novalidate>
              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" v-model="name" class="form-control form-control-lg" placeholder="Full name" required />
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" v-model="email" class="form-control form-control-lg" placeholder="Enter your email" required />
              </div>

              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" v-model="password" class="form-control form-control-lg" placeholder="Choose a password" required />
              </div>

              <div class="mb-3">
                <label class="form-label">Role</label>
                <select v-model="role" class="form-select form-select-lg">
                  <option value="">Select role</option>
                  <option value="admin">admin</option>
                  <option value="courier">courier</option>
                </select>
              </div>

              <div class="d-grid mb-3">
                <button class="btn btn-success btn-lg rounded-pill" type="submit" :disabled="loading">
                  <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                  Register
                </button>
              </div>

              <div v-if="error" class="alert alert-danger py-2 small" role="alert">
                {{ error }}
              </div>

              <div class="text-center small text-muted mt-3">
                Already have an account?
                <a href="#" @click.prevent="goLogin" class="fw-semibold">Login</a>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center visual">
          <div class="text-center text-white px-3">
            <h3 class="mb-2">Join the Team</h3>
            <p class="small">Fast setup. Secure access. Happy deliveries.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Register',
  data() {
    return {
      name: '',
      email: '',
      password: '',
      role: '',
      loading: false,
      error: null
    };
  },
  methods: {
    async submitRegister() {
      this.error = null;
      this.loading = true;
      try {
        const res = await axios.post('/register', {
          name: this.name,
          email: this.email,
          password: this.password,
          role: this.role
        });
        // on success redirect to login page
        window.location.href = '/login';
      } catch (err) {
        this.error = err?.response?.data?.message || 'Registration failed';
      } finally {
        this.loading = false;
      }
    },
    goLogin() {
      window.location.href = '/register';
    }
  }
};
</script>

<style scoped>
.bg-soft {
  background: linear-gradient(120deg, #f3f7ff 0%, #eef7f9 100%);
}
.visual {
  background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);
  min-height: 100%;
}
.form-control-lg { border-radius: 12px; }
.btn-success { background: linear-gradient(90deg,#059669,#10b981); border: none; box-shadow: 0 6px 20px rgba(16,185,129,0.12); }
.btn-success:hover { opacity: .95; transform: translateY(-1px); transition: .15s; }
@media (max-width: 767px) {
  .visual { display: none !important; }
}
</style>
