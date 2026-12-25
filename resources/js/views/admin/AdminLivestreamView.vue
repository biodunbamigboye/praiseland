<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { ArrowUpRight, Check, Radio } from 'lucide-vue-next'
import AdminLayout from '@/components/admin/AdminLayout.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { api } from '@/lib/api'

interface LivestreamData {
  id: number
  is_featured: boolean
  title: string
  video_url: string | null
  facebook_page_url: string | null
  featured_at: string | null
}

interface LivestreamContext {
  next_sunday: string
  latest_sermon: string
}

const loading = ref(true)
const saving = ref(false)
const clearing = ref(false)
const showClearModal = ref(false)
const error = ref('')
const viewMode = ref<'form' | 'featured' | 'cleared'>('form')

const livestream = ref<LivestreamData | null>(null)
const context = ref<LivestreamContext>({
  next_sunday: '29 November 2026 · 9:00 a.m. WAT',
  latest_sermon: 'Walking in hope',
})

const form = ref({
  video_url: '',
  title: 'Sunday service',
  facebook_page_url: '',
})

async function loadLivestream() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/livestream')
    livestream.value = response.data.data.livestream
    context.value = response.data.data.context
    form.value = {
      video_url: livestream.value?.video_url || '',
      title: livestream.value?.title || 'Sunday service',
      facebook_page_url: livestream.value?.facebook_page_url || '',
    }
    viewMode.value = livestream.value?.is_featured ? 'featured' : 'form'
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to load livestream settings.'
  } finally {
    loading.value = false
  }
}

async function handleFeature() {
  saving.value = true
  error.value = ''
  try {
    const response = await api.post('/admin/livestream/feature', form.value)
    livestream.value = response.data.data.livestream
    context.value = response.data.data.context
    viewMode.value = 'featured'
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to feature broadcast.'
  } finally {
    saving.value = false
  }
}

async function confirmClear() {
  clearing.value = true
  error.value = ''
  try {
    const response = await api.post('/admin/livestream/clear')
    livestream.value = response.data.data.livestream
    context.value = response.data.data.context
    form.value.video_url = ''
    showClearModal.value = false
    viewMode.value = 'cleared'
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to clear broadcast.'
    showClearModal.value = false
  } finally {
    clearing.value = false
  }
}

onMounted(loadLivestream)
</script>

<template>
  <AdminLayout>
    <div>
      <div v-if="loading" class="h-72 animate-pulse rounded-lg border border-kjpa-border bg-white" />

      <!-- STATE 1: NO BROADCAST FEATURED (FORM) -->
      <template v-else-if="viewMode === 'form'">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / LIVESTREAM
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Put the service in view.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          Feature one active Facebook video. The public page keeps a direct Page fallback.
        </p>

        <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {{ error }}
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">No broadcast featured</h2>
          <p class="mt-1.5 text-xs text-kjpa-muted">
            The website currently shows its between-broadcast state.
          </p>

          <form class="mt-6 space-y-5" @submit.prevent="handleFeature">
            <div>
              <label for="video_url" class="block text-xs font-semibold text-kjpa-ink">
                Active Facebook video URL
              </label>
              <input
                id="video_url"
                v-model="form.video_url"
                type="text"
                placeholder="https://www.facebook.com/.../videos/..."
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink placeholder:text-kjpa-muted/60 focus:border-primary focus:outline-none"
              />
              <p class="mt-1.5 text-[11px] text-kjpa-muted">
                Use the active video URL, not the main Facebook Page address.
              </p>
            </div>

            <div>
              <label for="title" class="block text-xs font-semibold text-kjpa-ink">
                Broadcast title
              </label>
              <input
                id="title"
                v-model="form.title"
                type="text"
                required
                placeholder="Sunday service"
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
              />
            </div>

            <div>
              <label for="facebook_page_url" class="block text-xs font-semibold text-kjpa-ink">
                Facebook Page fallback
              </label>
              <input
                id="facebook_page_url"
                v-model="form.facebook_page_url"
                type="text"
                placeholder="https://www.facebook.com/your-church-page"
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink placeholder:text-kjpa-muted/60 focus:border-primary focus:outline-none"
              />
              <p class="mt-1.5 text-[11px] text-kjpa-muted">
                Direct fallback link shown if the embedded player does not load.
              </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
              <button
                type="submit"
                :disabled="saving"
                class="inline-flex items-center justify-center rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
              >
                {{ saving ? 'Featuring...' : 'Feature broadcast' }}
              </button>
              <a
                href="/watch-live/between-broadcasts"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              >
                <span>View between broadcasts</span>
                <ArrowUpRight class="h-3.5 w-3.5" />
              </a>
            </div>
          </form>
        </section>
      </template>

      <!-- STATE 2: BROADCAST FEATURED -->
      <template v-else-if="viewMode === 'featured'">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / BROADCAST FEATURED
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Broadcast featured.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          The Watch Live page is currently featuring this broadcast.
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <p class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-700">
            <Check class="h-3.5 w-3.5" />
            <span>BROADCAST FEATURED</span>
          </p>

          <h2 class="mt-3 flex items-center gap-2.5 text-xl font-bold tracking-tight text-kjpa-ink">
            <Radio class="h-5 w-5 text-primary" />
            <span>Featured / {{ livestream?.title }}</span>
          </h2>
          <p class="mt-1.5 text-xs text-kjpa-muted">
            The Watch Live page now shows the active player state.
          </p>

          <div class="mt-6">
            <p class="text-xs font-semibold text-kjpa-ink">Featured video</p>
            <div class="mt-2 rounded-md border border-kjpa-border bg-kjpa-cream/40 px-3.5 py-2.5 text-sm text-kjpa-ink break-all">
              {{ livestream?.video_url || 'Facebook video URL pending' }}
            </div>
          </div>

          <p class="mt-5 text-xs text-kjpa-muted">
            When the service ends, clear the feature. The next Sunday and latest message return automatically.
          </p>

          <div class="mt-6 flex flex-wrap items-center gap-3">
            <a
              href="/watch-live"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1.5 rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            >
              <span>View public broadcast</span>
              <ArrowUpRight class="h-3.5 w-3.5" />
            </a>
            <button
              type="button"
              class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              @click="showClearModal = true"
            >
              Clear featured broadcast
            </button>
          </div>
        </section>
      </template>

      <!-- STATE 3: BROADCAST CLEARED -->
      <template v-else>
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / BROADCAST CLEARED
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Back to next Sunday.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          The featured video has been cleared.
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <p class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-700">
            <Check class="h-3.5 w-3.5" />
            <span>BROADCAST CLEARED</span>
          </p>

          <h2 class="mt-3 text-xl font-bold tracking-tight text-kjpa-ink">No broadcast featured</h2>
          <p class="mt-1.5 text-xs text-kjpa-muted">
            The public page returns to the next service and latest message.
          </p>

          <div class="mt-5 space-y-1 text-xs text-kjpa-muted">
            <p>Next Sunday: <span class="font-medium text-kjpa-ink">{{ context.next_sunday }}</span></p>
            <p>Latest message: <span class="font-medium text-kjpa-ink">{{ context.latest_sermon }}</span></p>
            <p>The Facebook Page fallback remains available.</p>
          </div>

          <div class="mt-6 flex flex-wrap items-center gap-3">
            <a
              href="/watch-live/between-broadcasts"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1.5 rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            >
              <span>View between broadcasts</span>
              <ArrowUpRight class="h-3.5 w-3.5" />
            </a>
            <button
              type="button"
              class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              @click="viewMode = 'form'"
            >
              Manage livestream
            </button>
          </div>
        </section>
      </template>

      <ConfirmModal
        :open="showClearModal"
        eyebrow="ADMIN / CLEAR BROADCAST"
        title="Clear the featured broadcast?"
        description="The Watch Live page will immediately return to the between-broadcasts state showing next Sunday and the latest message."
        confirm-label="Clear broadcast"
        variant="destructive"
        :loading="clearing"
        @cancel="showClearModal = false"
        @confirm="confirmClear"
      />
    </div>
  </AdminLayout>
</template>
