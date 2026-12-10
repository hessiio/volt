import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { request, tokenStorage, ApiError } from '@/lib/http'
import { useCartStore } from '@/stores/cart'
import type { AuthPayload, User } from '@/types'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const ready = ref(false)

  const isAuthenticated = computed(() => user.value !== null)

  /* restores the session from a stored token (called once on app start) */
  async function init(): Promise<void> {
    if (ready.value) return
    if (tokenStorage.get()) {
      try {
        const { data } = await request<{ data: User }>('/user')
        user.value = data
        await useCartStore().fetch()
      } catch (error) {
        if (error instanceof ApiError && error.status === 401) reset()
      }
    }
    ready.value = true
  }

  async function authenticate(
    path: '/login' | '/register',
    body: Record<string, string>,
  ): Promise<void> {
    const payload = await request<AuthPayload>(path, {
      method: 'POST',
      body,
    })
    tokenStorage.set(payload.token)
    user.value = payload.user
    await useCartStore()
      .fetch()
      .catch(() => {})
  }

  function login(email: string, password: string): Promise<void> {
    return authenticate('/login', { email, password })
  }

  function register(
    name: string,
    email: string,
    password: string,
  ): Promise<void> {
    return authenticate('/register', { name, email, password })
  }

  async function logout(): Promise<void> {
    try {
      await request('/logout', { method: 'POST' })
    } catch {
      /* The token is discarded locally either way */
    }
    reset()
  }

  function reset(): void {
    tokenStorage.clear()
    user.value = null
    useCartStore().clear()
  }

  return {
    user,
    ready,
    isAuthenticated,
    init,
    login,
    register,
    logout,
    reset,
  }
})
