<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import AdminLayout from '@/components/admin/AdminLayout.vue'
import { api } from '@/lib/api'

interface Workstream {
  key: string
  title: string
  description: string
  status: string
  action_label: string
  action_to: string
}

interface OverviewPayload {
  kpis: {
    next_service: { label: string; value: string; occurrence_id: number | null }
    livestream: { label: string; value: string }
    content_to_review: { label: string; value: string }
  }
  workstreams: Workstream[]
  official_details_needed: string[]
  last_reviewed: string
}

const overview = ref<OverviewPayload | null>(null)
const loading = ref(true)
const error = ref('')

onMounted(async () => {
  try {
    const response = await api.get('/admin/overview')
    overview.value = response.data.data
  } catch (err: any) {
    error.value = err?.response?.data?.message || 'Unable to load workspace overview.'
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <AdminLayout>
    <div>
      <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
        WORKSPACE / OVERVIEW
      </p>
      <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
        Ready for the week ahead.
      </h1>
      <p class="mt-2.5 text-sm text-kjpa-muted">
        Review the programme, prepare a broadcast and publish the next message.
      </p>

      <p v-if="error" class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ error }}
      </p>

      <div v-if="loading" class="mt-8 grid gap-4 md:grid-cols-3">
        <div v-for="n in 3" :key="n" class="h-28 animate-pulse rounded-lg border border-kjpa-border bg-white" />
      </div>

      <template v-else-if="overview">
        <!-- KPI Cards -->
        <div class="mt-8 grid gap-4 md:grid-cols-3">
          <div class="rounded-lg border border-kjpa-border bg-white p-6">
            <p class="text-xs font-medium text-kjpa-muted">{{ overview.kpis.next_service.label }}</p>
            <p class="mt-3 text-2xl font-bold tracking-tight text-kjpa-ink">
              {{ overview.kpis.next_service.value }}
            </p>
          </div>
          <div class="rounded-lg border border-kjpa-border bg-white p-6">
            <p class="text-xs font-medium text-kjpa-muted">{{ overview.kpis.livestream.label }}</p>
            <p class="mt-3 text-2xl font-bold tracking-tight text-kjpa-ink">
              {{ overview.kpis.livestream.value }}
            </p>
          </div>
          <div class="rounded-lg border border-kjpa-border bg-white p-6">
            <p class="text-xs font-medium text-kjpa-muted">{{ overview.kpis.content_to_review.label }}</p>
            <p class="mt-3 text-2xl font-bold tracking-tight text-kjpa-ink">
              {{ overview.kpis.content_to_review.value }}
            </p>
          </div>
        </div>

        <!-- Publishing Desk -->
        <section class="mt-6 rounded-lg border border-kjpa-border bg-white p-5 md:p-7">
          <h2 class="text-xl font-bold tracking-tight text-kjpa-ink">Publishing desk</h2>

          <!-- Mobile stacked cards -->
          <div class="mt-5 space-y-3 md:hidden">
            <div
              v-for="stream in overview.workstreams"
              :key="stream.key"
              class="rounded-md border border-kjpa-border bg-kjpa-cream/40 p-4 space-y-3"
            >
              <div class="flex items-start justify-between gap-3">
                <div>
                  <p class="text-sm font-semibold text-kjpa-ink">{{ stream.title }}</p>
                  <p class="mt-1 text-xs text-kjpa-muted">{{ stream.description }}</p>
                </div>
              </div>
              <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                <span
                  :class="[
                    'inline-flex items-center rounded px-3 py-1 text-xs font-semibold',
                    stream.status === 'Up to date' || stream.status === 'Published'
                      ? 'bg-emerald-50 text-emerald-800'
                      : 'bg-[#EFE7E4] text-kjpa-burgundy-deep',
                  ]"
                >
                  {{ stream.status }}
                </span>
                <RouterLink
                  :to="stream.action_to"
                  class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-burgundy-deep"
                >
                  {{ stream.action_label }}
                </RouterLink>
              </div>
            </div>
          </div>

          <!-- Desktop table -->
          <div class="mt-5 hidden md:block">
            <table class="w-full text-left">
              <thead>
                <tr class="border-b border-kjpa-border text-[10px] font-semibold uppercase tracking-[0.14em] text-kjpa-muted">
                  <th class="pb-3 font-semibold">Workstream</th>
                  <th class="pb-3 font-semibold">Status</th>
                  <th class="pb-3 text-right font-semibold">Next Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-kjpa-border/80">
                <tr v-for="stream in overview.workstreams" :key="stream.key" class="align-middle">
                  <td class="py-5 pr-4">
                    <p class="text-sm font-semibold text-kjpa-ink">{{ stream.title }}</p>
                    <p class="mt-1 text-xs text-kjpa-muted">{{ stream.description }}</p>
                  </td>
                  <td class="py-5 pr-4">
                    <span
                      :class="[
                        'inline-flex min-w-[116px] items-center rounded px-3 py-1.5 text-xs font-semibold',
                        stream.status === 'Up to date' || stream.status === 'Published'
                          ? 'bg-emerald-50 text-emerald-800'
                          : 'bg-[#EFE7E4] text-kjpa-burgundy-deep',
                      ]"
                    >
                      {{ stream.status }}
                    </span>
                  </td>
                  <td class="py-5 text-right">
                    <RouterLink
                      :to="stream.action_to"
                      class="inline-flex min-w-[146px] items-center justify-center rounded-md border border-kjpa-border bg-white px-4 py-2.5 text-xs font-semibold text-kjpa-burgundy-deep transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
                    >
                      {{ stream.action_label }}
                    </RouterLink>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Official details still needed -->
        <section v-if="overview.official_details_needed.length > 0" class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-lg border border-kjpa-border bg-white p-6">
          <div>
            <h2 class="text-base font-bold text-kjpa-ink">Official details still needed</h2>
            <p class="mt-2 text-xs leading-relaxed text-kjpa-muted">
              {{ overview.official_details_needed.join(' · ') }}
            </p>
          </div>
          <RouterLink
            to="/admin-dashboard/settings"
            class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream"
          >
            Update in Settings
          </RouterLink>
        </section>

        <p class="mt-6 text-[11px] text-kjpa-muted">
          WORKSPACE DATA / Last reviewed {{ overview.last_reviewed }}
        </p>
      </template>
    </div>
  </AdminLayout>
</template>
