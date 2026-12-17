<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { api } from '@/lib/api'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

const overview = ref<{ total_users: number; admin_users: number } | null>(null)

onMounted(async () => {
  const response = await api.get('/admin/overview')
  overview.value = response.data.data
})

async function handleLogout() {
  await auth.logout()
  await router.push('/login')
}
</script>

<template>
  <div class="min-h-screen bg-slate-50">
    <header class="border-b border-slate-200 bg-slate-900 text-white">
      <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <span class="text-lg font-bold">KJPA Admin</span>
        <div class="flex items-center gap-4 text-sm">
          <a href="/" class="text-slate-300 hover:text-white">Public Site</a>
          <RouterLink to="/dashboard" class="text-slate-300 hover:text-white">User Dashboard</RouterLink>
          <button type="button" class="rounded-lg border border-slate-700 px-3 py-1.5 hover:bg-slate-800" @click="handleLogout">
            Sign Out
          </button>
        </div>
      </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">
      <h1 class="text-2xl font-bold text-slate-900">Admin Dashboard</h1>
      <p class="mt-2 text-slate-600">Protected by Laravel Sanctum and the Admin middleware.</p>

      <div v-if="overview" class="mt-8 grid gap-6 sm:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6">
          <p class="text-sm font-medium text-slate-500">Total Users</p>
          <p class="mt-2 text-3xl font-bold text-slate-900">{{ overview.total_users }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6">
          <p class="text-sm font-medium text-slate-500">Admins</p>
          <p class="mt-2 text-3xl font-bold text-slate-900">{{ overview.admin_users }}</p>
        </div>
      </div>
    </main>
  </div>
</template>
