<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center space-x-4">
        <button @click="$router.back()" class="text-gray-600 hover:text-gray-800">
          ← Back
        </button>
        <h1 class="text-2xl font-semibold">Form Submissions</h1>
        <span class="text-gray-500">{{ form.title }} • {{ submissions.length }} submissions</span>
      </div>
      <button
        @click="exportToCSV"
        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center space-x-2"
      >
        <span>Export CSV</span>
      </button>
    </div>

    <!-- Search and Filter -->
    <div class="mb-6 flex space-x-4">
      <div class="flex-1">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search submissions..."
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
      </div>
      <div class="w-48">
        <select
          v-model="timeFilter"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >
          <option value="all">All Time</option>
          <option value="today">Today</option>
          <option value="week">This Week</option>
          <option value="month">This Month</option>
        </select>
      </div>
    </div>

    <!-- Submissions List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <!-- List View -->
      <div v-if="!selectedSubmission" class="divide-y divide-gray-200">
        <div
          v-for="submission in filteredSubmissions"
          :key="submission.id"
          class="p-4 hover:bg-gray-50 cursor-pointer"
          @click="selectSubmission(submission)"
        >
          <div class="flex justify-between items-start">
            <div>
              <div class="text-sm text-gray-500">
                {{ formatDate(submission.createdAt) }}
              </div>
              <div class="mt-1">
                <span class="font-medium">{{ form.fields.length ? submission.data[form.fields[0].id] : '' }}</span>
              </div>
              <div class="mt-1 text-sm text-gray-500">
                +{{ Object.keys(submission.data).length - 1 }} more fields
              </div>
            </div>
            <div class="text-sm text-gray-500">
              {{ submission.ip }}
            </div>
          </div>
        </div>
      </div>

      <!-- Detail View -->
      <div v-else class="p-6">
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-lg font-medium">Submission Details</h2>
          <button
            @click="selectedSubmission = null"
            class="text-gray-600 hover:text-gray-800"
          >
            Close
          </button>
        </div>

        <div class="space-y-6">
          <div
            v-for="field in form.fields"
            :key="field.id"
            class="border-b border-gray-200 pb-4 last:border-0"
          >
            <div class="text-sm text-gray-500 mb-1">{{ field.label }}</div>
            <div>
              <template v-if="Array.isArray(selectedSubmission.data[field.id])">
                {{ selectedSubmission.data[field.id].join(', ') }}
              </template>
              <template v-else>
                {{ selectedSubmission.data[field.id] }}
              </template>
            </div>
          </div>

          <div class="pt-4 text-sm text-gray-500">
            <div>Submitted: {{ formatDate(selectedSubmission.createdAt) }}</div>
            <div>IP Address: {{ selectedSubmission.ip }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const form = ref({
  title: '',
  fields: []
})

const submissions = ref([])
const selectedSubmission = ref(null)
const searchQuery = ref('')
const timeFilter = ref('all')
const errorMessage = ref('')

onMounted(async () => {
  try {
    const formId = route.params.id
    await Promise.all([loadForm(formId), loadSubmissions(formId)])
    errorMessage.value = ''
  } catch (error) {
    console.error('Error fetching data:', error)
    errorMessage.value = 'Failed to load submissions. Please try again.'
  }
})

const filteredSubmissions = computed(() => {
  let filtered = [...submissions.value]

  // Apply search filter
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(submission => 
      Object.values(submission.data).some(value => 
        String(value).toLowerCase().includes(query)
      )
    )
  }

  // Apply time filter
  const now = new Date()
  switch (timeFilter.value) {
    case 'today':
      filtered = filtered.filter(s => 
        new Date(s.createdAt).toDateString() === now.toDateString()
      )
      break
    case 'week':
      const weekAgo = new Date(now.setDate(now.getDate() - 7))
      filtered = filtered.filter(s => new Date(s.createdAt) >= weekAgo)
      break
    case 'month':
      const monthAgo = new Date(now.setMonth(now.getMonth() - 1))
      filtered = filtered.filter(s => new Date(s.createdAt) >= monthAgo)
      break
  }

  return filtered
})

const formatDate = (date) => {
  return new Date(date).toLocaleString()
}

const selectSubmission = (submission) => {
  selectedSubmission.value = submission
}

const exportToCSV = () => {
  // Convert submissions to CSV format
  const fields = form.value.fields
  const headers = fields.map(f => f.label).join(',')
  
  const rows = submissions.value.map(submission => {
    return fields.map(field => {
      const value = submission.data[field.id]
      return Array.isArray(value) ? `"${value.join(', ')}"` : `"${value}"`
    }).join(',')
  })

  const csv = [headers, ...rows].join('\n')
  
  // Create and download CSV file
  const blob = new Blob([csv], { type: 'text/csv' })
  const url = window.URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.setAttribute('hidden', '')
  a.setAttribute('href', url)
  a.setAttribute('download', `${form.value.title}-submissions.csv`)
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
}

const API_BASE = 'http://127.0.0.1:8000/api'

const loadForm = async (formId) => {
  const res = await fetch(`${API_BASE}/forms/${formId}`)
  if (!res.ok) throw new Error('Failed to load form')
  const data = await res.json()
  form.value = {
    title: data.title || '',
    fields: Array.isArray(data.fields) ? data.fields : []
  }
}

const normalizeSubmission = (s) => {
  const created = s.createdAt || s.created_at || ''
  return {
    id: s.id || s._id || '',
    data: s.data || {},
    ip: s.ip || s.ip_address || '',
    createdAt: created
  }
}

const loadSubmissions = async (formId) => {
  const res = await fetch(`${API_BASE}/forms/${formId}/submissions`)
  if (!res.ok) throw new Error('Failed to load submissions')
  const data = await res.json()
  submissions.value = Array.isArray(data) ? data.map(normalizeSubmission) : []
}
</script>