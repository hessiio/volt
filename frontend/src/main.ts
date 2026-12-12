import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { onUnauthorized } from '@/lib/http'
import { router } from '@/router'
import { useAuthStore } from '@/stores/auth'
import { useUiStore } from '@/stores/ui'
import App from '@/App.vue'
import '@fontsource-variable/inter'
import '@fontsource-variable/syne'
import '@/style.css'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)

const auth = useAuthStore(pinia)
const ui = useUiStore(pinia)

onUnauthorized(() => {
  auth.reset()
  ui.toast('Your session has expired. Please log in again.', 'error')
})

// Restore the session before the first render so guards and the cart badge are correct.
await auth.init()

app.use(router)
app.mount('#app')
