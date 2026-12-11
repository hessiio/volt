<script setup lang="ts">
import { Plus } from 'lucide-vue-next'
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import SafeImage from '@/components/SafeImage.vue'
import { useAddToCart } from '@/composables/useAddToCart'
import { formatPrice } from '@/lib/format'
import type { Product } from '@/types'

const props = defineProps<{
  product: Product
}>()

const { addToCart } = useAddToCart()
const adding = ref(false)

async function quickAdd(): Promise<void> {
  const color = props.product.colors[0]?.name
  if (!color || adding.value) return

  adding.value = true
  try {
    await addToCart(props.product, color, 1)
  } finally {
    adding.value = false
  }
}
</script>

<template>
  <article
    class="group relative overflow-hidden rounded-2xl border border-transparent bg-surface p-6 transition-all duration-300 ease-volt hover:-translate-y-1.25 hover:border-accent/30"
  >
    <div
      class="mb-6 flex h-62.5 items-center justify-center overflow-hidden rounded-xl bg-surface-2"
    >
      <SafeImage
        :src="product.image_url"
        :fallback="product.local_image_url"
        :alt="product.name"
        loading="lazy"
        class="size-4/5 object-contain transition-all duration-300 ease-volt motion-reduce:transform-none group-hover:-rotate-3 group-hover:scale-110"
      />
    </div>

    <div class="flex items-center justify-between gap-4">
      <h3 class="font-body text-[1.1rem] font-medium tracking-normal">
        <RouterLink
          :to="{ name: 'product', params: { slug: product.slug } }"
          class="text-fg after:absolute after:inset-0 hover:text-fg"
        >
          {{ product.name }}
        </RouterLink>
      </h3>
      <span class="font-semibold text-accent">{{
        formatPrice(product.price_cents)
      }}</span>
    </div>

    <button
      type="button"
      class="absolute -bottom-12.5 left-0 z-10 flex w-full items-center justify-center gap-2 bg-accent/90 p-4 font-semibold text-black backdrop-blur-sm focus-visible:bottom-0 group-hover:bottom-0 disabled:opacity-70 disabled:cursor-not-allowed [@media(hover:none)]:bottom-0"
      :disabled="adding"
      :aria-label="`Quick add ${product.name} to your bag`"
      @click="quickAdd"
    >
      Quick Add
      <Plus :size="18" />
    </button>
  </article>
</template>
