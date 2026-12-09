import { defineStore } from 'pinia'
import { ref } from 'vue'

export interface Toast {
  id: number
  message: string
  kind: 'success' | 'error'
}

const TOAST_DURATION_MS = 4000
const MAX_TOASTS = 3

let nextToastId = 1

export const useUiStore = defineStore('ui', () => {
  const cartOpen = ref(false)
  const searchOpen = ref(false)
  const toasts = ref<Toast[]>([])

  const toastTimers = new Map<number, ReturnType<typeof setTimeout>>()

  function openCart(): void {
    searchOpen.value = false
    cartOpen.value = true
  }

  function closeCart(): void {
    cartOpen.value = false
  }

  function toggleCart(): void {
    if (cartOpen.value) closeCart()
    else openCart()
  }

  function openSearch(): void {
    cartOpen.value = false
    searchOpen.value = true
  }

  function closeSearch(): void {
    searchOpen.value = false
  }

  function toast(message: string, kind: Toast['kind'] = 'success'): void {
    const id = nextToastId++

    // Keep only the newest toasts so rapid actions can't flood the screen.
    const next = [...toasts.value, { id, message, kind }]
    for (const dropped of next.slice(0, -MAX_TOASTS)) {
      clearToastTimer(dropped.id)
    }
    toasts.value = next.slice(-MAX_TOASTS)

    toastTimers.set(
      id,
      setTimeout(() => dismissToast(id), TOAST_DURATION_MS),
    )
  }

  function dismissToast(id: number): void {
    clearToastTimer(id)
    toasts.value = toasts.value.filter((item) => item.id !== id)
  }

  function clearToastTimer(id: number): void {
    const timer = toastTimers.get(id)
    if (timer !== undefined) {
      clearTimeout(timer)
      toastTimers.delete(id)
    }
  }

  return {
    cartOpen,
    searchOpen,
    toasts,
    openCart,
    closeCart,
    toggleCart,
    openSearch,
    closeSearch,
    toast,
    dismissToast,
  }
})
