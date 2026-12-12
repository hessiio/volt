<script setup lang="ts">
import { ArrowRight } from 'lucide-vue-next'
import { RouterLink } from 'vue-router'
</script>

<template>
  <section class="mx-auto max-w-3xl animate-fade-in px-8 py-16">
    <h1 class="mb-8 text-[3rem] leading-[1.1] lg:text-[4.5rem]">
      Sound, made simple.
    </h1>
    <div class="space-y-6 text-[1.1rem] leading-[1.6] text-muted">
      <p>
        VOLT started with a simple idea: the tech you use every day should feel
        as good as it sounds. Fewer buttons, better materials, and nothing you
        don’t need.
      </p>
      <p>
        We choose a small range of products and make each one properly:
        headphones that quiet the world on demand, speakers that fill a room,
        and desk companions that stay out of your way.
      </p>
      <p>
        Thoughtfully chosen tech. Beautifully simple. Designed to make life
        sound better.
      </p>
    </div>
    <RouterLink
      :to="{ name: 'shop' }"
      class="btn-primary mt-12 hover:text-black"
    >
      Browse the collection
      <ArrowRight :size="20" />
    </RouterLink>
  </section>
</template>
