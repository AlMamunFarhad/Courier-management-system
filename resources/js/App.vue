<template>
  <div>
    <router-view></router-view>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

// component name
defineOptions({
  name: "App"
})

const router = useRouter()

onMounted(() => {
  const token = localStorage.getItem('auth_token')

  if (token) {
    axios.get('/api/me')
      .then(res => {
      })
      .catch(() => {
        localStorage.removeItem('auth_token')
        router.push('/login')
      })
  }
})
</script>
