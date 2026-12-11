<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import LoadError from '@/components/LoadError.vue'
import ProductCard from '@/components/ProductCard.vue'
import { fetchProducts } from '@/lib/products'
import type { Product } from '@/types'

const route = useRoute()

const products = ref<Product[]>([])
const loading = ref(true)
const failed = ref(false)

let latestLoad = 0

const category = computed(() =>
  typeof route.query.category === 'string' ? route.query.category : undefined,
)

const term = computed(() =>
  typeof route.query.q === 'string' ? route.query.q : undefined,
)

const heading = computed(() => {
  if (term.value) return `Results for “${term.value}”`
  if (category.value === 'audio') return 'Audio'
  if (category.value === 'workspace') return 'Workspace'
  return 'Shop all'
})

async function load(): Promise<void> {
  // Only the most recent request may update the page.
  const id = ++latestLoad

  loading.value = true
  failed.value = false

  try {
    const result = await fetchProducts({
      category: category.value,
      q: term.value,
    })
    if (id !== latestLoad) return
    products.value = result
  } catch {
    if (id !== latestLoad) return
    products.value = []
    failed.value = true
  } finally {
    if (id === latestLoad) loading.value = false
  }
}

watch([category, term], load, { immediate: true })
</script>

<template>
  <section class="animate-fade-in">
    <div class="px-8 pt-16 pb-8 lg:px-16">
      <h1 class="text-[3rem] lg:text-[4rem]">{{ heading }}</h1>

      <p v-if="loading" class="mt-3 text-muted">Loading…</p>
      <p v-else-if="!failed" class="mt-3 text-muted">
        {{ products.length }}
        {{ products.length === 1 ? 'product' : 'products' }}
      </p>
    </div>

    <div
      v-if="products.length"
      class="grid grid-cols-1 gap-8 px-8 pb-8 sm:grid-cols-2 lg:grid-cols-4 lg:px-16 lg:pb-16"
    >
      <ProductCard
        v-for="product in products"
        :key="product.id"
        :product="product"
      />
    </div>

    <LoadError
      v-else-if="failed"
      message="We couldn’t load products right now. Please try again in a moment."
      @retry="load"
    />

    <p v-else-if="!loading" class="px-8 pb-16 text-muted lg:px-16">
      Nothing matched. Try another search.
    </p>
  </section>
</template>
