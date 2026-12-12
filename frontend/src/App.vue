<script setup lang="ts">
import { watchEffect } from 'vue'
import { RouterView } from 'vue-router'
import AppHeader from '@/components/AppHeader.vue'
import CartDrawer from '@/components/CartDrawer.vue'
import SearchOverlay from '@/components/SearchOverlay.vue'
import ToastHost from '@/components/ToastHost.vue'
import { useUiStore } from '@/stores/ui'

const ui = useUiStore()

// Lock page scroll while a drawer or overlay is open.
watchEffect(() => {
  document.body.style.overflow = ui.cartOpen || ui.searchOpen ? 'hidden' : ''
})
</script>

<template>
  <AppHeader />

  <main class="min-h-screen pt-25">
    <RouterView v-slot="{ Component, route }">
      <component :is="Component" :key="route.path" />
    </RouterView>
  </main>

  <CartDrawer />
  <SearchOverlay />
  <ToastHost />
</template>
