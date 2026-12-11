<script setup lang="ts">
import { ArrowRight } from 'lucide-vue-next'
import { onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import ProductCard from '@/components/ProductCard.vue'
import SafeImage from '@/components/SafeImage.vue'
import { fetchProducts } from '@/lib/products'
import type { Product } from '@/types'

const HERO_IMAGE =
  'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1000&auto=format&fit=crop'

const HERO_IMAGE_LOCAL = '/images/hero.jpg'

const products = ref<Product[]>([])
const loading = ref(true)
const failed = ref(false)

async function load(): Promise<void> {
  loading.value = true
  failed.value = false

  try {
    products.value = await fetchProducts()
  } catch {
    failed.value = true
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>

<template>
  <section class="animate-fade-in">
    <div
      class="grid min-h-[70vh] grid-cols-1 items-center gap-16 p-8 lg:grid-cols-2 lg:p-16"
    >
      <div>
        <h1 class="mb-6 text-[3.5rem] leading-[1.1] lg:text-[5rem]">
          Tune into<br />your everyday.
        </h1>

        <p class="mb-12 max-w-[80%] text-[1.2rem] text-muted">
          Thoughtfully chosen tech. Beautifully simple. Designed to make life
          sound better.
        </p>

        <RouterLink
          :to="{ name: 'product', params: { slug: 'arc-headphones' } }"
          class="btn-primary text-black hover:text-black"
        >
          Discover Arc
          <ArrowRight :size="20" />
        </RouterLink>
      </div>
      <div
        class="relative h-100 w-full overflow-hidden rounded-[20px] bg-[#2a2a2a] lg:h-150"
      >
        <SafeImage
          :src="HERO_IMAGE"
          :fallback="HERO_IMAGE_LOCAL"
          alt="Headphones"
          class="size-full object-cover transition-transform duration-[10s] ease-[ease] hover:scale-105"
          fetchpriority="high"
        />
      </div>
    </div>
    <div
      class="flex flex-wrap items-end justify-between gap-4 px-8 pt-16 pb-8 lg:px-16"
    >
      <h2 class="text-[2.5rem]">Small upgrades. Big difference.</h2>

      <RouterLink :to="{ name: 'shop' }" class="inline-flex items-center gap-2">
        Explore the collection
        <ArrowRight :size="18" />
      </RouterLink>
    </div>
    <div
      class="grid grid-cols-1 gap-8 px-8 pb-8 sm:grid-cols-2 lg:grid-cols-4 lg:px-16 lg:pb-16"
    >
      <ProductCard
        v-for="product in products"
        :key="product.id"
        :product="product"
      />
    </div>
    <div
      v-if="failed"
      class="flex flex-col items-center gap-6 px-8 pb-16 text-center text-muted lg:px-16"
      role="alert"
    >
      <p>
        We couldn’t load the collection right now. Please try again in a moment.
      </p>

      <button
        type="button"
        class="rounded-full border border-line bg-transparent px-6 py-2.5 text-sm text-fg hover:border-accent hover:text-accent"
        @click="load"
      >
        Try again
      </button>
    </div>

    <p v-else-if="loading" class="px-8 pb-16 text-center text-muted lg:px-16">
      Loading…
    </p>
    <p
      v-else-if="!products.length"
      class="px-8 pb-16 text-center text-muted lg:px-16"
    >
      No products available yet.
    </p>
  </section>
</template>
