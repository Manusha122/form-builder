<template>
  <div class="p-6 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-semibold">Create Form</h1>
      <div class="flex items-center space-x-4">
        <button @click="$router.back()" class="text-sm text-gray-600 hover:text-gray-800">
          Cancel
        </button>
        <button @click="saveForm" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm shadow">
          Save Form
        </button>
      </div>
    </div>

    <!-- Form Title -->
    <div class="mb-6">
      <label class="block text-sm font-medium text-gray-700 mb-1">Form Title *</label>
      <input
        v-model="formData.title"
        type="text"
        placeholder="Enter form title"
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
      />
    </div>

    <!-- Add Fields Section -->
    <div class="mb-6">
      <h2 class="text-lg font-medium mb-3">Add Fields</h2>
      <div class="grid grid-cols-2 gap-3">
        <button
          v-for="type in fieldTypes"
          :key="type.value"
          @click="addField(type.value)"
          class="w-full text-left px-3 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 flex items-center justify-between"
        >
          <span class="text-sm">+ {{ type.label }}</span>
          <span class="text-xs text-gray-400">{{ type.hint || '' }}</span>
        </button>
      </div>
    </div>

    <!-- Form Fields -->
    <div class="space-y-4">
      <div
        v-for="(field, index) in formData.fields"
        :key="index"
        class="bg-white p-4 border border-gray-200 rounded-lg shadow-sm"
      >
        <div class="flex justify-between items-start mb-4">
          <div class="flex-1">
            <div class="flex items-center justify-between mb-3">
              <div class="flex items-center space-x-3">
                <div class="text-sm font-medium">{{ readableType(field.type) }}</div>
                <div class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-md">{{ field.type }}</div>
              </div>
              <div class="flex items-center space-x-2 text-gray-500">
                <button @click="moveField(index, 'up')" :disabled="index === 0" class="p-1 disabled:opacity-50">▲</button>
                <button @click="moveField(index, 'down')" :disabled="index === formData.fields.length - 1" class="p-1 disabled:opacity-50">▼</button>
                <button @click="duplicateField(index)" class="p-1">⧉</button>
                <button @click="deleteField(index)" class="p-1 text-red-500">🗑</button>
              </div>
            </div>

            <input
              v-model="field.label"
              type="text"
              placeholder="Label"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg mb-2"
            />

            <div class="flex items-center">
              <input v-model="field.required" type="checkbox" id="req-{{ index }}" class="mr-2" />
              <label :for="'req-' + index" class="text-sm text-gray-600">Required field</label>
            </div>
          </div>
        </div>

        <!-- Options for Checkbox and Radio -->
        <div v-if="['checkbox', 'radio'].includes(field.type)" class="mt-2">
          <h4 class="text-sm font-medium mb-2">Options</h4>
          <div class="space-y-2">
            <div
              v-for="(option, optionIndex) in field.options"
              :key="optionIndex"
              class="flex items-center space-x-2"
            >
              <input
                v-model="field.options[optionIndex]"
                type="text"
                placeholder="Option text"
                class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg"
              />
              <button @click="deleteOption(field, optionIndex)" class="p-1 text-red-500">🗑</button>
            </div>
          </div>
          <button @click="addOption(field)" class="mt-2 text-sm text-blue-600 hover:text-blue-700">+ Add Option</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const fieldTypes = [
  { label: 'Text Input', value: 'text' },
  { label: 'Text Area', value: 'textarea' },
  { label: 'Checkbox', value: 'checkbox' },
  { label: 'Radio Button', value: 'radio' }
]

const formData = ref({
  title: '',
  fields: []
})

const addField = (type) => {
  formData.value.fields.push({
    type,
    label: '',
    required: false,
    options: ['checkbox', 'radio'].includes(type) ? ['Option 1', 'Option 2'] : []
  })
}

const duplicateField = (index) => {
  const f = JSON.parse(JSON.stringify(formData.value.fields[index]))
  formData.value.fields.splice(index + 1, 0, f)
}

const deleteField = (index) => {
  formData.value.fields.splice(index, 1)
}

const moveField = (index, direction) => {
  const fields = formData.value.fields
  if (direction === 'up' && index > 0) {
    [fields[index], fields[index - 1]] = [fields[index - 1], fields[index]]
  } else if (direction === 'down' && index < fields.length - 1) {
    [fields[index], fields[index + 1]] = [fields[index + 1], fields[index]]
  }
}

const addOption = (field) => {
  field.options.push(`Option ${field.options.length + 1}`)
}

const deleteOption = (field, optionIndex) => {
  field.options.splice(optionIndex, 1)
}

const saveForm = async () => {
  if (!formData.value.title) {
    alert('Please enter a form title')
    return
  }

  if (formData.value.fields.length === 0) {
    alert('Please add at least one field')
    return
  }

  try {
    const res = await fetch('http://127.0.0.1:8000/api/forms', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        title: formData.value.title,
        fields: formData.value.fields
      })
    })

    if (!res.ok) {
      const err = await res.text()
      throw new Error(err || `Request failed: ${res.status}`)
    }

    await res.json()
    router.push('/forms')
  } catch (error) {
    console.error('Error saving form:', error)
    alert('Error saving form. Please try again.')
  }
}

const readableType = (type) => {
  switch (type) {
    case 'text': return 'Text Input'
    case 'textarea': return 'Text Area'
    case 'checkbox': return 'Checkbox'
    case 'radio': return 'Radio Button'
    default: return type
  }
}
</script>

<style scoped>
/* Add any component-specific styles here */
</style>