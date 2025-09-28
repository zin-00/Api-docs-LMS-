<script setup>
import { ref, reactive } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const deleteResponse = ref(null);

const deleteConfig = reactive({
  id: 1, // Default borrow record ID to delete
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

// Delete borrow record API call
const deleteBorrow = async () => {
  try {
    const headers = parseJSON(deleteConfig.headers);

    const response = await axios.delete(
      `${API_BASE_URL}/borrow-records/${deleteConfig.id}`,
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
          <code class="text-lg font-mono text-gray-800 bg-gray-100 px-3 py-1 rounded">/api/borrow-records/{id}</code>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Delete Borrow Record</h1>
        <p class="text-sm text-gray-600 mb-4">
          Permanently delete a borrow record by its ID.
        </p>
      </div>

      <!-- Example Request -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Example Request</h3>
        <div class="bg-gray-900 text-red-400 p-3 rounded font-mono text-xs overflow-x-auto">
<pre>DELETE /api/borrow-records/1 HTTP/1.1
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
  "message": "Borrow record deleted successfully"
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
              <code class="text-xs font-mono text-gray-800">/api/borrow-records/{id}</code>
              <span class="text-xs text-gray-600">Delete borrow record</span>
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
                @click="deleteBorrow"
                class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Configuration Panel -->
          <div v-if="deleteConfig.showConfig" class="space-y-3">
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">Borrow Record ID</label>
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
          endpoint="/api/borrow-records/{id}"
          :status="deleteResponse.status?.toString() || '200'"
          :status-text="deleteResponse.statusText || 'OK'"
          :response="deleteResponse"
        />
      </div>

      <!-- Additional Info -->
      <div class="bg-blue-50 border border-blue-200 rounded p-4">
        <h3 class="text-sm font-medium text-blue-900 mb-2">Additional Info</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-blue-700">
          <div><strong>Rate Limit:</strong> 60 req/min</div>
          <div><strong>Validation:</strong> User and book must exist</div>
          <div><strong>Constraints:</strong> Book cannot be already borrowed</div>
          <div><strong>Date Validation:</strong> Return date must be after borrow date</div>
          <div><strong>Relationships:</strong> Includes user and book details in response</div>
          <div><strong>Response:</strong> Under 200ms</div>
        </div>
      </div>

           <!-- Backend Implementation Example -->
      <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Backend Implementation</h3>
        <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
          <pre>public function destroy(Request $request, $id){
        $record = BorrowRecord::findOrFail($id);
        $record->delete();
        return response()->json([
            'message' => 'Record deleted successfully',
            'record' => $record
        ]);
    }</pre>
        </div>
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
