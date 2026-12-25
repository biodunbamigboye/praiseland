<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { CheckCircle2, Upload } from 'lucide-vue-next'
import AdminLayout from '@/components/admin/AdminLayout.vue'
import { api } from '@/lib/api'

const loading = ref(true)
const saving = ref(false)
const error = ref('')
const savedMessage = ref('')
const pastorFile = ref<File | null>(null)
const pastorPreview = ref('/images/public/lead-pastor.jpg')

const form = ref({
  venue_address: '',
  directions_url: '',
  facebook_page_url: '',
  contact_email: '',
  contact_phone: '',
  story_body: '',
  mission_body: '',
  beliefs_body: '',
  pastor_name: 'Prophet Julius Aransola',
  pastor_role: 'Lead pastor',
  pastor_bio: '',
})

async function loadSettings() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/settings')
    const s = response.data.data.settings
    form.value = {
      venue_address: s.venue_address ?? '',
      directions_url: s.directions_url ?? '',
      facebook_page_url: s.facebook_page_url ?? '',
      contact_email: s.contact_email ?? '',
      contact_phone: s.contact_phone ?? '',
      story_body: s.story_body ?? '',
      mission_body: s.mission_body ?? '',
      beliefs_body: s.beliefs_body ?? '',
      pastor_name: s.pastor_name ?? 'Prophet Julius Aransola',
      pastor_role: s.pastor_role ?? 'Lead pastor',
      pastor_bio: s.pastor_bio ?? '',
    }
    pastorPreview.value = s.pastor_image || '/images/public/lead-pastor.jpg'
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to load church settings.'
  } finally {
    loading.value = false
  }
}

function onPastorPhotoChange(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] ?? null
  if (file) {
    pastorFile.value = file
    pastorPreview.value = URL.createObjectURL(file)
  }
}

async function handleSave() {
  saving.value = true
  error.value = ''
  savedMessage.value = ''
  try {
    const payload = new FormData()
    Object.entries(form.value).forEach(([key, val]) => payload.append(key, val))
    if (pastorFile.value) {
      payload.append('pastor_image', pastorFile.value)
    }

    const response = await api.post('/admin/settings', payload, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    pastorPreview.value = response.data.data.settings.pastor_image
    pastorFile.value = null
    savedMessage.value = 'Church settings saved and synced to the public website.'
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to save church settings.'
  } finally {
    saving.value = false
  }
}

onMounted(loadSettings)
</script>

<template>
  <AdminLayout>
    <div>
      <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
        ADMIN / CHURCH SETTINGS
      </p>
      <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
        Official church details.
      </h1>
      <p class="mt-2.5 text-sm text-kjpa-muted">
        Update venue details, About page sections, and Lead Pastor biography. Changes publish immediately.
      </p>

      <div
        v-if="savedMessage"
        class="mt-6 flex items-center gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800"
      >
        <CheckCircle2 class="h-4 w-4 shrink-0" />
        <span>{{ savedMessage }}</span>
      </div>

      <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ error }}
      </p>

      <div v-if="loading" class="mt-8 h-96 animate-pulse rounded-lg border border-kjpa-border bg-white" />

      <form v-else class="mt-8 space-y-6" @submit.prevent="handleSave">
        <!-- Venue & Social -->
        <section class="rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-lg font-bold text-kjpa-ink">Location &amp; Contact</h2>
          <div class="mt-5 grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
              <label class="block text-xs font-semibold text-kjpa-ink">Venue address</label>
              <input
                v-model="form.venue_address"
                type="text"
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Google Maps Directions URL</label>
              <input
                v-model="form.directions_url"
                type="text"
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Official Facebook Page URL</label>
              <input
                v-model="form.facebook_page_url"
                type="text"
                placeholder="https://www.facebook.com/..."
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Contact email</label>
              <input
                v-model="form.contact_email"
                type="email"
                placeholder="info@kjpa.org"
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Contact phone</label>
              <input
                v-model="form.contact_phone"
                type="text"
                placeholder="+234..."
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
          </div>
        </section>

        <!-- About Page Copy -->
        <section class="rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-lg font-bold text-kjpa-ink">About page sections</h2>
          <div class="mt-5 space-y-5">
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Our story</label>
              <textarea
                v-model="form.story_body"
                rows="3"
                placeholder="Church-approved history and milestones..."
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Our mission</label>
              <textarea
                v-model="form.mission_body"
                rows="3"
                placeholder="Official mission statement..."
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Our beliefs</label>
              <textarea
                v-model="form.beliefs_body"
                rows="3"
                placeholder="Church-approved statement of beliefs..."
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
          </div>
        </section>

        <!-- Lead Pastor -->
        <section class="rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-lg font-bold text-kjpa-ink">Lead Pastor profile</h2>
          <div class="mt-5 grid gap-5 md:grid-cols-2">
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Pastor name</label>
              <input
                v-model="form.pastor_name"
                type="text"
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Role / Title</label>
              <input
                v-model="form.pastor_role"
                type="text"
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div class="md:col-span-2">
              <label class="block text-xs font-semibold text-kjpa-ink">Approved biography</label>
              <textarea
                v-model="form.pastor_bio"
                rows="4"
                placeholder="Church-approved biography of the Lead Pastor..."
                class="mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm focus:border-primary focus:outline-none"
              />
            </div>
            <div class="md:col-span-2 flex flex-wrap items-center gap-4">
              <img :src="pastorPreview" alt="Lead pastor portrait" class="h-20 w-16 rounded object-cover grayscale" />
              <label class="inline-flex cursor-pointer items-center gap-2 rounded-md border border-kjpa-border bg-kjpa-cream px-4 py-2 text-xs font-semibold text-kjpa-ink hover:border-kjpa-ink/30">
                <Upload class="h-3.5 w-3.5" />
                <span>Upload approved portrait</span>
                <input type="file" accept="image/*" class="hidden" @change="onPastorPhotoChange" />
              </label>
            </div>
          </div>
        </section>

        <div>
          <button
            type="submit"
            :disabled="saving"
            class="inline-flex items-center justify-center rounded-md bg-primary px-6 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
          >
            {{ saving ? 'Saving...' : 'Save church settings' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>
