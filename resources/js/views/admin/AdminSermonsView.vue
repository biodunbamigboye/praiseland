<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { ArrowLeft, ArrowUpRight, Check, Plus, Trash2, Upload } from 'lucide-vue-next'
import AdminLayout from '@/components/admin/AdminLayout.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { api } from '@/lib/api'

interface Sermon {
  id: number
  slug: string
  title: string
  preached_at: string
  date_display: string
  date_short: string
  speaker: string | null
  description: string | null
  youtube_url: string | null
  audio_path: string | null
  audio_filename: string | null
  duration_label: string | null
  has_video: boolean
  has_audio: boolean
  format_label: string
  status: 'draft' | 'published'
  public_url: string
}

const sermons = ref<Sermon[]>([])
const loading = ref(true)
const saving = ref(false)
const deleting = ref(false)
const error = ref('')

const viewMode = ref<'list' | 'form' | 'draft_saved' | 'published'>('list')
const editingId = ref<number | null>(null)
const activeSermon = ref<Sermon | null>(null)
const showPublishModal = ref(false)
const sermonToDelete = ref<Sermon | null>(null)
const audioFile = ref<File | null>(null)
const coverFile = ref<File | null>(null)
const coverFilename = ref('')
const clearAudio = ref(false)

const form = ref({
  title: '',
  preached_at: new Date().toISOString().slice(0, 10),
  speaker: 'Prophet Julius Aransola',
  description: '',
  youtube_url: '',
  audio_filename: '',
  duration_label: '',
})

const hasVideoInput = computed(() => form.value.youtube_url.trim().length > 0)
const hasAudioInput = computed(
  () => !clearAudio.value && (audioFile.value !== null || form.value.audio_filename.trim().length > 0),
)
const readyToPublish = computed(() => hasVideoInput.value || hasAudioInput.value)

const readinessMessage = computed(() => {
  if (hasVideoInput.value && hasAudioInput.value) {
    return {
      ok: true,
      line1: 'Ready to publish: YouTube video and audio attached',
      line2: 'Public actions: Watch and Listen will both be shown.',
    }
  }
  if (hasAudioInput.value) {
    return {
      ok: true,
      line1: 'Ready to publish: audio attached',
      line2: 'Public actions: Listen only · Watch will be hidden.',
    }
  }
  if (hasVideoInput.value) {
    return {
      ok: true,
      line1: 'Ready to publish: YouTube video supplied',
      line2: 'Public actions: Watch only · Listen will be hidden.',
    }
  }
  return {
    ok: false,
    line1: 'Add a YouTube URL or attach an audio file to publish',
    line2: 'You can still save a draft without media attached.',
  }
})

async function loadSermons() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/sermons')
    sermons.value = response.data.data.sermons
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to load sermons.'
  } finally {
    loading.value = false
  }
}

function openCreate() {
  editingId.value = null
  activeSermon.value = null
  audioFile.value = null
  coverFile.value = null
  coverFilename.value = ''
  clearAudio.value = false
  error.value = ''
  form.value = {
    title: '',
    preached_at: new Date().toISOString().slice(0, 10),
    speaker: 'Prophet Julius Aransola',
    description: '',
    youtube_url: '',
    audio_filename: '',
    duration_label: '',
  }
  viewMode.value = 'form'
}

function openEdit(sermon: Sermon) {
  editingId.value = sermon.id
  activeSermon.value = sermon
  audioFile.value = null
  coverFile.value = null
  coverFilename.value = ''
  clearAudio.value = false
  error.value = ''
  form.value = {
    title: sermon.title,
    preached_at: sermon.preached_at,
    speaker: sermon.speaker ?? '',
    description: sermon.description ?? '',
    youtube_url: sermon.youtube_url ?? '',
    audio_filename: sermon.audio_filename ?? '',
    duration_label: sermon.duration_label ?? '',
  }
  viewMode.value = 'form'
}

function onFileSelected(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] ?? null
  if (file) {
    audioFile.value = file
    form.value.audio_filename = file.name
    clearAudio.value = false
  }
}

function onCoverSelected(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] ?? null
  if (file) {
    coverFile.value = file
    coverFilename.value = file.name
  }
}

function removeAttachedAudio() {
  audioFile.value = null
  form.value.audio_filename = ''
  clearAudio.value = true
}

function requestPublish() {
  if (!readyToPublish.value) {
    error.value = 'At least one recording (YouTube URL or audio file) is required to publish.'
    return
  }
  showPublishModal.value = true
}

async function submitSermon(status: 'draft' | 'published') {
  saving.value = true
  error.value = ''
  try {
    const payload = new FormData()
    payload.append('title', form.value.title)
    payload.append('preached_at', form.value.preached_at)
    payload.append('speaker', form.value.speaker)
    payload.append('description', form.value.description)
    payload.append('youtube_url', form.value.youtube_url)
    payload.append('audio_filename', form.value.audio_filename)
    payload.append('duration_label', form.value.duration_label)
    payload.append('status', status)
    if (clearAudio.value) {
      payload.append('clear_audio', '1')
    }
    if (audioFile.value) {
      payload.append('audio_file', audioFile.value)
    }
    if (coverFile.value) {
      payload.append('cover_image', coverFile.value)
    }

    const url = editingId.value ? `/admin/sermons/${editingId.value}` : '/admin/sermons'
    const response = await api.post(url, payload, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })

    const saved: Sermon = response.data.data.sermon
    activeSermon.value = saved
    editingId.value = saved.id
    showPublishModal.value = false
    await loadSermons()
    viewMode.value = status === 'published' ? 'published' : 'draft_saved'
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to save sermon.'
    showPublishModal.value = false
  } finally {
    saving.value = false
  }
}

async function confirmDelete() {
  if (!sermonToDelete.value) return
  deleting.value = true
  error.value = ''
  try {
    await api.delete(`/admin/sermons/${sermonToDelete.value.id}`)
    sermonToDelete.value = null
    await loadSermons()
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to delete sermon.'
  } finally {
    deleting.value = false
  }
}

onMounted(loadSermons)
</script>

<template>
  <AdminLayout>
    <div>
      <!-- LIST VIEW -->
      <template v-if="viewMode === 'list'">
        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / SERMONS
        </p>
        <div class="mt-2.5 flex flex-wrap items-end justify-between gap-4">
          <div>
            <h1 class="text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
              Share the message.
            </h1>
            <p class="mt-2.5 text-sm text-kjpa-muted">
              Publish with a YouTube video, uploaded audio, or both. Drafts stay hidden from the public library.
            </p>
          </div>
          <button
            type="button"
            class="inline-flex items-center gap-1.5 rounded-md bg-primary px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            @click="openCreate"
          >
            <Plus class="h-4 w-4" />
            <span>Add sermon</span>
          </button>
        </div>

        <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {{ error }}
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">Message library</h2>

          <div v-if="loading" class="mt-6 space-y-4">
            <div v-for="n in 3" :key="n" class="h-16 animate-pulse rounded bg-kjpa-cream" />
          </div>

          <!-- Mobile stacked cards -->
          <div v-else class="mt-5">
            <div class="space-y-4 md:hidden">
              <article
                v-for="item in sermons"
                :key="item.id"
                class="rounded-md border border-kjpa-border bg-kjpa-cream/40 p-4 space-y-3"
              >
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <p class="text-sm font-semibold text-kjpa-ink">{{ item.title }}</p>
                    <p class="mt-0.5 text-xs text-kjpa-muted">
                      {{ item.date_display }}<template v-if="item.speaker"> &middot; {{ item.speaker }}</template>
                    </p>
                  </div>
                  <span
                    :class="[
                      'inline-flex shrink-0 rounded px-2 py-0.5 text-[11px] font-semibold capitalize',
                      item.status === 'published'
                        ? 'bg-emerald-50 text-emerald-800'
                        : 'bg-[#EFE7E4] text-kjpa-burgundy-deep',
                    ]"
                  >
                    {{ item.status }}
                  </span>
                </div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-primary">
                  {{ item.format_label }}
                </p>
                <div class="flex flex-wrap items-center gap-2">
                  <button
                    type="button"
                    class="flex-1 rounded-md border border-kjpa-border bg-white px-3 py-2 text-xs font-semibold text-kjpa-ink"
                    @click="openEdit(item)"
                  >
                    Edit
                  </button>
                  <a
                    v-if="item.status === 'published'"
                    :href="item.public_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1 rounded-md border border-kjpa-border bg-white px-3 py-2 text-xs font-semibold text-kjpa-muted"
                  >
                    <span>View</span>
                    <ArrowUpRight class="h-3.5 w-3.5" />
                  </a>
                  <button
                    type="button"
                    class="rounded-md border border-kjpa-border bg-white p-2 text-kjpa-muted hover:text-red-700"
                    :aria-label="`Delete ${item.title}`"
                    @click="sermonToDelete = item"
                  >
                    <Trash2 class="h-4 w-4" />
                  </button>
                </div>
              </article>
            </div>

            <!-- Desktop table -->
            <div class="hidden md:block">
              <table class="w-full text-left">
                <thead>
                  <tr class="border-b border-kjpa-border text-[10px] font-semibold uppercase tracking-[0.14em] text-kjpa-muted">
                    <th class="pb-3 font-semibold">Message</th>
                    <th class="pb-3 font-semibold">Format</th>
                    <th class="pb-3 font-semibold">Status</th>
                    <th class="pb-3 text-right font-semibold">Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-kjpa-border/80">
                  <tr v-for="item in sermons" :key="item.id" class="align-middle">
                    <td class="py-4 pr-4">
                      <p class="text-sm font-semibold text-kjpa-ink">{{ item.title }}</p>
                      <p class="mt-0.5 text-xs text-kjpa-muted">
                        {{ item.date_display }}<template v-if="item.speaker"> &middot; {{ item.speaker }}</template>
                      </p>
                    </td>
                    <td class="py-4 pr-4">
                      <span class="text-[11px] font-semibold uppercase tracking-[0.1em] text-primary">
                        {{ item.format_label }}
                      </span>
                    </td>
                    <td class="py-4 pr-4">
                      <span
                        :class="[
                          'inline-flex rounded px-2.5 py-1 text-xs font-semibold capitalize',
                          item.status === 'published'
                            ? 'bg-emerald-50 text-emerald-800'
                            : 'bg-[#EFE7E4] text-kjpa-burgundy-deep',
                        ]"
                      >
                        {{ item.status }}
                      </span>
                    </td>
                    <td class="py-4 text-right">
                      <div class="inline-flex items-center gap-2">
                        <a
                          v-if="item.status === 'published'"
                          :href="item.public_url"
                          target="_blank"
                          rel="noopener noreferrer"
                          class="inline-flex items-center gap-1 rounded-md border border-kjpa-border bg-white px-3 py-2 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
                        >
                          <span>View</span>
                          <ArrowUpRight class="h-3.5 w-3.5" />
                        </a>
                        <button
                          type="button"
                          class="rounded-md border border-kjpa-border bg-white px-3.5 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                          @click="openEdit(item)"
                        >
                          Edit
                        </button>
                        <button
                          type="button"
                          class="rounded-md border border-kjpa-border bg-white p-2 text-kjpa-muted transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-700"
                          :aria-label="`Delete ${item.title}`"
                          @click="sermonToDelete = item"
                        >
                          <Trash2 class="h-4 w-4" />
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>
      </template>

      <!-- FORM VIEW -->
      <template v-else-if="viewMode === 'form'">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
          @click="viewMode = 'list'"
        >
          <ArrowLeft class="h-3.5 w-3.5" />
          <span>Back to sermons</span>
        </button>

        <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / SERMON FORM
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Share the message.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          Publish with a YouTube video, uploaded audio, or both. At least one recording is required.
        </p>

        <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {{ error }}
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">Message details</h2>

          <form class="mt-6 space-y-5" @submit.prevent="requestPublish">
            <div class="grid gap-5 md:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Title *</label>
                <input
                  v-model="form.title"
                  type="text"
                  required
                  placeholder="e.g. Walking in hope"
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                />
              </div>

              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Date *</label>
                <input
                  v-model="form.preached_at"
                  type="date"
                  required
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                />
              </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Speaker</label>
                <input
                  v-model="form.speaker"
                  type="text"
                  placeholder="Prophet Julius Aransola"
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                />
              </div>

              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Duration (optional)</label>
                <input
                  v-model="form.duration_label"
                  type="text"
                  placeholder="e.g. 32:18"
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                />
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Description</label>
              <textarea
                v-model="form.description"
                rows="3"
                placeholder="Brief editorial summary of this message."
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
              />
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">YouTube URL &middot; optional</label>
              <input
                v-model="form.youtube_url"
                type="text"
                placeholder="Add a YouTube video URL"
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
              />
              <p class="mt-1.5 text-[11px] text-kjpa-muted">
                Leave empty for an audio-only message.
              </p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Audio upload &middot; optional</label>
              <div class="mt-2 flex flex-wrap items-center gap-3 rounded-md border border-kjpa-border bg-white px-3.5 py-2.5">
                <label class="inline-flex cursor-pointer items-center gap-2 rounded border border-kjpa-border bg-kjpa-cream px-3 py-1.5 text-xs font-semibold text-kjpa-ink hover:border-kjpa-ink/30">
                  <Upload class="h-3.5 w-3.5" />
                  <span>Choose audio file</span>
                  <input type="file" accept=".mp3,.m4a,.wav,.ogg,audio/*" class="hidden" @change="onFileSelected" />
                </label>
                <span class="flex-1 text-sm text-kjpa-muted truncate">
                  {{ form.audio_filename || 'No audio attached' }}
                </span>
                <button
                  v-if="hasAudioInput"
                  type="button"
                  class="text-xs font-semibold text-primary hover:underline"
                  @click="removeAttachedAudio"
                >
                  Remove
                </button>
              </div>
              <p class="mt-1.5 text-[11px] text-kjpa-muted">
                Upload MP3, M4A, WAV, or OGG (up to 50 MB).
              </p>
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Cover image &middot; optional</label>
              <div class="mt-2 flex flex-wrap items-center gap-3 rounded-md border border-kjpa-border bg-white px-3.5 py-2.5">
                <label class="inline-flex cursor-pointer items-center gap-2 rounded border border-kjpa-border bg-kjpa-cream px-3 py-1.5 text-xs font-semibold text-kjpa-ink hover:border-kjpa-ink/30">
                  <Upload class="h-3.5 w-3.5" />
                  <span>Choose cover image</span>
                  <input type="file" accept="image/*" class="hidden" @change="onCoverSelected" />
                </label>
                <span class="flex-1 text-sm text-kjpa-muted truncate">
                  {{ coverFilename || 'Default church photography' }}
                </span>
              </div>
            </div>

            <div
              :class="[
                'rounded-md px-4 py-3 text-xs',
                readinessMessage.ok ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-900',
              ]"
            >
              <p class="font-semibold">
                <span v-if="readinessMessage.ok">&check; </span>{{ readinessMessage.line1 }}
              </p>
              <p class="mt-0.5 opacity-90">{{ readinessMessage.line2 }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
              <button
                type="submit"
                :disabled="saving"
                class="inline-flex items-center justify-center rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
              >
                Publish sermon
              </button>
              <button
                type="button"
                :disabled="saving"
                class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream disabled:opacity-50"
                @click="submitSermon('draft')"
              >
                Save sermon draft
              </button>
            </div>
          </form>
        </section>
      </template>

      <!-- DRAFT SAVED -->
      <template v-else-if="viewMode === 'draft_saved' && activeSermon">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
          @click="viewMode = 'list'"
        >
          <ArrowLeft class="h-3.5 w-3.5" />
          <span>Back to sermons</span>
        </button>

        <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / SERMON DRAFT SAVED
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          Your draft is saved.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          Draft sermons are not visible on the public Message Library.
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-7">
          <p class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-700">
            <Check class="h-3.5 w-3.5" />
            <span>SAVED AS DRAFT</span>
          </p>
          <h2 class="mt-3 text-xl font-bold text-kjpa-ink">{{ activeSermon.title }}</h2>
          <p class="mt-1.5 text-xs text-kjpa-muted">
            {{ activeSermon.date_display }} &middot; {{ activeSermon.format_label }}
          </p>

          <div class="mt-6 flex flex-wrap items-center gap-3">
            <button
              type="button"
              class="rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
              @click="openEdit(activeSermon)"
            >
              Continue editing
            </button>
            <button
              type="button"
              class="rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              @click="viewMode = 'list'"
            >
              All sermons
            </button>
          </div>
        </section>
      </template>

      <!-- PUBLISHED -->
      <template v-else-if="viewMode === 'published' && activeSermon">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
          @click="viewMode = 'list'"
        >
          <ArrowLeft class="h-3.5 w-3.5" />
          <span>Back to sermons</span>
        </button>

        <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
          ADMIN / SERMON PUBLISHED
        </p>
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          The message is ready.
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          Now live in the public Message Library.
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-7">
          <p class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-emerald-700">
            <Check class="h-3.5 w-3.5" />
            <span>PUBLISHED</span>
          </p>
          <h2 class="mt-3 text-xl font-bold text-kjpa-ink">{{ activeSermon.title }}</h2>
          <p class="mt-1.5 text-xs text-kjpa-muted">
            {{ activeSermon.date_display }} &middot; {{ activeSermon.format_label }}
          </p>
          <p class="mt-3 text-xs text-kjpa-muted">
            <template v-if="activeSermon.has_video && activeSermon.has_audio">
              Both Watch and Listen actions are shown on the public message.
            </template>
            <template v-else-if="activeSermon.has_audio">
              Listen is shown on the public message. Watch is hidden because no YouTube URL is set.
            </template>
            <template v-else>
              Watch is shown on the public message. Listen is hidden because no audio file is attached.
            </template>
          </p>

          <div class="mt-6 flex flex-wrap items-center gap-3">
            <a
              :href="activeSermon.public_url"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1.5 rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            >
              <span>View published sermon</span>
              <ArrowUpRight class="h-3.5 w-3.5" />
            </a>
            <button
              type="button"
              class="rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              @click="openCreate"
            >
              Add sermon
            </button>
          </div>
        </section>
      </template>

      <ConfirmModal
        :open="showPublishModal"
        eyebrow="ADMIN / PUBLISH SERMON"
        title="Publish this sermon to the website?"
        :description="`“${form.title || 'This message'}” will become immediately visible on the public Message Library.`"
        confirm-label="Publish sermon"
        variant="primary"
        :loading="saving"
        @cancel="showPublishModal = false"
        @confirm="submitSermon('published')"
      />

      <ConfirmModal
        :open="sermonToDelete !== null"
        eyebrow="ADMIN / DELETE SERMON"
        title="Delete this sermon?"
        :description="`Are you sure you want to delete “${sermonToDelete?.title || ''}”? This action cannot be undone.`"
        confirm-label="Delete sermon"
        variant="destructive"
        :loading="deleting"
        @cancel="sermonToDelete = null"
        @confirm="confirmDelete"
      />
    </div>
  </AdminLayout>
</template>
