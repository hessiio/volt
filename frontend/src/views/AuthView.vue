<script setup lang="ts">
import { computed, reactive, ref, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { ApiError } from '@/lib/http'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'

const props = defineProps<{ mode: 'register' | 'login' }>()

const auth = useAuthStore()
const ui = useUiStore()
const route = useRoute()
const router = useRouter()

const form = reactive({ name: '', email: '', password: '' })

const errors = ref<Record<string, string[]>>({})
const message = ref('')
const submitting = ref(false)

const isRegister = computed(() => props.mode === 'register')

const redirectTo = computed(() => {
  const target = route.query.redirect
  return typeof target === 'string' &&
    target.startsWith('/') &&
    !target.startsWith('//')
    ? target
    : '/'
})

const switchLink = computed(() => ({
  name: isRegister.value ? 'login' : 'register',
  query: route.query.redirect
    ? { redirect: route.query.redirect as string }
    : {},
}))

async function submit(): Promise<void> {
  if (submitting.value) return

  submitting.value = true
  errors.value = {}
  message.value = ''

  try {
    if (isRegister.value) {
      await auth.register(form.name, form.email, form.password)
    } else {
      await auth.login(form.email, form.password)
    }

    ui.toast(isRegister.value ? 'Welcome to VOLT!' : 'Welcome back!')

    await router.push(redirectTo.value)
  } catch (error) {
    if (error instanceof ApiError) {
      errors.value = error.errors
      message.value = Object.keys(error.errors).length ? '' : error.message
    } else {
      message.value = 'Something went wrong. Please try again.'
    }
  } finally {
    submitting.value = false
  }
}

watch(
  () => props.mode,
  () => {
    errors.value = {}
    message.value = ''
    form.password = ''
  },
)
</script>

<template>
  <section class="mx-auto w-full max-w-md animate-fade-in px-6 py-16">
    <h1 class="mb-2 text-[2.5rem]">
      {{ isRegister ? 'Create account' : 'Log in' }}
    </h1>
    <p class="mb-10 text-muted">
      {{
        isRegister
          ? 'Join VOLT to keep a bag and check out faster.'
          : 'Welcome back. Sign in to manage your bag.'
      }}
    </p>

    <form class="flex flex-col gap-5" novalidate @submit.prevent="submit">
      <p
        v-if="message"
        role="alert"
        class="rounded-xl border border-red-400/40 bg-red-400/10 px-4 py-3 text-sm text-red-300"
      >
        {{ message }}
      </p>

      <label v-if="isRegister" class="flex flex-col gap-2 text-sm text-muted">
        Name
        <input
          v-model="form.name"
          type="text"
          autocomplete="name"
          required
          class="field"
        />
        <span v-if="errors.name" class="text-red-400">{{
          errors.name[0]
        }}</span>
      </label>

      <label class="flex flex-col gap-2 text-sm text-muted">
        Email
        <input
          v-model="form.email"
          type="email"
          autocomplete="email"
          required
          class="field"
        />
        <span v-if="errors.email" class="text-red-400">{{
          errors.email[0]
        }}</span>
      </label>

      <label class="flex flex-col gap-2 text-sm text-muted">
        Password
        <input
          v-model="form.password"
          type="password"
          :autocomplete="isRegister ? 'new-password' : 'current-password'"
          :minlength="isRegister ? 8 : undefined"
          required
          class="field"
        />
        <span v-if="errors.password" class="text-red-400">{{
          errors.password[0]
        }}</span>
        <span v-else-if="isRegister" class="text-xs"
          >At least 8 characters.</span
        >
      </label>

      <button
        type="submit"
        class="btn-primary mt-2 w-full"
        :disabled="submitting"
      >
        {{
          submitting ? 'Please wait…' : isRegister ? 'Create account' : 'Log in'
        }}
      </button>
    </form>

    <p class="mt-8 text-center text-sm text-muted">
      {{ isRegister ? 'Already have an account?' : 'New to VOLT?' }}
      <RouterLink
        :to="switchLink"
        class="font-medium text-accent hover:text-accent-hover"
      >
        {{ isRegister ? 'Log in' : 'Create an account' }}
      </RouterLink>
    </p>
  </section>
</template>
