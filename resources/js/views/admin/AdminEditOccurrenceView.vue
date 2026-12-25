<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { ArrowLeft, ArrowUpRight, CheckCircle2 } from 'lucide-vue-next'
import AdminLayout from '@/components/admin/AdminLayout.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { api } from '@/lib/api'

interface Occurrence {
  id: number
  slug: string
  title: string
  category: 'weekly' | 'special'
  day_of_week: string | null
  series_label: string
  default_start_time: string
  default_location: string
  occurrence_date: string
  date_display: string
  date_short: string
  date_day_month: string
  weekday_date_display: string
  start_time: string
  location: string
  change_note: string | null
  is_override: boolean
  public_url: string
}

const route = useRoute()
const occurrence = ref<Occurrence | null>(null)
const loading = ref(true)
const saving = ref(false)
const showSeriesConfirm = ref(false)
const error = ref('')
const savedState = ref<{
  scope: 'occurrence' | 'series'
  previousStartTime: string
  updated: Occurrence
} | null>(null)

const form = ref({
  title: '',
  occurrence_date: '',
  start_time: '',
  location: '',
  change_note: '',
  scope: 'occurrence' as 'occurrence' | 'series',
})

const isSunday = computed(() => occurrence.value?.slug === 'sunday-service')

const eyebrow = computed(() =>
  isSunday.value ? 'ADMIN / SINGLE SUNDAY EDIT' : 'ADMIN / EDIT OCCURRENCE',
)

const heading = computed(() =>
  form.value.scope === 'series' ? 'Edit entire weekly series.' : 'Edit this date only.',
)

const scopeHint = computed(() => {
  if (!occurrence.value) return ''
  if (form.value.scope === 'series') {
    return `This will update the weekly series default and all future ${occurrence.value.day_of_week || 'scheduled'} gatherings.`
  }
  return `Only ${occurrence.value.weekday_date_display} changes. Future ${occurrence.value.day_of_week || 'occurrences'}s remain at ${occurrence.value.default_start_time} WAT.`
})

onMounted(async () => {
  try {
    const response = await api.get(`/admin/schedule/${route.params.id}`)
    const data: Occurrence = response.data.data.occurrence
    occurrence.value = data
    form.value = {
      title: data.title,
      occurrence_date: data.occurrence_date,
      start_time: data.start_time,
      location: data.location,
      change_note: data.change_note ?? '',
      scope: 'occurrence',
    }
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to load occurrence.'
  } finally {
    loading.value = false
  }
})

async function handleSave() {
  if (!occurrence.value) return
  if (form.value.scope === 'series' && !showSeriesConfirm.value) {
    showSeriesConfirm.value = true
    return
  }
  await executeSave()
}

async function executeSave() {
  if (!occurrence.value) return
  saving.value = true
  error.value = ''
  try {
    const response = await api.put(`/admin/schedule/${occurrence.value.id}`, form.value)
    const updated: Occurrence = response.data.data.occurrence
    occurrence.value = updated
    showSeriesConfirm.value = false
    savedState.value = {
      scope: response.data.data.scope,
      previousStartTime: response.data.data.previous_start_time,
      updated,
    }
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to save occurrence.'
    showSeriesConfirm.value = false
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <AdminLayout>
    <div>
      <RouterLink
        to="/admin-dashboard/schedule"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-kjpa-muted transition-colors hover:text-kjpa-ink"
      >
        <ArrowLeft class="h-3.5 w-3.5" />
        <span>Back to schedule</span>
      </RouterLink>

      <p class="mt-4 text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
        {{ savedState ? 'ADMIN / OCCURRENCE SAVED' : eyebrow }}
      </p>

      <div v-if="loading" class="mt-6 h-80 animate-pulse rounded-lg border border-kjpa-border bg-white" />

      <p v-else-if="error && !occurrence" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ error }}
      </p>

      <!-- Occurrence Saved Confirmation Screen -->
      <template v-else-if="savedState">
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          {{ savedState.scope === 'series' ? 'Weekly series updated.' : 'Occurrence saved.' }}
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          {{ savedState.updated.title }} &middot; {{ savedState.updated.weekday_date_display }}
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-7">
          <div class="flex items-start gap-3">
            <CheckCircle2 class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" />
            <div>
              <h2 class="text-lg font-bold text-kjpa-ink">
                {{
                  savedState.scope === 'series'
                    ? 'The series default and this occurrence have been updated.'
                    : `Only ${savedState.updated.date_display} was updated.`
                }}
              </h2>
              <p class="mt-1.5 text-xs text-kjpa-muted">
                <template v-if="savedState.scope === 'occurrence'">
                  Start time is now <strong class="text-kjpa-ink">{{ savedState.updated.start_time }} WAT</strong>
                  (was {{ savedState.previousStartTime }} WAT). Future weekly dates remain at
                  <strong class="text-kjpa-ink">{{ savedState.updated.default_start_time }} WAT</strong>.
                </template>
                <template v-else>
                  New weekly default time: <strong class="text-kjpa-ink">{{ savedState.updated.start_time }} WAT</strong>.
                </template>
              </p>
            </div>
          </div>

          <dl class="mt-6 grid gap-4 rounded-md bg-kjpa-cream p-5 text-xs sm:grid-cols-2">
            <div>
              <dt class="font-semibold uppercase tracking-[0.12em] text-kjpa-muted">Date &amp; Time</dt>
              <dd class="mt-1 text-sm font-medium text-kjpa-ink">
                {{ savedState.updated.date_display }} &middot; {{ savedState.updated.start_time }} WAT
              </dd>
            </div>
            <div>
              <dt class="font-semibold uppercase tracking-[0.12em] text-kjpa-muted">Location</dt>
              <dd class="mt-1 text-sm font-medium text-kjpa-ink">{{ savedState.updated.location }}</dd>
            </div>
            <div v-if="savedState.updated.change_note" class="sm:col-span-2">
              <dt class="font-semibold uppercase tracking-[0.12em] text-kjpa-muted">Change note</dt>
              <dd class="mt-1 text-sm text-kjpa-ink">{{ savedState.updated.change_note }}</dd>
            </div>
          </dl>

          <div class="mt-6 flex flex-wrap items-center gap-3">
            <RouterLink
              :to="{
                path: '/admin-dashboard/schedule',
                query: {
                  saved: `${savedState.updated.title} (${savedState.updated.date_display}) saved at ${savedState.updated.start_time} WAT.`,
                },
              }"
              class="inline-flex items-center justify-center rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover"
            >
              Back to schedule
            </RouterLink>
            <a
              :href="savedState.updated.public_url"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1.5 rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
            >
              <span>View on public site</span>
              <ArrowUpRight class="h-3.5 w-3.5" />
            </a>
            <button
              type="button"
              class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              @click="savedState = null"
            >
              Edit again
            </button>
          </div>
        </section>
      </template>

      <!-- Edit Form -->
      <template v-else-if="occurrence">
        <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
          {{ heading }}
        </h1>
        <p class="mt-2.5 text-sm text-kjpa-muted">
          {{ occurrence.title }} &middot; {{ occurrence.weekday_date_display }} &middot; {{ occurrence.series_label }}
        </p>

        <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {{ error }}
        </p>

        <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
          <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">Occurrence details</h2>
          <p class="mt-1.5 text-xs text-kjpa-muted">
            {{ scopeHint }}
          </p>

          <form class="mt-6 space-y-5" @submit.prevent="handleSave">
            <div class="grid gap-5 md:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Programme</label>
                <input
                  v-model="form.title"
                  type="text"
                  required
                  :readonly="form.scope === 'occurrence'"
                  :class="[
                    'mt-2 w-full rounded-md border border-kjpa-border px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none',
                    form.scope === 'occurrence' ? 'bg-kjpa-cream/40' : 'bg-white',
                  ]"
                />
              </div>

              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Date</label>
                <input
                  v-model="form.occurrence_date"
                  type="date"
                  required
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                />
              </div>

              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Start time &middot; WAT</label>
                <input
                  v-model="form.start_time"
                  type="text"
                  required
                  placeholder="9:30 a.m."
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                />
                <p class="mt-1.5 text-[11px] text-kjpa-muted">
                  Series default: {{ occurrence.default_start_time }} WAT
                </p>
              </div>

              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Location</label>
                <input
                  v-model="form.location"
                  type="text"
                  required
                  class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
                />
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Change note</label>
              <input
                v-model="form.change_note"
                type="text"
                placeholder="e.g. Later start for this Sunday only. Do not alter the weekly series."
                class="mt-2 w-full rounded-md border border-kjpa-border bg-white px-3.5 py-2.5 text-sm text-kjpa-ink focus:border-primary focus:outline-none"
              />
            </div>

            <div v-if="occurrence.category === 'weekly'" class="flex flex-wrap items-center gap-6 pt-1 text-sm text-kjpa-ink">
              <label class="inline-flex cursor-pointer items-center gap-2">
                <input
                  v-model="form.scope"
                  type="radio"
                  value="occurrence"
                  class="h-4 w-4 accent-primary"
                />
                <span>This occurrence only</span>
              </label>
              <label class="inline-flex cursor-pointer items-center gap-2">
                <input
                  v-model="form.scope"
                  type="radio"
                  value="series"
                  class="h-4 w-4 accent-primary"
                />
                <span>Entire weekly series</span>
              </label>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
              <button
                type="submit"
                :disabled="saving"
                class="inline-flex items-center justify-center rounded-md bg-primary px-5 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-kjpa-burgundy-hover disabled:opacity-50"
              >
                {{ saving ? 'Saving...' : 'Save occurrence' }}
              </button>
              <RouterLink
                to="/admin-dashboard/schedule"
                class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-5 py-2.5 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
              >
                Cancel
              </RouterLink>
            </div>
          </form>
        </section>
      </template>

      <ConfirmModal
        :open="showSeriesConfirm"
        eyebrow="ADMIN / SERIES CHANGE"
        title="Update the entire weekly series?"
        :description="`This will change the default weekly time for ${occurrence?.title || 'this programme'} to ${form.start_time} WAT for all future occurrences, not just this single date.`"
        confirm-label="Update weekly series"
        variant="primary"
        :loading="saving"
        @cancel="showSeriesConfirm = false"
        @confirm="executeSave"
      />
    </div>
  </AdminLayout>
</template>
