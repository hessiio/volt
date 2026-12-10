import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { request } from '@/lib/http'
import type { CartItem, CartPayload, OrderPayload, Product } from '@/types'

export const useCartStore = defineStore('cart', () => {
  const items = ref<CartItem[]>([])
  const count = ref(0)
  const totalCents = ref(0)
  const pending = ref(0)
  const busy = computed(() => pending.value > 0)

  function apply(payload: CartPayload): void {
    items.value = payload.data
    count.value = payload.meta.count
    totalCents.value = payload.meta.total_cents
  }

  function clear(): void {
    items.value = []
    count.value = 0
    totalCents.value = 0
  }

  async function run<T>(task: () => Promise<T>): Promise<T> {
    pending.value++
    try {
      return await task()
    } finally {
      pending.value--
    }
  }

  async function fetch(): Promise<void> {
    apply(await request<CartPayload>('/cart'))
  }

  function add(
    product: Product,
    color: string,
    quantity: number,
  ): Promise<void> {
    return run(async () => {
      apply(
        await request('/cart', {
          method: 'POST',
          body: { product_id: product.id, color, quantity },
        }),
      )
    })
  }

  function setQuantity(itemId: number, quantity: number): Promise<void> {
    return run(async () => {
      apply(
        await request(`/cart/${itemId}`, {
          method: 'PATCH',
          body: { quantity },
        }),
      )
    })
  }

  function remove(itemId: number): Promise<void> {
    return run(async () => {
      apply(await request(`/cart/${itemId}`, { method: 'DELETE' }))
    })
  }

  function checkout(): Promise<number> {
    return run(async () => {
      const { data } = await request<OrderPayload>('/checkout', {
        method: 'POST',
      })
      clear()
      return data.id
    })
  }

  return {
    items,
    count,
    totalCents,
    busy,
    clear,
    fetch,
    add,
    setQuantity,
    remove,
    checkout,
  }
})
