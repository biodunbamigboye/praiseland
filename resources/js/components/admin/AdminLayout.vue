<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import { ArrowUpRight, LogOut, Menu, X } from 'lucide-vue-next'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const mobileOpen = ref(false)
const showSignOutModal = ref(false)
const signingOut = ref(false)

const navItems = [
  { num: '01', label: 'Overview', to: '/admin-dashboard', matchPrefix: false },
  { num: '02', label: 'Schedule', to: '/admin-dashboard/schedule', matchPrefix: true },
  { num: '03', label: 'Livestream', to: '/admin-dashboard/livestream', matchPrefix: true },
  { num: '04', label: 'Sermons', to: '/admin-dashboard/sermons', matchPrefix: true },
  { num: '05', label: 'Blog', to: '/admin-dashboard/blog', matchPrefix: true },
  { num: '06', label: 'Visitors', to: '/admin-dashboard/visitors', matchPrefix: true },
  { num: '07', label: 'Settings', to: '/admin-dashboard/settings', matchPrefix: true },
]

function isActive(item: (typeof navItems)[number]) {
  if (!item.matchPrefix) {
    return route.path === item.to
  }
  return route.path === item.to || route.path.startsWith(item.to + '/')
}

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
  <div class="min-h-screen flex bg-[#F7F6F5] font-sans text-kjpa-ink">
    <!-- Mobile top bar -->
    <div class="fixed inset-x-0 top-0 z-30 flex items-center justify-between bg-[#1C1618] px-4 py-3 text-white lg:hidden">
      <div>
        <p class="text-base font-bold tracking-tight">KJPA</p>
        <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-amber-400/80">Content Studio</p>
      </div>
      <button
        type="button"
        class="rounded p-2 text-white/80 hover:bg-white/10"
        @click="mobileOpen = !mobileOpen"
      >
        <X v-if="mobileOpen" class="h-5 w-5" />
        <Menu v-else class="h-5 w-5" />
      </button>
    </div>

    <!-- Sidebar -->
    <aside
      :class="[
        'no-scrollbar fixed inset-y-0 left-0 z-40 flex w-60 flex-col overflow-y-auto bg-[#1C1618] px-4 py-6 text-white transition-transform lg:translate-x-0',
        mobileOpen ? 'translate-x-0' : '-translate-x-full',
      ]"
    >
      <div class="px-3">
        <RouterLink to="/admin-dashboard" class="block">
          <span class="text-xl font-bold tracking-tight text-white">KJPA</span>
          <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.16em] text-amber-400/80">
            CONTENT STUDIO
          </span>
        </RouterLink>
      </div>

      <nav class="mt-6 flex-1 space-y-1" aria-label="Admin Studio navigation">
        <RouterLink
          v-for="item in navItems"
          :key="item.to"
          :to="item.to"
          :class="[
            'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
            isActive(item)
              ? 'bg-primary text-white shadow-sm'
              : 'text-white/80 hover:bg-white/5 hover:text-white',
          ]"
          @click="mobileOpen = false"
        >
          <span
            :class="[
              'text-[11px] font-semibold tabular-nums',
              isActive(item) ? 'text-white/90' : 'text-amber-400/75',
            ]"
          >
            {{ item.num }}
          </span>
          <span>{{ item.label }}</span>
        </RouterLink>

        <a
          href="/"
          target="_blank"
          rel="noopener noreferrer"
          class="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium text-white/80 transition-colors hover:bg-white/5 hover:text-white"
        >
          <ArrowUpRight class="h-3.5 w-3.5 text-amber-400/75" />
          <span>View website</span>
        </a>
      </nav>

      <div class="mt-5 border-t border-white/10 px-3 pt-4">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-amber-400/80">
          WORKSPACE
        </p>
        <p class="mt-1.5 text-xs text-white/65">
          {{ auth.user?.name || 'KJPA Admin' }}
        </p>
        <p class="text-[11px] text-white/45 truncate">
          {{ auth.user?.email }}
        </p>
        <button
          type="button"
          class="mt-4 inline-flex items-center gap-2 text-xs font-medium text-white/70 transition-colors hover:text-white"
          @click="showSignOutModal = true"
        >
          <LogOut class="h-3.5 w-3.5" />
          <span>Sign out</span>
        </button>
      </div>
    </aside>

    <!-- Mobile backdrop -->
    <div
      v-if="mobileOpen"
      class="fixed inset-0 z-30 bg-black/50 lg:hidden"
      @click="mobileOpen = false"
    />

    <!-- Main Content -->
    <main class="flex-1 pt-16 lg:pl-60 lg:pt-0">
      <div class="container py-10 md:py-12">
        <slot />
      </div>
    </main>

    <ConfirmModal
      :open="showSignOutModal"
      eyebrow="WORKSPACE / SIGN OUT"
      title="Sign out of Content Studio?"
      description="You will need to sign in again to manage schedules, livestreams, sermons, and blog posts."
      confirm-label="Sign out"
      variant="primary"
      :loading="signingOut"
      @cancel="showSignOutModal = false"
      @confirm="confirmLogout"
    />
  </div>
</template>
