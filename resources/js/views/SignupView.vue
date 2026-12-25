<script setup lang="ts">
import { ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { ArrowLeft, Eye, EyeOff } from 'lucide-vue-next'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()

const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const showPassword = ref(false)
const error = ref('')
const loading = ref(false)

async function handleSubmit() {
  error.value = ''
  loading.value = true
  try {
    await auth.register(name.value, email.value, password.value, passwordConfirmation.value)
    await router.push('/dashboard')
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to create account.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen grid bg-kjpa-cream font-sans text-kjpa-ink lg:grid-cols-12">
    <aside class="hidden flex-col justify-between bg-[#1C1618] p-12 text-white lg:col-span-5 lg:flex">
      <div>
        <a href="/" class="inline-block">
          <span class="text-2xl font-bold tracking-tight text-white">KJPA</span>
          <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.18em] text-amber-400/80">
            KING JESUS PRAISELAND ASSEMBLY
          </span>
        </a>
      </div>

      <div class="max-w-sm">
        <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-amber-400/80">
          ILORIN, NIGERIA
        </p>
        <h2 class="mt-4 text-4xl font-bold leading-[1.1] tracking-tight text-white">
          Welcome to the KJPA family.
        </h2>
        <p class="mt-4 text-sm leading-relaxed text-white/70">
          Create your account to stay connected with upcoming services, gatherings, and church updates.
        </p>
        <div class="mt-8 h-px w-12 bg-amber-300/60" />
      </div>

      <div class="flex items-center justify-between text-xs text-white/55">
        <span>KJPA &middot; Ilorin, Nigeria</span>
        <a href="/" class="inline-flex items-center gap-1.5 text-white/80 transition-colors hover:text-white">
          <ArrowLeft class="h-3.5 w-3.5" />
          <span>Back to website</span>
        </a>
      </div>
    </aside>

    <main class="flex flex-col items-center justify-center px-6 py-12 lg:col-span-7">
      <div class="w-full max-w-md">
        <div class="mb-6 flex items-center justify-between lg:hidden">
          <a href="/" class="block">
            <span class="text-xl font-bold tracking-tight text-kjpa-ink">KJPA</span>
            <span class="block text-[9px] font-semibold uppercase tracking-[0.16em] text-primary">
              KING JESUS PRAISELAND ASSEMBLY
            </span>
          </a>
          <a href="/" class="inline-flex items-center gap-1 text-xs font-medium text-kjpa-muted hover:text-kjpa-ink">
            <ArrowLeft class="h-3.5 w-3.5" />
            <span>Website</span>
          </a>
        </div>

        <div class="rounded-lg border border-kjpa-border bg-white p-8 shadow-sm">
          <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
            ACCOUNT / REGISTER
          </p>
          <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink">
            Create your account.
          </h1>
          <p class="mt-2 text-sm text-kjpa-muted">
            Fill in your details below to get started.
          </p>

          <p
            v-if="error"
            class="mt-5 rounded-md border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-medium text-red-700"
          >
            {{ error }}
          </p>

          <form class="mt-6 space-y-4" @submit.prevent="handleSubmit">
            <div>
              <label for="name" class="block text-xs font-semibold text-kjpa-ink">Full name</label>
              <input
                id="name"
                v-model="name"
                type="text"
                required
                placeholder="Your full name"
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink placeholder:text-kjpa-muted/60 focus:border-primary focus:outline-none"
              />
            </div>

            <div>
              <label for="email" class="block text-xs font-semibold text-kjpa-ink">Email address</label>
              <input
                id="email"
                v-model="email"
                type="email"
                required
                placeholder="you@example.com"
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink placeholder:text-kjpa-muted/60 focus:border-primary focus:outline-none"
              />
            </div>

            <div>
              <label for="password" class="block text-xs font-semibold text-kjpa-ink">Password</label>
              <div class="relative mt-2">
                <input
                  id="password"
                  v-model="password"
                  :type="showPassword ? 'text' : 'password'"
                  required
                  placeholder="At least 8 characters"
                  class="w-full rounded-md border border-kjpa-border bg-white py-2.5 pl-3.5 pr-10 text-sm text-kjpa-ink placeholder:text-kjpa-muted/60 focus:border-primary focus:outline-none"
                />
                <button
                  type="button"
                  class="absolute inset-y-0 right-0 flex items-center px-3 text-kjpa-muted hover:text-kjpa-ink"
                  :aria-label="showPassword ? 'Hide password' : 'Show password'"
                  @click="showPassword = !showPassword"
                >
                  <EyeOff v-if="showPassword" class="h-4 w-4" />
                  <Eye v-else class="h-4 w-4" />
                </button>
              </div>
            </div>

            <div>
              <label for="password_confirmation" class="block text-xs font-semibold text-kjpa-ink">Confirm password</label>
              <input
                id="password_confirmation"
                v-model="passwordConfirmation"
                :type="showPassword ? 'text' : 'password'"
                required
                placeholder="Re-enter your password"
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink placeholder:text-kjpa-muted/60 focus:border-primary focus:outline-none"
              />
            </div>

            <button
              type="submit"
              :disabled="loading"
              class="w-full rounded-md bg-primary py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
            >
              {{ loading ? 'Creating account...' : 'Create account' }}
            </button>
          </form>

          <p class="mt-6 text-center text-xs text-kjpa-muted">
            Already have an account?
            <RouterLink to="/login" class="font-semibold text-primary hover:underline">Sign in</RouterLink>
          </p>
        </div>
      </div>
    </main>
  </div>
</template>
