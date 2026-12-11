<script setup lang="ts">
import { CircleAlert, CircleCheck } from 'lucide-vue-next'
import { useUiStore } from '@/stores/ui'

const ui = useUiStore()
</script>

<template>
  <div
    class="pointer-events-none fixed bottom-6 left-1/2 z-300 flex -translate-x-1/2 flex-col items-center gap-2"
  >
    <TransitionGroup
      enter-active-class="transition-all duration-300 ease-volt"
      enter-from-class="translate-y-3 opacity-0"
      leave-active-class="transition-all duration-300 ease-volt"
      leave-to-class="translate-y-3 opacity-0"
    >
      <div
        v-for="toast in ui.toasts"
        :key="toast.id"
        role="status"
        class="pointer-events-auto flex items-center gap-3 rounded-full border border-line bg-surface px-5 py-3 text-sm shadow-xl"
      >
        <CircleCheck
          v-if="toast.kind === 'success'"
          :size="18"
          class="shrink-0 text-accent"
        />
        <CircleAlert v-else :size="18" class="shrink-0 text-red-400" />
        <span>{{ toast.message }}</span>
      </div>
    </TransitionGroup>
  </div>
</template>
