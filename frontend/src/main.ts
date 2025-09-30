import { createApp, type App as VueApp } from 'vue'
import { createRouter, createWebHistory, type Router } from 'vue-router'
import App from './App.vue'
import './index.css'

// Import components
const FormBuilder = () => import('./views/FormBuilder.vue')
const FormsList = () => import('./views/FormsList.vue')
const FormPreview = () => import('./views/FormPreview.vue')
const FormSubmissions = () => import('./views/FormSubmissions.vue')

// Configure router
const router: Router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      redirect: '/forms'
    },
    {
      path: '/forms',
      name: 'forms',
      component: FormsList
    },
    {
      path: '/forms/new',
      name: 'form-builder-new',
      component: FormBuilder
    },
    {
      path: '/forms/:id/edit',
      name: 'form-builder-edit',
      component: FormBuilder
    },
    {
      path: '/forms/:id/preview',
      name: 'form-preview',
      component: FormPreview
    },
    {
      path: '/forms/:id/submissions',
      name: 'form-submissions',
      component: FormSubmissions
    }
  ]
})

// Create Vue application instance
const app: VueApp = createApp(App)

// Use plugins
app.use(router)

// Mount app
app.mount('#app')
