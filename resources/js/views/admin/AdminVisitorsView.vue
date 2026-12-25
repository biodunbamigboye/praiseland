<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { Trash2, Users } from 'lucide-vue-next'
import AdminLayout from '@/components/admin/AdminLayout.vue'
import ConfirmModal from '@/components/ui/ConfirmModal.vue'
import { api } from '@/lib/api'

interface VisitorPlan {
  id: number
  name: string
  email: string | null
  phone: string | null
  planned_date_display: string
  guests_count: number
  bringing_children: boolean
  notes: string | null
  status: 'upcoming' | 'contacted' | 'attended'
  created_at: string | null
}

const visitors = ref<VisitorPlan[]>([])
const loading = ref(true)
const error = ref('')
const deleting = ref(false)
const visitorToDelete = ref<VisitorPlan | null>(null)

async function loadVisitors() {
  loading.value = true
  error.value = ''
  try {
    const response = await api.get('/admin/visitors')
    visitors.value = response.data.data.visitors
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to load visitor plans.'
  } finally {
    loading.value = false
  }
}

async function updateStatus(visitor: VisitorPlan, status: VisitorPlan['status']) {
  try {
    const response = await api.patch(`/admin/visitors/${visitor.id}`, { status })
    visitor.status = response.data.data.visitor.status
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to update status.'
  }
}

async function confirmDelete() {
  if (!visitorToDelete.value) return
  deleting.value = true
  try {
    await api.delete(`/admin/visitors/${visitorToDelete.value.id}`)
    visitorToDelete.value = null
    await loadVisitors()
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to remove visitor.'
  } finally {
    deleting.value = false
  }
}

onMounted(loadVisitors)
</script>

<template>
  <AdminLayout>
    <div>
      <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
        ADMIN / VISITORS
      </p>
      <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
        First-time visitors.
      </h1>
      <p class="mt-2.5 text-sm text-kjpa-muted">
        Visit plans submitted from the public Plan a Visit page.
      </p>

      <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ error }}
      </p>

      <section class="mt-8 rounded-lg border border-kjpa-border bg-white p-5 md:p-7">
        <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">Upcoming &amp; recent visits</h2>

        <div v-if="loading" class="mt-6 space-y-4">
          <div v-for="n in 3" :key="n" class="h-16 animate-pulse rounded bg-kjpa-cream" />
        </div>

        <div v-else-if="visitors.length === 0" class="mt-6 rounded-md bg-kjpa-cream p-8 text-center">
          <Users class="mx-auto h-7 w-7 text-kjpa-muted" />
          <p class="mt-3 text-sm font-semibold text-kjpa-ink">No visit plans yet</p>
          <p class="mt-1 text-xs text-kjpa-muted">
            Submissions from the <a href="/visit" target="_blank" rel="noopener noreferrer" class="font-semibold text-primary hover:underline">Visit</a> page will appear here automatically.
          </p>
        </div>

        <template v-else>
          <!-- Mobile stacked cards -->
          <div class="mt-5 space-y-4 md:hidden">
            <article
              v-for="v in visitors"
              :key="v.id"
              class="rounded-md border border-kjpa-border bg-kjpa-cream/40 p-4 space-y-3"
            >
              <div class="flex items-start justify-between gap-3">
                <div>
                  <p class="text-sm font-semibold text-kjpa-ink">{{ v.name }}</p>
                  <p class="text-xs text-kjpa-muted">{{ v.phone || v.email || 'No contact provided' }}</p>
                </div>
                <button
                  type="button"
                  class="rounded border border-kjpa-border bg-white p-1.5 text-kjpa-muted hover:text-red-700"
                  :aria-label="`Remove ${v.name}`"
                  @click="visitorToDelete = v"
                >
                  <Trash2 class="h-3.5 w-3.5" />
                </button>
              </div>
              <p class="text-xs text-kjpa-muted">
                {{ v.planned_date_display }} &middot; {{ v.guests_count }} {{ v.guests_count === 1 ? 'guest' : 'guests' }}
                <template v-if="v.bringing_children"> &middot; With children</template>
              </p>
              <p v-if="v.notes" class="text-xs text-kjpa-ink/80">{{ v.notes }}</p>
              <select
                :value="v.status"
                class="w-full rounded-md border border-kjpa-border bg-white px-3 py-2 text-xs font-semibold text-kjpa-ink"
                @change="updateStatus(v, ($event.target as HTMLSelectElement).value as VisitorPlan['status'])"
              >
                <option value="upcoming">Upcoming</option>
                <option value="contacted">Contacted</option>
                <option value="attended">Attended</option>
              </select>
            </article>
          </div>

          <!-- Desktop table -->
          <div class="mt-5 hidden md:block">
            <table class="w-full text-left">
              <thead>
                <tr class="border-b border-kjpa-border text-[10px] font-semibold uppercase tracking-[0.14em] text-kjpa-muted">
                  <th class="pb-3 font-semibold">Visitor</th>
                  <th class="pb-3 font-semibold">Planned Date</th>
                  <th class="pb-3 font-semibold">Status</th>
                  <th class="pb-3 text-right font-semibold">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-kjpa-border/80">
                <tr v-for="v in visitors" :key="v.id" class="align-middle">
                  <td class="py-4 pr-4">
                    <p class="text-sm font-semibold text-kjpa-ink">{{ v.name }}</p>
                    <p class="mt-0.5 text-xs text-kjpa-muted">
                      {{ v.phone || v.email || 'No contact provided' }}
                      <template v-if="v.notes"> &middot; {{ v.notes }}</template>
                    </p>
                  </td>
                  <td class="py-4 pr-4 text-xs text-kjpa-muted">
                    {{ v.planned_date_display }} &middot; {{ v.guests_count }} {{ v.guests_count === 1 ? 'guest' : 'guests' }}
                    <span v-if="v.bringing_children" class="block text-[11px] text-primary">With children</span>
                  </td>
                  <td class="py-4 pr-4">
                    <select
                      :value="v.status"
                      class="rounded-md border border-kjpa-border bg-white px-3 py-1.5 text-xs font-semibold text-kjpa-ink focus:border-primary focus:outline-none"
                      @change="updateStatus(v, ($event.target as HTMLSelectElement).value as VisitorPlan['status'])"
                    >
                      <option value="upcoming">Upcoming</option>
                      <option value="contacted">Contacted</option>
                      <option value="attended">Attended</option>
                    </select>
                  </td>
                  <td class="py-4 text-right">
                    <button
                      type="button"
                      class="rounded-md border border-kjpa-border bg-white p-2 text-kjpa-muted transition-colors hover:border-red-200 hover:bg-red-50 hover:text-red-700"
                      :aria-label="`Remove ${v.name}`"
                      @click="visitorToDelete = v"
                    >
                      <Trash2 class="h-4 w-4" />
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </template>
      </section>

      <ConfirmModal
        :open="visitorToDelete !== null"
        eyebrow="ADMIN / REMOVE VISITOR"
        title="Remove this visitor record?"
        :description="`Remove ${visitorToDelete?.name || 'this visitor'} from the visitor list? This action cannot be undone.`"
        confirm-label="Remove record"
        variant="destructive"
        :loading="deleting"
        @cancel="visitorToDelete = null"
        @confirm="confirmDelete"
      />
    </div>
  </AdminLayout>
</template>
