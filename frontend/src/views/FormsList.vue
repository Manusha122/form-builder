<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-8">
      <div>
        <h1 class="text-3xl font-semibold text-gray-900">Forms</h1>
        <p class="text-gray-500 mt-1">Manage your forms and view submissions</p>
      </div>
      <router-link
        to="/forms/new"
        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
      >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Create Form
      </router-link>
    </div>

    <!-- Forms Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="form in forms"
        :key="form.id"
        class="bg-white rounded-lg border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-200 relative"
      >
        <div class="p-6">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-xl font-semibold text-gray-900">{{ form.title }}</h3>
            </div>
            <div class="flex items-center space-x-2">
              <!-- small delete button on the card -->
              <button @click="deleteForm(form.id)" class="p-2 rounded-md bg-red-50 hover:bg-red-100 text-red-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
            </div>
          </div>

          <div class="mb-4 text-sm text-gray-500">Manage and preview this form</div>

          <div class="flex items-center space-x-3">
            <router-link
              :to="'/forms/' + form.id + '/edit'"
              class="inline-flex items-center px-5 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
              </svg>
              Edit
            </router-link>

            <router-link
              :to="'/forms/' + form.id + '/preview'"
              class="inline-flex items-center px-4 py-3 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 focus:outline-none"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              Preview
            </router-link>

            <router-link
              :to="'/forms/' + form.id + '/submissions'"
              class="ml-auto inline-flex items-center px-3 py-2 bg-blue-50 border border-blue-100 rounded text-sm font-medium text-blue-700"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
              <span class="bg-white px-3 py-1 rounded text-sm text-blue-700">{{ form.submissions_count || 0 }}</span>
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'

interface Form {
  id: string
  title: string
  submissions_count?: number
}

const forms = ref<Form[]>([])
const showMenu = ref<string | null>(null)

const API_BASE = (import.meta.env.VITE_API_BASE_URL as string) || ''
const apiUrl = (path: string) => {
  // If an explicit base is provided use it, otherwise use relative path so dev server proxy or same-origin works
  return API_BASE ? `${API_BASE.replace(/\/$/, '')}${path}` : path
}

// Close menu when clicking outside
const handleClickOutside = (e: MouseEvent) => {
  const target = e.target as HTMLElement
  if (!target.closest('.relative')) {
    showMenu.value = null
  }
}

document.addEventListener('click', handleClickOutside)
onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})

onMounted(() => {
  loadForms()
})

const loadForms = async () => {
  try {
    const res = await fetch(apiUrl('/api/forms'))
    if (!res.ok) throw new Error(`Failed to load forms: ${res.status}`)

    // Check Content-Type to avoid trying to parse HTML (index page) as JSON
    const contentType = res.headers.get('content-type') || ''
    if (!contentType.includes('application/json')) {
      const text = await res.text()
      // If an HTML page was returned, provide a helpful error instead of a raw SyntaxError
      if (text.trim().startsWith('<')) {
        throw new Error('Expected JSON response but received HTML. This usually means the backend is not reachable or the API base URL is incorrect.')
      }
      throw new Error('Expected JSON response but received: ' + contentType)
    }

    forms.value = await res.json()
  } catch (error) {
    console.error('Error loading forms:', error)
    // helpful console message for connection issues
    const msg = (error as any).message || ''
    if (msg.includes('Failed to fetch') || msg.includes('Expected JSON response')) {
      console.error(`Network/URL error: is the backend running? • Start PHP server at http://127.0.0.1:8000 OR set VITE_API_BASE_URL in frontend .env to your backend base URL (e.g. http://127.0.0.1:8000) and restart Vite`)
    }
    forms.value = []
  }
}

const deleteForm = async (formId: string) => {
  if (!confirm('Are you sure you want to delete this form?')) {
    return
  }

  try {
  await fetch(apiUrl(`/api/forms/${formId}`), { method: 'DELETE' })
    forms.value = forms.value.filter(form => form.id !== formId)
    showMenu.value = null
  } catch (error) {
    console.error('Error deleting form:', error)
  }
}
</script>
