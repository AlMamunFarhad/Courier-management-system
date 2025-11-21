<template>
    <div
        class="vh-100 d-flex align-items-center justify-content-center bg-soft"
    >
        <div class="card auth-card shadow-lg rounded-4 overflow-hidden">
            <div class="row g-0">
                <!-- visual panel -->
                <div
                    class="col-md-5 d-none d-md-flex align-items-center justify-content-center visual"
                >
                    <div class="visual-content text-center px-4">
                        <h3 class="text-white mb-3">Welcome Back</h3>
                        <p class="text-white small">Fast. Secure. Smart.</p>
                    </div>
                </div>

                <!-- form panel -->
                <div class="col-md-7 p-4">
                    <div class="p-3">
                        <h4 class="mb-1">Login</h4>
                        <p class="text-muted small mb-4">
                            Sign in to access your dashboard
                        </p>

                        <form @submit.prevent="submitLogin" novalidate>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input
                                    type="email"
                                    v-model="email"
                                    class="form-control form-control-lg"
                                    placeholder="Enter your email"
                                    required
                                />
                            </div>

                            <div class="mb-3 position-relative">
                                <label class="form-label">Password</label>
                                <input
                                    :type="showPassword ? 'text' : 'password'"
                                    v-model="password"
                                    class="form-control form-control-lg"
                                    placeholder="Enter your password"
                                    required
                                />
                                <button
                                    type="button"
                                    class="btn btn-sm btn-link position-absolute top-0 end-0 mt-2 me-2"
                                    @click="togglePassword"
                                >
                                    {{ showPassword ? "Hide" : "Show" }}
                                </button>
                            </div>

                            <div class="d-grid mb-3">
                                <button
                                    class="btn btn-primary btn-lg rounded-pill"
                                    type="submit"
                                    :disabled="loading"
                                >
                                    <span
                                        v-if="loading"
                                        class="spinner-border spinner-border-sm me-2"
                                        role="status"
                                    ></span>
                                    Login
                                </button>
                            </div>

                            <div
                                v-if="error"
                                class="alert alert-danger py-2 small"
                                role="alert"
                            >
                                {{ error }}
                            </div>

                            <div class="text-center small text-muted mt-3">
                                Don't have an account?
                                <a
                                    href="#"
                                    @click.prevent="goRegister"
                                    class="fw-semibold"
                                    >Register</a
                                >
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    name: "login",
    data() {
        return {
            email: "",
            password: "",
            showPassword: false,
            loading: false,
            error: null,
        };
    },
    methods: {
        togglePassword() {
            this.showPassword = !this.showPassword;
        },
        async submitLogin() {
            this.error = null;
            this.loading = true;
            try {
                const res = await axios.post("/login", {
                    email: this.email,
                    password: this.password,
                });
                // success: store token and redirect to dashboard
                localStorage.setItem("auth_token", res.data.token);
                // redirect to dashboard page
                window.location.href = "/dashboard";
            } catch (err) {
                // friendly error
                this.error =
                    err?.response?.data?.message ||
                    "Login failed. Check credentials.";
            } finally {
                this.loading = false;
            }
        },
        goRegister() {
            // simple navigation (no Vue Router)
            window.location.href = "/register";
        },
    },
};
</script>

<style scoped>
.bg-soft {
    background: linear-gradient(120deg, #f3f7ff 0%, #eef7f9 100%);
}
.auth-card {
    max-width: 920px;
    border: none;
}
.visual {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    min-height: 100%;
}
.visual-content h3 {
    font-weight: 700;
}
.form-control-lg {
    border-radius: 12px;
}
.btn-primary {
    background: linear-gradient(90deg, #5b21b6, #0ea5e9);
    border: none;
    box-shadow: 0 6px 20px rgba(14, 165, 233, 0.12);
}
.btn-primary:hover {
    opacity: 0.95;
    transform: translateY(-1px);
    transition: 0.15s;
}
.position-relative .btn-link {
    color: #6b7280;
    text-decoration: none;
}
@media (max-width: 767px) {
    .visual {
        display: none !important;
    }
}
</style>

