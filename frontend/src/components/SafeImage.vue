<script setup lang="ts">
import { ref, watch } from 'vue'

defineOptions({ inheritAttrs: false })

const props = defineProps<{
  /** Remote image URL, tried first. */
  src: string

  /** Bundled copy used if the remote image fails to load. */
  fallback?: string
  alt: string
}>()

const current = ref(props.src)

watch(
  () => [props.src, props.fallback],
  () => {
    current.value = props.src
  },
)

function onError(): void {
  // Swap to the local copy once; never loop if that fails too.
  if (props.fallback && current.value !== props.fallback) {
    current.value = props.fallback
  }
}
</script>

<template>
  <img v-bind="$attrs" :src="current" :alt="alt" @error="onError" />
</template>
