<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import { ArrowLeft } from 'lucide-vue-next'
import { api } from '@/lib/api'

const email = ref('')
const loading = ref(false)
const message = ref('')
const debugResetUrl = ref<string | null>(null)
const error = ref('')

async function handleSubmit() {
  loading.value = true
  error.value = ''
  message.value = ''
  debugResetUrl.value = null
  try {
    const response = await api.post('/forgot-password', { email: email.value })
    message.value = response.data.message
    debugResetUrl.value = response.data.data?.reset_url ?? null
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to process request.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-kjpa-cream px-4 py-12 font-sans text-kjpa-ink">
    <div class="w-full max-w-md rounded-lg border border-kjpa-border bg-white p-8 shadow-sm">
      <RouterLink to="/login" class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted hover:text-kjpa-ink">
        <ArrowLeft class="h-3.5 w-3.5" />
        <span>Back to sign in</span>
      </RouterLink>

      <p class="mt-5 text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
        ACCOUNT RECOVERY
      </p>
      <h1 class="mt-2 text-2xl font-bold tracking-tight text-kjpa-ink">Reset your password.</h1>
      <p class="mt-2 text-sm text-kjpa-muted">
        Enter your account email and we'll prepare a password reset link.
      </p>

      <div v-if="message" class="mt-5 rounded-md border border-emerald-200 bg-emerald-50 p-3.5 text-xs text-emerald-800">
        <p class="font-medium">{{ message }}</p>
        <a v-if="debugResetUrl" :href="debugResetUrl" class="mt-2 inline-block font-semibold text-primary underline">
          Open local reset link &rarr;
        </a>
      </div>

      <p v-if="error" class="mt-5 rounded-md border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700">
        {{ error }}
      </p>

      <form class="mt-6 space-y-4" @submit.prevent="handleSubmit">
        <div>
          <label for="email" class="block text-xs font-semibold text-kjpa-ink">Email address</label>
          <input
            id="email"
            v-model="email"
            type="email"
            required
            placeholder="admin@kjpa.org"
            class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
          />
        </div>
        <button
          type="submit"
          :disabled="loading"
          class="w-full rounded-md bg-primary py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
        >
          {{ loading ? 'Sending...' : 'Send reset link' }}
        </button>
      </form>
    </div>
  </div>
</template>
