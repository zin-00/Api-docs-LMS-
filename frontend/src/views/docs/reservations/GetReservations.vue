<script setup>
import { ref } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const getResponse = ref(null);

const fetchReservations = async () => {
  try {
    const response = await axios.get(`${API_BASE_URL}/reservations`, {
      headers: { Accept: "application/json" },
    });
    getResponse.value = {
      status: response.status,
      statusText: response.statusText,
      headers: response.headers,
      data: response.data,
    };
  } catch (error) {
    getResponse.value = {
      status: error.response?.status || 500,
      statusText: error.response?.statusText || "Error",
      data: error.response?.data || { message: error.message },
      error: true,
    };
  }
};
</script>

<template>
  <UserLayout>
    <div class="max-w-4xl mx-auto space-y-6 p-6">
      <!-- Header -->
      <div class="flex items-center space-x-3">
        <span class="px-3 py-1 rounded-md text-xs font-semibold text-white bg-blue-500">GET</span>
        <code class="px-2 py-1 rounded bg-gray-100 text-sm">/api/reservations</code>
      </div>
      <h1 class="text-2xl font-bold">Get All Reservations</h1>
      <p class="text-gray-600 text-sm">Retrieve a list of all reservations in the system.</p>

      <!-- Info Cards -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div class="p-3 rounded-md bg-green-50 text-center">
          <div class="text-green-600 font-bold">200</div>
          <div class="text-xs text-gray-600">Success</div>
        </div>
        <div class="p-3 rounded-md bg-blue-50 text-center">
          <div class="text-blue-600 font-bold">JSON</div>
          <div class="text-xs text-gray-600">Content Type</div>
        </div>
        <div class="p-3 rounded-md bg-purple-50 text-center">
          <div class="text-purple-600 font-bold">Public</div>
          <div class="text-xs text-gray-600">Auth</div>
        </div>
        <div class="p-3 rounded-md bg-orange-50 text-center">
          <div class="text-orange-600 font-bold">GET</div>
          <div class="text-xs text-gray-600">Method</div>
        </div>
      </div>

      <!-- Example Request -->
      <div>
        <h2 class="text-lg font-semibold mb-2">Request</h2>
        <pre class="bg-gray-900 text-green-400 p-4 rounded text-sm overflow-x-auto">
GET /api/reservations
Accept: application/json
        </pre>
      </div>

      <!-- Example Response -->
      <div>
        <h2 class="text-lg font-semibold mb-2">Response</h2>
        <pre class="bg-gray-900 text-green-400 p-4 rounded text-sm overflow-x-auto">
HTTP/1.1 200 OK
[
  {
    "id": 1,
    "user_id": 1,
    "book_id": 2,
    "reservation_date": "2025-09-27",
    "created_at": "...",
    "updated_at": "..."
  }
]
        </pre>
      </div>

      <!-- Interactive Test -->
      <div class="space-y-3">
        <h2 class="text-lg font-semibold">Interactive Test</h2>
        <button 
          @click="fetchReservations" 
          class="px-4 py-1 bg-blue-600 text-white rounded text-sm"
        >
          Send
        </button>
      </div>

      <!-- Live Response -->
      <ApiResponseCard
        v-if="getResponse"
        method="GET"
        endpoint="/api/reservations"
        :status="getResponse.status?.toString() || '200'"
        :status-text="getResponse.statusText || 'OK'"
        :response="getResponse"
      />
    </div>
  </UserLayout>
</template>
