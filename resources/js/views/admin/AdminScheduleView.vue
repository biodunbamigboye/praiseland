<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { CheckCircle2, Plus, Trash2, X } from 'lucide-vue-next'
import AdminLayout from '@/components/admin/AdminLayout.vue'
import { Button } from '@/components/ui/button'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { api } from '@/lib/api'

interface Occurrence {
  id: number
  slug: string
  title: string
  category: 'weekly' | 'special'
  series_label: string
  default_start_time: string
  occurrence_date: string
  date_display: string
  date_short: string
  date_day_month: string
  start_time: string
  location: string
  change_note: string | null
  is_override: boolean
  public_url: string
}

const route = useRoute()
const occurrences = ref<Occurrence[]>([])
const loading = ref(true)
const error = ref('')
const savedBanner = ref(typeof route.query.saved === 'string' ? route.query.saved : '')

const showCreateModal = ref(false)
const creating = ref(false)
const occurrenceToDelete = ref<Occurrence | null>(null)
const deleting = ref(false)
const createForm = ref({
  title: '',
  category: 'special' as 'weekly' | 'special',
  day_of_week: 'Sunday',
  occurrence_date: '',
  start_time: '9:00 a.m.',
  location: 'Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin',
  change_note: '',
})

async function loadSchedule() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/schedule')
    occurrences.value = response.data.data.occurrences
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to load schedule.'
  } finally {
    loading.value = false
  }
}

function actionLabel(item: Occurrence) {
  if (item.slug === 'sunday-service') {
    return `Edit Sunday ${item.date_day_month} only`
  }
  if (item.category === 'weekly') {
    return `Edit ${item.date_day_month} occurrence`
  }
  return 'Edit special event'
}

async function handleCreate() {
  creating.value = true
  error.value = ''
  try {
    await api.post('/admin/schedule', createForm.value)
    showCreateModal.value = false
    createForm.value = {
      title: '',
      category: 'special',
      day_of_week: 'Sunday',
      occurrence_date: '',
      start_time: '9:00 a.m.',
      location: 'Olaa Father Street, Jooro, off Asaa Dam Road, Ilorin',
      change_note: '',
    }
    savedBanner.value = 'New programme occurrence added to the schedule.'
    await loadSchedule()
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to create occurrence.'
  } finally {
    creating.value = false
  }
}

async function confirmDelete() {
  if (!occurrenceToDelete.value) return
  deleting.value = true
  error.value = ''
  try {
    const target = occurrenceToDelete.value
    await api.delete(`/admin/schedule/${target.id}`)
    occurrenceToDelete.value = null
    savedBanner.value = `${target.title} (${target.date_display}) removed from the schedule.`
    await loadSchedule()
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to remove occurrence.'
  } finally {
    deleting.value = false
  }
}

onMounted(loadSchedule)
</script>

<template>
  <AdminLayout>
    <div>
      <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
        ADMIN / SCHEDULE
      </p>
      <div class="mt-2.5 flex flex-wrap items-end justify-between gap-4">
        <div>
          <h1 class="text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
            The programme, in order.
          </h1>
          <p class="mt-2.5 text-sm text-kjpa-muted">
            Manage upcoming occurrences and weekly programmes. Times use WAT (UTC+1).
          </p>
        </div>

        <Button size="sm" @click="showCreateModal = true">
          <Plus class="h-4 w-4" />
          <span>Add occurrence</span>
        </Button>
      </div>

      <!-- Saved confirmation banner -->
      <div
        v-if="savedBanner"
        class="mt-6 flex items-start justify-between gap-4 rounded-lg border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-900"
      >
        <div class="flex items-start gap-3">
          <CheckCircle2 class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" />
          <div class="text-sm">
            <p class="font-semibold">Schedule updated</p>
            <p class="mt-0.5 text-xs text-emerald-800">{{ savedBanner }}</p>
          </div>
        </div>
        <button type="button" class="text-emerald-700 hover:text-emerald-900" @click="savedBanner = ''">
          <X class="h-4 w-4" />
        </button>
      </div>

      <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ error }}
      </p>

      <!-- Upcoming Occurrences Card -->
      <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-6 md:p-7">
        <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">Upcoming occurrences</h2>
        <p class="mt-1.5 text-xs text-kjpa-muted">
          Change a single date without changing its weekly programme.
        </p>

        <div v-if="loading" class="mt-6 space-y-4">
          <div v-for="n in 3" :key="n" class="h-16 animate-pulse rounded bg-kjpa-cream" />
        </div>

        <!-- Mobile stacked cards -->
        <div v-else class="mt-6">
          <div class="space-y-4 md:hidden">
            <article
              v-for="item in occurrences"
              :key="item.id"
              class="rounded-md border border-kjpa-border bg-kjpa-cream/40 p-4 space-y-3"
            >
              <div>
                <p class="text-sm font-semibold text-kjpa-ink">{{ item.title }}</p>
                <p class="mt-1 text-xs text-kjpa-muted">
                  {{ item.date_short }} &middot; {{ item.start_time }} &middot; {{ item.series_label }}
                </p>
                <p v-if="item.is_override" class="mt-1 text-[11px] font-medium text-primary">
                  Single-date override &middot; Series default {{ item.default_start_time }}
                </p>
              </div>
              <div class="flex items-center gap-2">
                <RouterLink
                  :to="`/admin-dashboard/schedule/${item.id}/edit`"
                  :class="[
                    'flex-1 inline-flex items-center justify-center rounded-md px-4 py-2 text-xs font-semibold transition-colors',
                    item.category === 'weekly'
                      ? 'bg-primary text-white hover:bg-kjpa-burgundy-hover'
                      : 'border border-kjpa-border bg-white text-kjpa-ink',
                  ]"
                >
                  {{ actionLabel(item) }}
                </RouterLink>
                <button
                  type="button"
                  class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white p-2 text-kjpa-muted hover:text-red-700"
                  :aria-label="`Remove ${item.title}`"
                  @click="occurrenceToDelete = item"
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
                  <th class="pb-3 font-semibold">Programme</th>
                  <th class="pb-3 font-semibold">Next Occurrence · WAT</th>
                  <th class="pb-3 text-right font-semibold">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-kjpa-border/80">
                <tr v-for="item in occurrences" :key="item.id" class="align-middle">
                  <td class="py-5 pr-4">
                    <p class="text-sm font-semibold text-kjpa-ink">{{ item.title }}</p>
                    <p v-if="item.is_override" class="mt-1 text-[11px] font-medium text-primary">
                      Single-date override · Series default {{ item.default_start_time }}
                    </p>
                  </td>
                  <td class="py-5 pr-4 text-xs text-kjpa-muted">
                    {{ item.date_short }} &middot; {{ item.start_time }} &middot; {{ item.series_label }}
                  </td>
                  <td class="py-5 text-right">
                    <div class="inline-flex items-center justify-end gap-2">
                      <RouterLink
                        :to="`/admin-dashboard/schedule/${item.id}/edit`"
                        :class="[
                          'inline-flex min-w-[186px] items-center justify-center rounded-md px-4 py-2.5 text-xs font-semibold transition-colors',
                          item.category === 'weekly'
                            ? 'bg-primary text-white hover:bg-kjpa-burgundy-hover'
                            : 'border border-kjpa-border bg-white text-kjpa-ink hover:border-kjpa-ink/30 hover:bg-kjpa-cream',
                        ]"
                      >
                        {{ actionLabel(item) }}
                      </RouterLink>
                      <button
                        type="button"
                        class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white p-2.5 text-kjpa-muted transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-700"
                        :title="`Remove ${item.title}`"
                        :aria-label="`Remove ${item.title}`"
                        @click="occurrenceToDelete = item"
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

      <p class="mt-5 text-xs text-kjpa-muted">
        Weekly series remain separate from their individual occurrences.
      </p>

      <!-- Create Occurrence Modal -->
      <div
        v-if="showCreateModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
      >
        <div class="w-full max-w-lg rounded-lg border border-kjpa-border bg-white p-6 shadow-xl">
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-kjpa-ink">Add programme occurrence</h2>
            <button type="button" class="text-kjpa-muted hover:text-kjpa-ink" @click="showCreateModal = false">
              <X class="h-4 w-4" />
            </button>
          </div>

          <form class="mt-5 space-y-4" @submit.prevent="handleCreate">
            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Programme title</label>
              <input
                v-model="createForm.title"
                type="text"
                required
                placeholder="e.g. Watchnight service"
                class="mt-1.5 w-full rounded-md border border-kjpa-border px-3 py-2 text-sm focus:border-primary focus:outline-none"
              />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Category</label>
                <select
                  v-model="createForm.category"
                  class="mt-1.5 w-full rounded-md border border-kjpa-border bg-white px-3 py-2 text-sm focus:border-primary focus:outline-none"
                >
                  <option value="weekly">Weekly programme</option>
                  <option value="special">Special event</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Date</label>
                <input
                  v-model="createForm.occurrence_date"
                  type="date"
                  required
                  class="mt-1.5 w-full rounded-md border border-kjpa-border px-3 py-2 text-sm focus:border-primary focus:outline-none"
                />
              </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Start time · WAT</label>
                <input
                  v-model="createForm.start_time"
                  type="text"
                  required
                  placeholder="9:00 a.m."
                  class="mt-1.5 w-full rounded-md border border-kjpa-border px-3 py-2 text-sm focus:border-primary focus:outline-none"
                />
              </div>
              <div>
                <label class="block text-xs font-semibold text-kjpa-ink">Location</label>
                <input
                  v-model="createForm.location"
                  type="text"
                  required
                  class="mt-1.5 w-full rounded-md border border-kjpa-border px-3 py-2 text-sm focus:border-primary focus:outline-none"
                />
              </div>
            </div>

            <div>
              <label class="block text-xs font-semibold text-kjpa-ink">Note (optional)</label>
              <input
                v-model="createForm.change_note"
                type="text"
                placeholder="Brief note for visitors or admins"
                class="mt-1.5 w-full rounded-md border border-kjpa-border px-3 py-2 text-sm focus:border-primary focus:outline-none"
              />
            </div>

            <div class="flex justify-end gap-3 pt-2">
              <Button type="button" variant="outline" @click="showCreateModal = false">Cancel</Button>
              <Button type="submit" :disabled="creating">
                {{ creating ? 'Saving...' : 'Save occurrence' }}
              </Button>
            </div>
          </form>
        </div>
      </div>
      <ConfirmModal
        :open="occurrenceToDelete !== null"
        eyebrow="ADMIN / REMOVE OCCURRENCE"
        title="Remove this occurrence?"
        :description="`Are you sure you want to remove ${occurrenceToDelete?.title || 'this occurrence'} (${occurrenceToDelete?.date_display || ''}) from the schedule? This action cannot be undone.`"
        confirm-label="Remove occurrence"
        variant="destructive"
        :loading="deleting"
        @cancel="occurrenceToDelete = null"
        @confirm="confirmDelete"
      />
    </div>
  </AdminLayout>
</template>
