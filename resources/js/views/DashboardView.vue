<script setup lang="ts">
import { useRouter, RouterLink } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

async function handleLogout() {
  await auth.logout()
  await router.push('/login')
}
</script>

<template>
  <div class="min-h-screen bg-slate-50">
    <header class="border-b border-slate-200 bg-white">
      <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <span class="text-lg font-bold text-slate-900">KJPA Dashboard</span>
        <div class="flex items-center gap-4 text-sm">
          <a href="/" class="text-slate-600 hover:text-slate-900">Public Site</a>
          <RouterLink v-if="auth.user?.is_admin" to="/admin-dashboard" class="font-medium text-indigo-600 hover:underline">
            Admin Dashboard
          </RouterLink>
          <button type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 text-slate-700 hover:bg-slate-50" @click="handleLogout">
            Sign Out
          </button>
        </div>
      </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">
      <h1 class="text-2xl font-bold text-slate-900">Welcome, {{ auth.user?.name }}</h1>
      <p class="mt-2 text-slate-600">This is the authenticated Vue 3 user web app dashboard.</p>
    </main>
  </div>
</template>
