import { useRouter, useRoute } from 'vue-router'
import { ApiError } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'
import { useUiStore } from '@/stores/ui'
import type { Product } from '@/types'

export function useAddToCart() {
  const auth = useAuthStore()
  const cart = useCartStore()
  const ui = useUiStore()

  const router = useRouter()
  const route = useRoute()

  async function addToCart(
    product: Product,
    color: string,
    quantity: number = 1,
  ): Promise<boolean> {
    if (!auth.isAuthenticated) {
      ui.toast('Log in to add items to your bag.', 'error')
      await router.push({
        name: 'login',
        query: { redirect: route.fullPath },
      })
      return false
    }

    try {
      await cart.add(product, color, quantity)

      ui.openCart()

      return true
    } catch (error) {
      ui.toast(
        error instanceof ApiError
          ? error.message
          : 'Could not add to your bag.',
        'error',
      )

      return false
    }
  }

  return { addToCart }
}
