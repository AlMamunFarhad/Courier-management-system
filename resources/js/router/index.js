import { createRouter, createWebHistory } from 'vue-router'
import Login from '@/pages/Login.vue'
import Register from '@/pages/Register.vue'
import Dashboard from '@/views/Dashboard.vue'
import CourierPackages from '@/views/CourierPackages.vue'
import TrackPackage from '@/pages/TrackPackage.vue'

const routes = [
  { path: '/', redirect: '/dashboard' },
  {path: '/track', component: TrackPackage },
  { path: '/login', component: Login, meta: { guest: true } },
  { path: '/register', component: Register, meta: { guest: true } },
  { path: '/dashboard', component: Dashboard, meta: { auth: true } },
  { path: '/courier', component: CourierPackages, meta: { auth: true } },
  
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

function isLoggedIn() {
  return !!localStorage.getItem('auth_token')
}

router.beforeEach((to, from, next) => {
  if (to.meta.auth && !isLoggedIn()) {
    return next('/login')
  }
  if (to.meta.guest && isLoggedIn()) {
    return next('/dashboard')
  }
  next()
})

export default router

