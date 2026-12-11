<script setup lang="ts">
import { Search, X } from 'lucide-vue-next'
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import SafeImage from '@/components/SafeImage.vue'
import { formatPrice } from '@/lib/format'
import { request } from '@/lib/http'
import { useUiStore } from '@/stores/ui'
import type { Product } from '@/types'

const SEARCH_DEBOUNCE_MS = 250
const MAX_QUERY_LENGTH = 100

const ui = useUiStore()
const router = useRouter()

const input = ref<HTMLInputElement | null>(null)
const term = ref('')
const results = ref<Product[]>([])
const loading = ref(false)
const searched = ref(false)
const failed = ref(false)

let timer: ReturnType<typeof setTimeout> | undefined
let controller: AbortController | undefined
let opener: HTMLElement | null = null

function isAbort(error: unknown): boolean {
  return error instanceof DOMException && error.name === 'AbortError'
}

function resetSearch(): void {
  controller?.abort()
  results.value = []
  searched.value = false
  loading.value = false
  failed.value = false
}

async function search(query: string): Promise<void> {
  controller?.abort()
  controller = new AbortController()
  loading.value = true
  failed.value = false

  try {
    const { data } = await request<{ data: Product[] }>('/products', {
      query: { q: query },
      signal: controller.signal,
    })
    results.value = data
    searched.value = true
    loading.value = false
  } catch (error) {
    if (isAbort(error)) return

    results.value = []
    failed.value = true
    loading.value = false
  }
}

watch(term, (value) => {
  clearTimeout(timer)

  const query = value.trim()
  if (!query) {
    resetSearch()
    return
  }

  timer = setTimeout(() => void search(query), SEARCH_DEBOUNCE_MS)
})

watch(
  () => ui.searchOpen,
  async (open) => {
    if (open) {
      opener =
        document.activeElement instanceof HTMLElement
          ? document.activeElement
          : null
      await nextTick()
      input.value?.focus()
    } else {
      term.value = ''
      opener?.focus()
      opener = null
    }
  },
)

function submit(): void {
  const query = term.value.trim()
  if (!query) return

  ui.closeSearch()
  void router.push({ name: 'shop', query: { q: query } })
}

function onKeydown(event: KeyboardEvent): void {
  if (event.key === 'Escape' && ui.searchOpen) ui.closeSearch()
}

onMounted(() => document.addEventListener('keydown', onKeydown))
onBeforeUnmount(() => {
  document.removeEventListener('keydown', onKeydown)
  clearTimeout(timer)
  controller?.abort()
})
</script>

<template>
  <div
    class="fixed inset-0 z-150 overflow-y-auto bg-ink/95 backdrop-blur-xl transition-all duration-300 ease-volt"
    :class="ui.searchOpen ? 'visible opacity-100' : 'invisible opacity-0'"
    :inert="ui.searchOpen ? undefined : true"
    role="dialog"
    aria-modal="true"
    aria-label="Search products"
    @click.self="ui.closeSearch()"
  >
    <div class="mx-auto w-full max-w-3xl px-6 pt-28 lg:pt-32">
      <form class="relative" role="search" @submit.prevent="submit">
        <Search
          :size="22"
          class="pointer-events-none absolute top-1/2 left-5 -translate-y-1/2 text-muted"
        />
        <input
          ref="input"
          v-model="term"
          type="search"
          :maxlength="MAX_QUERY_LENGTH"
          autocomplete="off"
          placeholder="Search headphones, speakers, keyboards…"
          aria-label="Search products"
          class="field rounded-full py-5 pr-14 pl-14 text-lg"
        />
        <button
          type="button"
          class="absolute top-1/2 right-5 -translate-y-1/2 bg-transparent text-muted hover:text-fg"
          aria-label="Close search"
          @click="ui.closeSearch()"
        >
          <X :size="22" />
        </button>
      </form>

      <ul v-if="results.length" class="mt-6 flex flex-col gap-3 pb-12">
        <li v-for="product in results" :key="product.id">
          <RouterLink
            :to="{ name: 'product', params: { slug: product.slug } }"
            class="flex items-center gap-4 rounded-2xl bg-surface p-3 text-fg hover:bg-surface-2 hover:text-fg"
            @click="ui.closeSearch()"
          >
            <span
              class="flex size-16 shrink-0 items-center justify-center rounded-lg bg-surface-2"
            >
              <SafeImage
                :src="product.image_url"
                :fallback="product.local_image_url"
                :alt="product.name"
                class="size-3/5 object-contain"
              />
            </span>
            <span class="flex-1">
              <span class="block font-medium">{{ product.name }}</span>
              <span class="block text-sm text-muted capitalize">{{
                product.category
              }}</span>
            </span>
            <span class="pr-3 font-semibold text-accent">
              {{ formatPrice(product.price_cents) }}
            </span>
          </RouterLink>
        </li>
      </ul>

      <div
        class="mt-10 text-center text-muted"
        role="status"
        aria-live="polite"
      >
        <p v-if="failed">Search is unavailable right now. Please try again.</p>
        <p v-else-if="loading && !results.length">Searching…</p>
        <p v-else-if="searched && !results.length">
          No products match “{{ term.trim() }}”.
        </p>
        <p v-if="results.length" class="sr-only">
          {{ results.length }} {{ results.length === 1 ? 'result' : 'results' }}
        </p>
      </div>
    </div>
  </div>
</template>
