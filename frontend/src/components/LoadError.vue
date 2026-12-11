<script setup lang="ts">
withDefaults(
  defineProps<{
    message?: string
    retryLabel?: string
  }>(),
  {
    message: 'Something went wrong. Please try again in a moment.',
    retryLabel: 'Try again',
  },
)

const emit = defineEmits<{
  retry: []
}>()
</script>

<template>
  <div
    class="flex flex-col items-center gap-6 px-8 pb-16 text-center text-muted lg:px-16"
    role="alert"
  >
    <p>{{ message }}</p>

    <button
      type="button"
      class="rounded-full border border-line bg-transparent px-6 py-2.5 text-sm text-fg hover:border-accent hover:text-accent"
      @click="emit('retry')"
    >
      {{ retryLabel }}
    </button>
  </div>
</template>
