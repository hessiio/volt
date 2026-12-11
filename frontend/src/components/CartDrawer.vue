<script setup lang="ts">
import { Trash2, X } from 'lucide-vue-next'
import { onBeforeUnmount, onMounted } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import QuantityStepper from '@/components/QuantityStepper.vue'
import SafeImage from '@/components/SafeImage.vue'
import { formatMoney } from '@/lib/format'
import { ApiError } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'
import { useUiStore } from '@/stores/ui'

const auth = useAuthStore()
const cart = useCartStore()
const ui = useUiStore()
const router = useRouter()

function fail(error: unknown): void {
  ui.toast(
    error instanceof ApiError ? error.message : 'Something went wrong.',
    'error',
  )
}

async function changeQuantity(itemId: number, quantity: number): Promise<void> {
  try {
    await cart.setQuantity(itemId, quantity)
  } catch (error) {
    fail(error)
  }
}

async function removeItem(itemId: number): Promise<void> {
  try {
    await cart.remove(itemId)
  } catch (error) {
    fail(error)
  }
}

async function checkout(): Promise<void> {
  try {
    const orderId = await cart.checkout()

    ui.closeCart()

    ui.toast(`Order #${orderId} placed. Thank you!`)
  } catch (error) {
    fail(error)
  }
}

function goToLogin(): void {
  ui.closeCart()

  void router.push({
    name: 'login',
    query: { redirect: router.currentRoute.value.fullPath },
  })
}

function onKeydown(event: KeyboardEvent): void {
  if (event.key === 'Escape' && ui.cartOpen) ui.closeCart()
}

onMounted(() => document.addEventListener('keydown', onKeydown))
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown))
</script>

<template>
  <div
    class="fixed inset-0 z-200 bg-black/70 backdrop-blur-sm transition-all duration-300 ease-volt"
    :class="ui.cartOpen ? 'visible opacity-100' : 'invisible opacity-0'"
    aria-hidden="true"
    @click="ui.closeCart()"
  />

  <aside
    class="fixed top-0 right-0 z-201 flex h-screen w-112.5 max-w-full flex-col border-l border-line bg-ink p-8 transition-transform duration-300 ease-volt"
    :class="ui.cartOpen ? 'translate-x-0' : 'translate-x-full'"
    :inert="ui.cartOpen ? undefined : true"
    role="dialog"
    aria-modal="true"
    aria-label="Your bag"
  >
    <div
      class="mb-8 flex items-center justify-between border-b border-line pb-4"
    >
      <h2 class="text-2xl">Your Bag</h2>

      <button
        type="button"
        class="bg-transparent text-fg hover:text-accent"
        aria-label="Close bag"
        @click="ui.closeCart()"
      >
        <X :size="24" />
      </button>
    </div>

    <div class="flex flex-1 flex-col gap-6 overflow-y-auto">
      <div v-if="!auth.isAuthenticated" class="mt-16 text-center text-muted">
        <p class="mb-6">Log in to see your bag.</p>

        <button type="button" class="btn-primary" @click="goToLogin">
          Log in
        </button>
      </div>
      <p
        v-else-if="cart.items.length === 0"
        class="mt-16 text-center text-muted"
      >
        Your bag is currently empty.
      </p>
      <template v-else>
        <div
          v-for="item in cart.items"
          :key="item.id"
          class="grid grid-cols-[80px_1fr_auto] items-center gap-4"
        >
          <RouterLink
            :to="{ name: 'product', params: { slug: item.product.slug } }"
            class="flex h-20 items-center justify-center rounded-lg bg-surface"
            @click="ui.closeCart()"
          >
            <SafeImage
              :src="item.product.image_url"
              :fallback="item.product.local_image_url"
              :alt="item.product.name"
              class="size-3/5 object-contain"
            />
          </RouterLink>
          <div>
            <h4 class="mb-1 font-body text-base">
              {{ item.product.name }}
            </h4>

            <p class="mb-2 text-[0.9rem] text-muted">
              {{ item.color }}
            </p>

            <QuantityStepper
              compact
              :model-value="item.quantity"
              :disabled="cart.busy"
              @update:model-value="changeQuantity(item.id, $event)"
            />
          </div>
          <div class="flex h-full flex-col items-end justify-between">
            <span class="font-semibold text-accent">
              {{ formatMoney(item.line_total_cents) }}
            </span>

            <button
              type="button"
              class="bg-transparent text-muted hover:text-red-400 disabled:opacity-40"
              :disabled="cart.busy"
              :aria-label="`Remove ${item.product.name} from your bag`"
              @click="removeItem(item.id)"
            >
              <Trash2 :size="18" />
            </button>
          </div>
        </div>
      </template>
    </div>
    <div class="border-t border-line pt-8">
      <div class="mb-6 flex justify-between text-xl font-semibold">
        <span>Total</span>
        <span>{{ formatMoney(cart.totalCents) }}</span>
      </div>

      <button
        type="button"
        class="w-full rounded-full bg-accent p-5 text-center text-[1.1rem] font-semibold text-black hover:bg-accent-hover disabled:pointer-events-none disabled:opacity-60"
        :disabled="
          cart.busy || cart.items.length === 0 || !auth.isAuthenticated
        "
        @click="checkout"
      >
        Checkout
      </button>
    </div>
  </aside>
</template>
