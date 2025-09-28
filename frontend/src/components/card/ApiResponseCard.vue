<script setup>
import { ref, computed } from "vue";

const props = defineProps({
  method: { type: String, required: true }, // GET, POST, PUT, PATCH, DELETE
  endpoint: { type: String, required: true }, // API endpoint
  title: { type: String, default: "" }, // Optional title
  description: { type: String, default: "" }, // Optional description
  status: { type: String, default: "200" },
  statusText: { type: String, default: "OK" },
  response: { type: [Array, Object, String, Number], default: () => ({}) },
});

const isOpen = ref(false);

const toggleOpen = () => {
  isOpen.value = !isOpen.value;
};

const copyToClipboard = async () => {
  try {
    const text = typeof props.response === 'string' 
      ? props.response 
      : JSON.stringify(props.response, null, 2);
    await navigator.clipboard.writeText(text);
    // You could add a toast notification here
  } catch (err) {
    console.error('Failed to copy to clipboard:', err);
  }
};

const methodConfig = computed(() => {
  const configs = {
    'GET': { bg: 'bg-blue-500', border: 'border-blue-500', text: 'text-blue-600' },
    'POST': { bg: 'bg-green-500', border: 'border-green-500', text: 'text-green-600' },
    'PUT': { bg: 'bg-orange-500', border: 'border-orange-500', text: 'text-orange-600' },
    'PATCH': { bg: 'bg-purple-500', border: 'border-purple-500', text: 'text-purple-600' },
    'DELETE': { bg: 'bg-red-500', border: 'border-red-500', text: 'text-red-600' }
  };
  return configs[props.method] || configs['GET'];
});

const statusConfig = computed(() => {
  const statusCode = parseInt(props.status);
  if (statusCode >= 200 && statusCode < 300) {
    return { bg: 'bg-green-50', text: 'text-green-700', border: 'border-green-200' };
  } else if (statusCode >= 400 && statusCode < 500) {
    return { bg: 'bg-red-50', text: 'text-red-700', border: 'border-red-200' };
  } else if (statusCode >= 500) {
    return { bg: 'bg-red-50', text: 'text-red-700', border: 'border-red-200' };
  }
  return { bg: 'bg-gray-50', text: 'text-gray-700', border: 'border-gray-200' };
});

const formattedResponse = computed(() => {
  if (typeof props.response === 'string') {
    try {
      return JSON.stringify(JSON.parse(props.response), null, 2);
    } catch {
      return props.response;
    }
  }
  return JSON.stringify(props.response, null, 2);
});
</script>

<template>
  <div class="mb-4 border border-gray-200 rounded-lg bg-white shadow-sm hover:shadow-md transition-shadow duration-200">
    <!-- Header -->
    <div
      class="flex items-center justify-between px-5 py-4 cursor-pointer hover:bg-gray-50 transition-colors duration-150"
      :class="[methodConfig.border, 'border-l-4']"
      @click="toggleOpen"
    >
      <div class="flex items-center space-x-4 flex-1">
        <!-- Method Badge -->
        <span
          class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase text-white"
          :class="methodConfig.bg"
        >
          {{ method }}
        </span>
        
        <!-- Endpoint -->
        <div class="flex-1">
          <div class="flex items-center space-x-2">
            <code class="text-sm font-mono text-gray-800 bg-gray-100 px-2 py-1 rounded">
              {{ endpoint }}
            </code>
          </div>
          
          <!-- Title and Description -->
          <div v-if="title || description" class="mt-1">
            <h3 v-if="title" class="text-sm font-semibold text-gray-900">{{ title }}</h3>
            <p v-if="description" class="text-xs text-gray-600 mt-0.5">{{ description }}</p>
          </div>
        </div>
      </div>

      <div class="flex items-center space-x-3">
        <!-- Status Badge -->
        <span
          class="inline-flex items-center px-2 py-1 rounded text-xs font-mono border"
          :class="[statusConfig.bg, statusConfig.text, statusConfig.border]"
        >
          {{ status }} {{ statusText }}
        </span>

        <!-- Chevron -->
        <svg
          class="h-5 w-5 text-gray-400 transition-transform duration-200"
          :class="{ 'rotate-180': isOpen }"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M19 9l-7 7-7-7"
          />
        </svg>
      </div>
    </div>

    <!-- Response Body -->
    <transition
      enter-active-class="transition-all duration-300 ease-out"
      enter-from-class="opacity-0 max-h-0"
      enter-to-class="opacity-100 max-h-96"
      leave-active-class="transition-all duration-200 ease-in"
      leave-from-class="opacity-100 max-h-96"
      leave-to-class="opacity-0 max-h-0"
    >
      <div v-if="isOpen" class="overflow-hidden">
        <div class="border-t border-gray-200 bg-gray-50">
          <!-- Response Header -->
          <div class="flex items-center justify-between px-5 py-3 bg-gray-100 border-b border-gray-200">
            <div class="flex items-center space-x-2">
              <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span class="text-sm font-medium text-gray-700">Response</span>
              <span class="text-xs text-gray-500">application/json</span>
            </div>
            
            <button
              @click.stop="copyToClipboard"
              class="inline-flex items-center space-x-1 px-3 py-1 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:border-gray-400 transition-colors duration-150"
            >
              <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
              <span>Copy</span>
            </button>
          </div>
          
          <!-- Response Content -->
          <div class="max-h-80 overflow-auto">
            <pre class="p-5 text-xs font-mono text-gray-800 leading-relaxed whitespace-pre-wrap bg-gray-50">{{ formattedResponse }}</pre>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<style scoped>
/* Custom scrollbar for response content */
.overflow-auto::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}

.overflow-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
}

.overflow-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.overflow-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Ensure proper max-height transitions */
.max-h-0 {
  max-height: 0;
}

.max-h-96 {
  max-height: 24rem;
}
</style>