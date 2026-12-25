<script setup lang="ts">
import { useRoute } from 'vue-router'
import AdminLayout from '@/components/admin/AdminLayout.vue'

const route = useRoute()
const sectionTitle = (route.meta.sectionTitle as string) || 'Content Studio'
const sectionDescription =
  (route.meta.sectionDescription as string) ||
  'This section is wired in the Admin Studio router and ready for its UI and API.'
</script>

<template>
  <AdminLayout>
    <div>
      <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-kjpa-muted">
        ADMIN / {{ sectionTitle.toUpperCase() }}
      </p>
      <h1 class="mt-2.5 text-3xl font-bold tracking-tight text-kjpa-ink sm:text-[36px]">
        {{ sectionTitle }}
      </h1>
      <p class="mt-2.5 text-sm text-kjpa-muted">
        {{ sectionDescription }}
      </p>

      <div class="mt-8 rounded-lg border border-kjpa-border bg-white p-8 text-sm text-kjpa-muted">
        Ready to implement once you share the {{ sectionTitle }} screen design.
      </div>
    </div>
  </AdminLayout>
</template>
