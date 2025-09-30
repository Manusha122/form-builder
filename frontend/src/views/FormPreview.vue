<template>
  <div class="max-w-3xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
      <div class="flex items-center space-x-4">
        <button @click="$router.back()" class="text-gray-600 hover:text-gray-800">
          ← Back
        </button>
        <h1 class="text-2xl font-semibold">{{ form.title }}</h1>
      </div>

      <div class="flex items-center space-x-3">
        <button @click="copyUrl" class="inline-flex items-center px-3 py-2 border rounded bg-white hover:bg-gray-50">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l4-4-4-4m6 8l-4-4 4-4" />
          </svg>
          Copy URL
        </button>

        <button @click="exportForm" class="inline-flex items-center px-3 py-2 border rounded bg-white hover:bg-gray-50">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7H5" />
          </svg>
          Export
        </button>

        <button @click="shareForm" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12v.01M12 12v.01M20 12v.01M4 12a8 8 0 0116 0" />
          </svg>
          Share
        </button>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
      <form @submit.prevent="submitForm" class="space-y-6">
        <div
          v-for="(field, index) in form.fields"
          :key="index"
          class="space-y-2"
        >
          <label :for="'field-' + index" class="block font-medium text-gray-700">
            {{ field.label }}
            <span v-if="field.required" class="text-red-500">*</span>
          </label>

          <!-- Text Input -->
          <input
            v-if="field.type === 'text'"
            :id="'field-' + index"
            v-model="formData[field.id]"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            :required="field.required"
          />

          <!-- Text Area -->
          <textarea
            v-if="field.type === 'textarea'"
            :id="'field-' + index"
            v-model="formData[field.id]"
            rows="4"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            :required="field.required"
          ></textarea>

          <!-- Checkbox Group -->
          <div v-if="field.type === 'checkbox'" class="space-y-2">
            <div
              v-for="(option, optIndex) in field.options"
              :key="optIndex"
              class="flex items-center"
            >
              <input
                :id="'field-' + index + '-' + optIndex"
                v-model="formData[field.id]"
                type="checkbox"
                :value="option"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label
                :for="'field-' + index + '-' + optIndex"
                class="ml-2 text-gray-700"
              >
                {{ option }}
              </label>
            </div>
          </div>

          <!-- Radio Group -->
          <div v-if="field.type === 'radio'" class="space-y-2">
            <div
              v-for="(option, optIndex) in field.options"
              :key="optIndex"
              class="flex items-center"
            >
              <input
                :id="'field-' + index + '-' + optIndex"
                v-model="formData[field.id]"
                type="radio"
                :value="option"
                :name="'field-' + index"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                :required="field.required"
              />
              <label
                :for="'field-' + index + '-' + optIndex"
                class="ml-2 text-gray-700"
              >
                {{ option }}
              </label>
            </div>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4">
          <button
            type="submit"
            class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
          >
            Submit Form
          </button>
        </div>
      </form>
    </div>

    <!-- Success Modal -->
    <div
      v-if="showSuccessMessage"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center"
    >
      <div class="bg-white p-6 rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="text-center">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Form Submitted Successfully!</h3>
          <p class="text-gray-600 mb-6">Thank you for your submission.</p>
          <button
            @click="closeSuccessMessage"
            class="bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700"
          >
            Close
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const form = ref({
  title: '',
  fields: []
})

const formData = ref({})
const showSuccessMessage = ref(false)

onMounted(async () => {
  // TODO: Fetch form data from API using route.params.id
  try {
    // const response = await api.getForm(route.params.id)
    // form.value = response.data
    
    // Initialize formData with empty values
    form.value.fields.forEach(field => {
      formData.value[field.id] = field.type === 'checkbox' ? [] : ''
    })
  } catch (error) {
    console.error('Error fetching form:', error)
    router.push('/forms')
  }
})

const submitForm = async () => {
  try {
    // TODO: Submit form data to API
    // await api.submitForm(route.params.id, formData.value)
    showSuccessMessage.value = true
  } catch (error) {
    console.error('Error submitting form:', error)
    alert('Error submitting form. Please try again.')
  }
}

const closeSuccessMessage = () => {
  showSuccessMessage.value = false
  // Reset form data
  form.value.fields.forEach(field => {
    formData.value[field.id] = field.type === 'checkbox' ? [] : ''
  })
}

// --- Header button handlers ---
const copyUrl = async () => {
  try {
    await navigator.clipboard.writeText(window.location.href)
    alert('URL copied to clipboard')
  } catch (err) {
    console.error('Copy failed', err)
    alert('Unable to copy URL')
  }
}

const exportForm = () => {
  try {
    const blob = new Blob([JSON.stringify(form.value, null, 2)], { type: 'application/json' })
    const url = URL.createObjectURL(blob)
    const a = document.createElement('a')
    a.href = url
    a.download = `${(form.value.title || 'form').replace(/\s+/g, '-')}.json`
    document.body.appendChild(a)
    a.click()
    a.remove()
    URL.revokeObjectURL(url)
  } catch (err) {
    console.error('Export failed', err)
    alert('Unable to export form')
  }
}

const shareForm = async () => {
  const shareData = {
    title: form.value.title || 'Form',
    text: `Check out this form: ${form.value.title || ''}`,
    url: window.location.href
  }

  if (navigator.share) {
    try {
      await navigator.share(shareData)
    } catch (err) {
      console.error('Share failed', err)
      alert('Unable to share')
    }
    return
  }

  // Fallback -> copy URL
  try {
    await navigator.clipboard.writeText(window.location.href)
    alert('URL copied to clipboard (share not available)')
  } catch (err) {
    console.error('Share fallback failed', err)
    alert('Share is not supported in this browser')
  }
}
</script>