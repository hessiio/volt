<script setup lang="ts">
import { LogOut, Menu, Search, ShoppingCart, User, X } from 'lucide-vue-next'
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'
import { useUiStore } from '@/stores/ui'

const auth = useAuthStore()
const cart = useCartStore()
const ui = useUiStore()
const route = useRoute()
const router = useRouter()

const userMenuOpen = ref(false)
const mobileMenuOpen = ref(false)
const userMenu = ref<HTMLElement | null>(null)

const links = computed(() => [
  {
    label: 'Shop all',
    to: { name: 'shop' },
    active: route.name === 'shop' && !route.query.category,
  },
  {
    label: 'Audio',
    to: { name: 'shop', query: { category: 'audio' } },
    active: route.name === 'shop' && route.query.category === 'audio',
  },
  {
    label: 'Workspace',
    to: { name: 'shop', query: { category: 'workspace' } },
    active: route.name === 'shop' && route.query.category === 'workspace',
  },
  { label: 'Our story', to: { name: 'story' }, active: route.name === 'story' },
])

watch(
  () => route.fullPath,
  () => {
    userMenuOpen.value = false
    mobileMenuOpen.value = false
  },
)

watch(
  () => ui.cartOpen || ui.searchOpen,
  (open) => {
    if (open) mobileMenuOpen.value = false
  },
)

function onDocumentClick(event: Event): void {
  if (
    userMenuOpen.value &&
    userMenu.value &&
    !userMenu.value.contains(event.target as Node)
  ) {
    userMenuOpen.value = false
  }
}

function onKeydown(event: KeyboardEvent): void {
  if (event.key === 'Escape') {
    userMenuOpen.value = false
    mobileMenuOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener('click', onDocumentClick)
  document.addEventListener('keydown', onKeydown)
})
onBeforeUnmount(() => {
  document.removeEventListener('click', onDocumentClick)
  document.removeEventListener('keydown', onKeydown)
})

async function logout(): Promise<void> {
  userMenuOpen.value = false
  await auth.logout()
  ui.toast('You have been logged out.')

  if (
    route.name !== 'home' &&
    route.name !== 'product' &&
    route.name !== 'shop'
  ) {
    await router.push({ name: 'home' })
  }
}
</script>

<template>
  <header
    class="fixed top-0 z-100 flex w-full items-center justify-between border-b border-white/5 bg-ink/80 px-8 py-4 backdrop-blur-xl lg:px-16 lg:py-6"
  >
    <RouterLink
      :to="{ name: 'home' }"
      class="font-head text-[1.8rem] font-extrabold tracking-tighter text-fg hover:text-fg"
      aria-label="VOLT home"
    >
      volt<span class="text-accent">.</span>
    </RouterLink>
    <nav class="hidden gap-10 lg:flex" aria-label="Main">
      <RouterLink
        v-for="link in links"
        :key="link.label"
        :to="link.to"
        class="text-[0.9rem] font-medium tracking-wider uppercase hover:text-fg"
        :class="link.active ? 'text-fg' : 'text-muted'"
        :aria-current="link.active ? 'page' : undefined"
      >
        {{ link.label }}
      </RouterLink>
    </nav>
    <div class="flex items-center gap-6">
      <button
        type="button"
        class="relative bg-transparent text-fg hover:text-accent"
        aria-label="Search"
        @click="ui.openSearch()"
      >
        <Search :size="20" />
      </button>
      <div ref="userMenu" class="relative">
        <button
          v-if="auth.isAuthenticated"
          type="button"
          class="relative bg-transparent text-fg hover:text-accent"
          aria-label="Account menu"
          aria-haspopup="menu"
          :aria-expanded="userMenuOpen"
          @click="userMenuOpen = !userMenuOpen"
        >
          <User :size="20" />
          <span
            class="absolute -top-0.5 -right-1 size-2 rounded-full bg-accent"
          />
        </button>
        <RouterLink
          v-else
          :to="{
            name: 'login',
            query:
              route.name === 'login' || route.name === 'register'
                ? route.query
                : { redirect: route.fullPath },
          }"
          class="relative block text-fg"
          aria-label="Log in"
        >
          <User :size="20" />
        </RouterLink>
        <div
          v-if="auth.isAuthenticated && userMenuOpen"
          role="menu"
          class="absolute top-full right-0 mt-5 w-64 animate-fade-in rounded-2xl border border-line bg-surface p-4 shadow-2xl"
        >
          <p class="truncate font-medium">{{ auth.user?.name }}</p>
          <p class="mb-4 truncate text-sm text-muted">{{ auth.user?.email }}</p>

          <button
            type="button"
            role="menuitem"
            class="flex w-full items-center gap-2 rounded-xl border border-line bg-transparent px-4 py-2.5 text-sm hover:border-accent hover:text-accent"
            @click="logout"
          >
            <LogOut :size="16" />
            Log out
          </button>
        </div>
      </div>
      <button
        type="button"
        class="relative bg-transparent text-fg hover:text-accent"
        :aria-label="
          cart.count > 0
            ? `Open bag, ${cart.count} ${cart.count === 1 ? 'item' : 'items'}`
            : 'Open bag'
        "
        @click="ui.toggleCart()"
      >
        <ShoppingCart :size="20" />

        <span
          class="absolute -top-1.25 -right-2.5 flex size-4.5 items-center justify-center rounded-full bg-accent text-[0.7rem] font-bold text-black transition-all duration-300 ease-volt"
          :class="
            cart.count > 0 ? 'scale-100 opacity-100' : 'scale-0 opacity-0'
          "
          aria-hidden="true"
          >{{ cart.count }}</span
        >
      </button>
      <button
        type="button"
        class="bg-transparent text-fg hover:text-accent lg:hidden"
        :aria-label="mobileMenuOpen ? 'Close menu' : 'Open menu'"
        :aria-expanded="mobileMenuOpen"
        @click="mobileMenuOpen = !mobileMenuOpen"
      >
        <X v-if="mobileMenuOpen" :size="22" />
        <Menu v-else :size="22" />
      </button>
    </div>
    <nav
      v-if="mobileMenuOpen"
      class="absolute top-full left-0 flex w-full animate-fade-in flex-col gap-1 border-b border-white/5 bg-ink/95 px-8 py-4 backdrop-blur-xl lg:hidden"
      aria-label="Mobile"
    >
      <RouterLink
        v-for="link in links"
        :key="link.label"
        :to="link.to"
        class="py-3 text-[0.9rem] font-medium tracking-wider uppercase hover:text-fg"
        :class="link.active ? 'text-fg' : 'text-muted'"
      >
        {{ link.label }}
      </RouterLink>
    </nav>
  </header>
</template>
