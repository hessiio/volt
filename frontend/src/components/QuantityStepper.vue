<script setup lang="ts">
import { Minus, Plus } from 'lucide-vue-next'

const props = withDefaults(
  defineProps<{
    modelValue: number
    min?: number
    max?: number
    compact?: boolean
    disabled?: boolean
  }>(),
  {
    min: 1,
    max: 99,
    compact: false,
    disabled: false,
  },
)

const emit = defineEmits<{
  'update:modelValue': [value: number]
}>()

function step(delta: number): void {
  const next = Math.min(
    props.max,
    Math.max(props.min, props.modelValue + delta),
  )

  if (next !== props.modelValue) emit('update:modelValue', next)
}
</script>

<template>
  <div
    class="inline-flex items-center rounded-full border border-line bg-surface"
    :class="compact ? 'px-1 py-0.5' : 'px-4 py-2'"
  >
    <button
      type="button"
      class="flex items-center justify-center bg-transparent text-fg hover:text-accent disabled:opacity-40"
      :class="compact ? 'size-7' : 'px-2.5'"
      :disabled="disabled || modelValue <= min"
      aria-label="Decrease quantity"
      @click="step(-1)"
    >
      <Minus :size="compact ? 14 : 18" />
    </button>

    <span
      class="text-center font-semibold"
      :class="compact ? 'w-6 text-sm' : 'w-7.5'"
      aria-live="polite"
      >{{ modelValue }}</span
    >

    <button
      type="button"
      class="flex items-center justify-center bg-transparent text-fg hover:text-accent disabled:opacity-40"
      :class="compact ? 'size-7' : 'px-2.5'"
      :disabled="disabled || modelValue >= max"
      aria-label="Increase quantity"
      @click="step(1)"
    >
      <Plus :size="compact ? 14 : 18" />
    </button>
  </div>
</template>
