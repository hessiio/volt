<script setup lang="ts">
import { RouterLink } from 'vue-router'
</script>

<template>
  <section class="animate-fade-in px-8 py-24 text-center lg:px-16">
    <h1 class="mb-4 text-[4rem]">404</h1>
    <p class="mb-8 text-muted">This page doesn’t exist.</p>
    <RouterLink :to="{ name: 'home' }" class="btn-primary hover:text-black"
      >Back home</RouterLink
    >
  </section>
</template>
