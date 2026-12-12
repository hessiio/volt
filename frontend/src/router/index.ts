import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

declare module 'vue-router' {
  interface RouteMeta {
    title?: string
    guest?: boolean
  }
}

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('@/views/HomeView.vue'),
      meta: { title: 'Premium Audio' },
    },
    {
      path: '/products',
      name: 'shop',
      component: () => import('@/views/ShopView.vue'),
      meta: { title: 'Shop' },
    },
    {
      path: '/products/:slug',
      name: 'product',
      component: () => import('@/views/ProductView.vue'),
      props: true,
      meta: { title: 'Product' },
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('@/views/AuthView.vue'),
      props: { mode: 'login' },
      meta: { title: 'Log in', guest: true },
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('@/views/AuthView.vue'),
      props: { mode: 'register' },
      meta: { title: 'Create account', guest: true },
    },
    {
      path: '/our-story',
      name: 'story',
      component: () => import('@/views/StoryView.vue'),
      meta: { title: 'Our story' },
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'not-found',
      component: () => import('@/views/NotFoundView.vue'),
      meta: { title: 'Page not found' },
    },
  ],
  scrollBehavior: (_to, _from, saved) => saved ?? { top: 0 },
})

router.beforeEach((to) => {
  if (to.meta.guest && useAuthStore().isAuthenticated) {
    const target = to.query.redirect
    return typeof target === 'string' &&
      target.startsWith('/') &&
      !target.startsWith('//')
      ? target
      : { name: 'home' }
  }
})

router.afterEach((to) => {
  // The product page sets its own title once the product has loaded.
  if (to.name !== 'product')
    document.title = `${to.meta.title ?? 'VOLT'} · VOLT`
})
