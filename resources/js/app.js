import './bootstrap'
import '../css/app.css'
import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'

const appName =
  window.document.getElementsByTagName('title')[0]?.innerText || 'Laravel'

const getInitialPage = () => {
  const pageScript = document.querySelector(
    'script[data-page="app"][type="application/json"]'
  )

  if (!pageScript?.textContent) {
    throw new Error('Missing Inertia page data script.')
  }

  return JSON.parse(pageScript.textContent)
}

createInertiaApp({
  page: getInitialPage(),
  title: (title) => (title ? `${title} - ${appName}` : appName),
  resolve: async (name) => {
    const pages = import.meta.glob('./Pages/**/*.vue')
    const page = pages[`./Pages/${name}.vue`]

    if (!page) {
      throw new Error(`Unknown Inertia page: ${name}`)
    }

    const module = await page()
    return module.default
  },
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) }).use(plugin).mount(el)
  },
})
