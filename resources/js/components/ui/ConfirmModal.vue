<script setup lang="ts">
import { onBeforeUnmount, onMounted } from 'vue'
import { AlertTriangle, X } from 'lucide-vue-next'

const props = withDefaults(
  defineProps<{
    open: boolean
    eyebrow?: string
    title: string
    description: string
    confirmLabel?: string
    cancelLabel?: string
    variant?: 'primary' | 'destructive'
    loading?: boolean
  }>(),
  {
    eyebrow: 'CONFIRM ACTION',
    confirmLabel: 'Confirm',
    cancelLabel: 'Cancel',
    variant: 'primary',
    loading: false,
  },
)

const emit = defineEmits<{
  (e: 'confirm'): void
  (e: 'cancel'): void
}>()

function onKeydown(event: KeyboardEvent) {
  if (event.key === 'Escape' && props.open && !props.loading) {
    emit('cancel')
  }
}

onMounted(() => window.addEventListener('keydown', onKeydown))
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown))
</script>

<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4 backdrop-blur-[1px]"
      role="dialog"
      aria-modal="true"
      @click.self="!loading && emit('cancel')"
    >
      <div class="w-full max-w-md rounded-lg border border-kjpa-border bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between gap-4">
          <div class="flex items-start gap-3">
            <div
              :class="[
                'mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-md',
                variant === 'destructive' ? 'bg-red-50 text-red-700' : 'bg-[#EFE7E4] text-primary',
              ]"
            >
              <AlertTriangle class="h-4 w-4" />
            </div>
            <div>
              <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-primary">
                {{ eyebrow }}
              </p>
              <h2 class="mt-1 text-lg font-bold tracking-tight text-kjpa-ink">
                {{ title }}
              </h2>
            </div>
          </div>

          <button
            type="button"
            :disabled="loading"
            class="rounded p-1 text-kjpa-muted transition-colors hover:bg-kjpa-cream hover:text-kjpa-ink disabled:opacity-50"
            aria-label="Close modal"
            @click="emit('cancel')"
          >
            <X class="h-4 w-4" />
          </button>
        </div>

        <p class="mt-4 text-sm leading-relaxed text-kjpa-muted">
          {{ description }}
        </p>

        <div class="mt-6 flex flex-wrap justify-end gap-3">
          <button
            type="button"
            :disabled="loading"
            class="inline-flex items-center justify-center rounded-md border border-kjpa-border bg-white px-4 py-2 text-xs font-semibold text-kjpa-ink transition-colors hover:border-kjpa-ink/30 hover:bg-kjpa-cream disabled:opacity-50"
            @click="emit('cancel')"
          >
            {{ cancelLabel }}
          </button>
          <button
            type="button"
            :disabled="loading"
            :class="[
              'inline-flex items-center justify-center rounded-md px-4 py-2 text-xs font-semibold text-white transition-colors disabled:opacity-50',
              variant === 'destructive'
                ? 'bg-red-700 hover:bg-red-800'
                : 'bg-primary hover:bg-kjpa-burgundy-hover',
            ]"
            @click="emit('confirm')"
          >
            {{ loading ? 'Please wait...' : confirmLabel }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
