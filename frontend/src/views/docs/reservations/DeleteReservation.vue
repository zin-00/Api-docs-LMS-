<script setup>
import { ref, reactive } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const deleteResponse = ref(null);

const deleteConfig = reactive({
  id: 1, // Default reservation ID to delete
  headers: JSON.stringify({
    "Accept": "application/json",
    "Authorization": "Bearer token"
  }, null, 2),
  showConfig: false
});

// Helper function to parse JSON safely
const parseJSON = (json) => {
  try {
    return JSON.parse(json);
  } catch {
    return {};
  }
};

// Format successful response
const formatResponse = (response) => ({
  status: response.status,
  statusText: response.statusText,
  headers: response.headers,
  data: response.data
});

// Format error response
const formatError = (error) => ({
  status: error.response?.status || 500,
  statusText: error.response?.statusText || "Error",
  headers: error.response?.headers || {},
  data: error.response?.data || { message: error.message },
  error: true
});

// Delete reservation API call
const deleteReservation = async () => {
  try {
    const headers = parseJSON(deleteConfig.headers);

    const response = await axios.delete(
      `${API_BASE_URL}/reservations/${deleteConfig.id}`,
      { headers }
    );
    deleteResponse.value = formatResponse(response);
  } catch (error) {
    deleteResponse.value = formatError(error);
  }
};

// Format JSON in textareas
const formatJSON = () => {
  try {
    deleteConfig.headers = JSON.stringify(JSON.parse(deleteConfig.headers), null, 2);
  } catch (error) {
    console.error('Invalid JSON format');
  }
};

// Reset to default values
const resetToDefault = () => {
  deleteConfig.id = 1;
  deleteConfig.headers = JSON.stringify({
    "Accept": "application/json",
    "Authorization": "Bearer token"
  }, null, 2);
};
</script>

<template>
  <UserLayout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">

      <!-- Header -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <div class="flex items-center space-x-3 mb-3">
          <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold uppercase text-white bg-red-500">
            DELETE
          </span>
          <code class="text-lg font-mono text-gray-800 bg-gray-100 px-3 py-1 rounded">/api/reservations/{id}</code>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Delete Reservation</h1>
        <p class="text-sm text-gray-600 mb-4">
          Permanently delete a reservation by its ID.
        </p>

        <!-- Quick Info -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <div class="bg-green-50 p-3 rounded border border-green-200">
            <div class="text-lg font-bold text-green-600">200</div>
            <div class="text-xs text-green-700">Success</div>
          </div>
          <div class="bg-blue-50 p-3 rounded border border-blue-200">
            <div class="text-lg font-bold text-blue-600">JSON</div>
            <div class="text-xs text-blue-700">Format</div>
          </div>
          <div class="bg-purple-50 p-3 rounded border border-purple-200">
            <div class="text-lg font-bold text-purple-600">Auth</div>
            <div class="text-xs text-purple-700">Optional</div>
          </div>
          <div class="bg-red-50 p-3 rounded border border-red-200">
            <div class="text-lg font-bold text-red-600">DELETE</div>
            <div class="text-xs text-red-700">Method</div>
          </div>
        </div>
      </div>

      <!-- Example Request -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Example Request</h3>
        <div class="bg-gray-900 text-red-400 p-3 rounded font-mono text-xs overflow-x-auto">
<pre>DELETE /api/reservations/1 HTTP/1.1
Accept: application/json
Authorization: Bearer token</pre>
        </div>
      </div>

      <!-- Example Response -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Example Response</h3>
        <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
<pre>HTTP/1.1 200 OK
Content-Type: application/json

{
  "message": "Reservation deleted successfully"
}</pre>
        </div>
      </div>

      <!-- Interactive Testing -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Interactive Testing</h2>

        <div class="bg-gray-50 rounded p-4 mb-4">
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center space-x-2">
              <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-red-500">
                DELETE
              </span>
              <code class="text-xs font-mono text-gray-800">/api/reservations/{id}</code>
              <span class="text-xs text-gray-600">Delete reservation</span>
            </div>
            <div class="flex space-x-2">
              <button
                @click="formatJSON"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                Format
              </button>
              <button
                @click="resetToDefault"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                Reset
              </button>
              <button
                @click="deleteConfig.showConfig = !deleteConfig.showConfig"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                {{ deleteConfig.showConfig ? 'Hide' : 'Show' }} Config
              </button>
              <button
                @click="deleteReservation"
                class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Configuration Panel -->
          <div v-if="deleteConfig.showConfig" class="space-y-3">
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">Reservation ID</label>
              <input
                v-model="deleteConfig.id"
                type="number"
                class="w-full px-2 py-1 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-red-500 focus:border-red-500"
              />
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">Headers <span class="text-gray-500">(JSON)</span></label>
              <textarea
                v-model="deleteConfig.headers"
                rows="3"
                class="w-full px-2 py-1 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-red-500 focus:border-red-500"
              ></textarea>
            </div>
          </div>
        </div>

        <!-- Response Display -->
        <ApiResponseCard
          v-if="deleteResponse"
          method="DELETE"
          endpoint="/api/reservations/{id}"
          :status="deleteResponse.status?.toString() || '200'"
          :status-text="deleteResponse.statusText || 'OK'"
          :response="deleteResponse"
        />
      </div>

    </div>
  </UserLayout>
</template>

<style scoped>
pre {
  white-space: pre-wrap;
  word-wrap: break-word;
}
</style>
