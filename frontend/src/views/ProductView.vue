<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { RouterLink } from 'vue-router'
import LoadError from '@/components/LoadError.vue'
import QuantityStepper from '@/components/QuantityStepper.vue'
import SafeImage from '@/components/SafeImage.vue'
import { useAddToCart } from '@/composables/useAddToCart'
import { formatPrice } from '@/lib/format'
import { ApiError } from '@/lib/http'
import { fetchProduct } from '@/lib/products'
import type { Product } from '@/types'

const props = defineProps<{
  slug: string
}>()

const { addToCart } = useAddToCart()

const product = ref<Product | null>(null)
const loading = ref(true)
const notFound = ref(false)
const failed = ref(false)

const quantity = ref(1)
const activeImage = ref(0)
const color = ref('')
const adding = ref(false)

let latestLoad = 0

const mainImage = computed(
  () =>
    product.value?.gallery[activeImage.value] ?? product.value?.image_url ?? '',
)

/** Bundled copy of the gallery image at `index`, used if the remote one fails. */
function localImage(index: number): string | undefined {
  return product.value?.local_gallery[index] ?? product.value?.local_image_url
}

async function load(): Promise<void> {
  // Only the most recent request may update the page.
  const id = ++latestLoad

  loading.value = true
  notFound.value = false
  failed.value = false
  product.value = null

  try {
    const loaded = await fetchProduct(props.slug)
    if (id !== latestLoad) return

    product.value = loaded
    activeImage.value = 0
    color.value = loaded.colors[0]?.name ?? ''
    quantity.value = 1
    document.title = `${loaded.name} · VOLT`
  } catch (error) {
    if (id !== latestLoad) return

    if (error instanceof ApiError && error.status === 404) {
      notFound.value = true
    } else {
      failed.value = true
    }
  } finally {
    if (id === latestLoad) loading.value = false
  }
}

watch(() => props.slug, load, { immediate: true })

async function add(): Promise<void> {
  if (!product.value || adding.value) return

  adding.value = true
  try {
    if (await addToCart(product.value, color.value, quantity.value)) {
      quantity.value = 1
    }
  } finally {
    adding.value = false
  }
}
</script>

<template>
  <section class="animate-fade-in">
    <div
      v-if="product"
      class="grid grid-cols-1 gap-8 px-8 py-8 lg:grid-cols-[1.2fr_1fr] lg:gap-24 lg:px-16"
    >
      <div class="h-fit lg:sticky lg:top-30">
        <div
          class="mb-4 flex h-100 items-center justify-center rounded-3xl bg-surface lg:h-150"
        >
          <SafeImage
            :src="mainImage"
            :fallback="localImage(activeImage)"
            :alt="product.name"
            class="size-[70%] object-contain"
          />
        </div>

        <div class="flex gap-4">
          <button
            v-for="(image, index) in product.gallery"
            :key="image"
            type="button"
            class="flex size-20 items-center justify-center rounded-xl border-2 bg-surface"
            :class="
              index === activeImage ? 'border-accent' : 'border-transparent'
            "
            :aria-label="`Show image ${index + 1} of ${product.gallery.length}`"
            :aria-pressed="index === activeImage"
            @click="activeImage = index"
          >
            <SafeImage
              :src="image"
              :fallback="localImage(index)"
              alt=""
              class="size-[70%] object-contain"
            />
          </button>
        </div>
      </div>

      <div class="pt-8">
        <nav
          class="mb-4 flex flex-wrap gap-2 text-[0.9rem] text-muted"
          aria-label="Breadcrumb"
        >
          <RouterLink :to="{ name: 'shop' }" class="text-muted hover:text-fg">
            Shop all
          </RouterLink>
          <span aria-hidden="true">/</span>
          <RouterLink
            :to="{ name: 'shop', query: { category: product.category } }"
            class="text-muted capitalize hover:text-fg"
          >
            {{ product.category }}
          </RouterLink>
          <span aria-hidden="true">/</span>
          <span aria-current="page">{{ product.name }}</span>
        </nav>

        <h1 class="mb-2 text-[3.5rem]">{{ product.name }}</h1>

        <div class="mb-8 text-2xl font-semibold text-accent">
          {{ formatPrice(product.price_cents) }}
        </div>

        <p class="mb-10 text-[1.1rem] leading-[1.6] text-muted">
          {{ product.description }}
        </p>

        <div>
          <h4 class="mb-4 font-body font-medium tracking-normal text-muted">
            Color: <span class="text-fg">{{ color }}</span>
          </h4>

          <div class="mb-10 flex gap-4">
            <button
              v-for="option in product.colors"
              :key="option.name"
              type="button"
              class="relative size-10 rounded-full border-2 border-transparent hover:scale-110"
              :class="
                option.name === color
                  ? 'after:absolute after:-inset-1.25 after:rounded-full after:border after:border-accent'
                  : ''
              "
              :style="{ backgroundColor: option.hex }"
              :aria-label="option.name"
              :aria-pressed="option.name === color"
              @click="color = option.name"
            />
          </div>
        </div>

        <div class="mb-12 flex gap-4">
          <QuantityStepper v-model="quantity" />

          <button
            type="button"
            class="btn-primary flex-1 text-[1.1rem]"
            :disabled="adding"
            @click="add"
          >
            Add to bag
          </button>
        </div>

        <div class="grid grid-cols-2 gap-8 border-t border-line pt-8">
          <div v-for="feature in product.features" :key="feature.title">
            <h4 class="mb-2 font-body text-base tracking-normal">
              {{ feature.title }}
            </h4>
            <p class="text-[0.9rem] text-muted">{{ feature.text }}</p>
          </div>
        </div>
      </div>
    </div>

    <div v-else-if="notFound" class="px-8 py-24 text-center lg:px-16">
      <h1 class="mb-4 text-[3rem]">Product not found</h1>
      <p class="mb-8 text-muted">We couldn’t find what you were looking for.</p>
      <RouterLink :to="{ name: 'shop' }" class="btn-primary hover:text-black">
        Back to the shop
      </RouterLink>
    </div>

    <LoadError
      v-else-if="failed"
      message="We couldn’t load this product right now. Please try again in a moment."
      @retry="load"
    />

    <p v-else-if="loading" class="px-8 py-24 text-center text-muted lg:px-16">
      Loading…
    </p>
  </section>
</template>
