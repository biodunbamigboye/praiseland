<script setup lang="ts">
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const showSignOutModal = ref(false)
const signingOut = ref(false)

async function confirmLogout() {
  signingOut.value = true
  try {
    await auth.logout()
    showSignOutModal.value = false
    await router.push('/login')
  } finally {
    signingOut.value = false
  }
}
</script>

<template>
  <div class="min-h-screen bg-kjpa-cream font-sans text-kjpa-ink">
    <header class="border-b border-kjpa-border bg-white">
      <div class="container flex h-20 items-center justify-between">
        <div>
          <span class="text-lg font-bold tracking-tight text-kjpa-ink">KJPA</span>
          <span class="block text-[9px] font-semibold uppercase tracking-[0.14em] text-primary">
            MEMBER PORTAL
          </span>
        </div>
        <div class="flex items-center gap-5 text-xs font-semibold">
          <a href="/" class="text-kjpa-muted transition-colors hover:text-kjpa-ink">Public Site</a>
          <RouterLink
            v-if="auth.user?.is_admin"
            to="/admin-dashboard"
            class="text-primary hover:underline"
          >
            Content Studio
          </RouterLink>
          <button
            type="button"
            class="rounded-md border border-kjpa-border bg-white px-4 py-2 text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
            @click="showSignOutModal = true"
          >
            Sign Out
          </button>
        </div>
      </div>
    </header>

    <main class="container py-12">
      <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">MEMBER DASHBOARD</p>
      <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink">
        Welcome, {{ auth.user?.name }}.
      </h1>
      <p class="mt-2 text-sm text-kjpa-muted">
        You are signed in to King Jesus Praiseland Assembly.
      </p>
    </main>

    <ConfirmModal
      :open="showSignOutModal"
      eyebrow="ACCOUNT / SIGN OUT"
      title="Sign out of KJPA?"
      description="You will be returned to the sign-in screen."
      confirm-label="Sign out"
      :loading="signingOut"
      @cancel="showSignOutModal = false"
      @confirm="confirmLogout"
    />
  </div>
</template>
