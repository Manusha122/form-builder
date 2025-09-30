<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Sidebar Navigation -->
    <nav class="fixed top-0 left-0 h-screen w-64 bg-white border-r border-gray-200">
      <div class="flex flex-col h-full">
        <div class="p-6">
          <h1 class="text-xl font-semibold">Form Builder</h1>
          <p class="text-sm text-gray-500">Manage your forms</p>
        </div>
        
        <div class="flex-1 px-3 space-y-1">
          <router-link
            to="/"
            class="flex items-center px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50"
            :class="{ 'bg-blue-50 text-blue-600': $route.path === '/' }"
          >
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Dashboard
          </router-link>
          
          <router-link
            to="/forms"
            class="flex items-center px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50"
            :class="{ 'bg-blue-50 text-blue-600': $route.path.includes('/forms') }"
          >
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Forms
          </router-link>

          <router-link
            to="/forms/new"
            class="flex items-center px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50"
            :class="{ 'bg-blue-50 text-blue-600': $route.path === '/forms/new' }">
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Form Builder
          </router-link>

          <router-link
            to="/submissions"
            class="flex items-center px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50"
            :class="{ 'bg-blue-50 text-blue-600': $route.path.includes('/submissions') }"
          >
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Submissions
          </router-link>

          <router-link
            to="/preview"
            class="flex items-center px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50"
            :class="{ 'bg-blue-50 text-blue-600': $route.path === '/preview' }"
          >
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            Form Preview
          </router-link>

          <router-link
            to="/settings"
            class="flex items-center px-3 py-2 text-gray-600 rounded-lg hover:bg-gray-50"
            :class="{ 'bg-blue-50 text-blue-600': $route.path === '/settings' }"
          >
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Settings
          </router-link>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="pl-64">
      <router-view></router-view>
    </div>
  </div>
</template>
