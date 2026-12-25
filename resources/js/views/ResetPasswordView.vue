<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import { api } from '@/lib/api'

const route = useRoute()
const router = useRouter()

const email = ref(typeof route.query.email === 'string' ? route.query.email : '')
const token = ref(typeof route.query.token === 'string' ? route.query.token : '')
const password = ref('')
const passwordConfirmation = ref('')
const loading = ref(false)
const error = ref('')
const done = ref(false)

async function handleSubmit() {
  loading.value = true
  error.value = ''
  try {
    await api.post('/reset-password', {
      email: email.value,
      token: token.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
    })
    done.value = true
    setTimeout(() => void router.push('/login'), 1500)
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to reset password.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-kjpa-cream px-4 py-12 font-sans text-kjpa-ink">
    <div class="w-full max-w-md rounded-lg border border-kjpa-border bg-white p-8 shadow-sm">
      <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
        ACCOUNT RECOVERY
      </p>
      <h1 class="mt-2 text-2xl font-bold tracking-tight text-kjpa-ink">Choose a new password.</h1>

      <div v-if="done" class="mt-5 rounded-md border border-emerald-200 bg-emerald-50 p-3.5 text-xs font-medium text-emerald-800">
        Password updated! Redirecting to sign in...
      </div>

      <p v-if="error" class="mt-5 rounded-md border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700">
        {{ error }}
      </p>

      <form v-if="!done" class="mt-6 space-y-4" @submit.prevent="handleSubmit">
        <div>
          <label class="block text-xs font-semibold text-kjpa-ink">Email address</label>
          <input
            v-model="email"
            type="email"
            required
            class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
          />
        </div>
        <div>
          <label class="block text-xs font-semibold text-kjpa-ink">New password</label>
          <input
            v-model="password"
            type="password"
            required
            minlength="8"
            class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
          />
        </div>
        <div>
          <label class="block text-xs font-semibold text-kjpa-ink">Confirm new password</label>
          <input
            v-model="passwordConfirmation"
            type="password"
            required
            minlength="8"
            class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
          />
        </div>
        <button
          type="submit"
          :disabled="loading"
          class="w-full rounded-md bg-primary py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
        >
          {{ loading ? 'Updating...' : 'Reset password' }}
        </button>
      </form>

      <p class="mt-6 text-center text-xs text-kjpa-muted">
        <RouterLink to="/login" class="font-semibold text-primary hover:underline">Back to sign in</RouterLink>
      </p>
    </div>
  </div>
</template>
