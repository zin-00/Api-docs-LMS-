<script setup>
import { ref, reactive } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const postResponse = ref(null);

const postConfig = reactive({
  body: JSON.stringify({
    user_id: 1,
    book_id: 5,
    borrow_date: "2025-09-27",
    return_date: "2025-10-11"
  }, null, 2),
  headers: JSON.stringify({
    "Content-Type": "application/json",
    "Accept": "application/json"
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

// Create borrow record API call
const createBorrowRecord = async () => {
  try {
    const body = parseJSON(postConfig.body);
    const headers = parseJSON(postConfig.headers);

    const response = await axios.post(`${API_BASE_URL}/borrow-records`, body, { headers });
    postResponse.value = formatResponse(response);
  } catch (error) {
    postResponse.value = formatError(error);
  }
};

// Format JSON in textareas
const formatJSON = () => {
  try {
    postConfig.body = JSON.stringify(JSON.parse(postConfig.body), null, 2);
    postConfig.headers = JSON.stringify(JSON.parse(postConfig.headers), null, 2);
  } catch (error) {
    console.error("Invalid JSON format");
  }
};

// Reset to default values
const resetToDefault = () => {
  postConfig.body = JSON.stringify({
    user_id: 1,
    book_id: 5,
    borrow_date: "2025-09-27",
    return_date: "2025-10-11"
  }, null, 2);

  postConfig.headers = JSON.stringify({
    "Content-Type": "application/json",
    "Accept": "application/json"
  }, null, 2);
};
</script>

<template>
  <UserLayout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
      
      <!-- Header -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <div class="flex items-center space-x-3 mb-3">
          <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold uppercase text-white bg-green-500">
            POST
          </span>
          <code class="text-lg font-mono text-gray-800 bg-gray-100 px-3 py-1 rounded">/api/borrow-records</code>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Create Borrow Record</h1>
        <p class="text-sm text-gray-600 mb-4">
          Create a new borrow record to track book lending between users and books.
        </p>
        
        <!-- Quick Info -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <div class="bg-green-50 p-3 rounded border border-green-200">
            <div class="text-lg font-bold text-green-600">201</div>
            <div class="text-xs text-green-700">Success</div>
          </div>
          <div class="bg-blue-50 p-3 rounded border border-blue-200">
            <div class="text-lg font-bold text-blue-600">JSON</div>
            <div class="text-xs text-blue-700">Format</div>
          </div>
          <div class="bg-purple-50 p-3 rounded border border-purple-200">
            <div class="text-lg font-bold text-purple-600">Public</div>
            <div class="text-xs text-purple-700">Access</div>
          </div>
          <div class="bg-orange-50 p-3 rounded border border-orange-200">
            <div class="text-lg font-bold text-orange-600">POST</div>
            <div class="text-xs text-orange-700">Method</div>
          </div>
        </div>
      </div>

      <!-- Request Structure -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Request Structure</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Headers -->
          <div>
            <h3 class="text-sm font-medium text-gray-900 mb-3 flex items-center">
              <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
              Headers
            </h3>
            <div class="bg-gray-50 rounded p-3">
              <table class="w-full text-xs">
                <thead>
                  <tr class="border-b border-gray-200">
                    <th class="text-left py-2 font-medium text-gray-700">Header</th>
                    <th class="text-left py-2 font-medium text-gray-700">Value</th>
                    <th class="text-left py-2 font-medium text-gray-700">Required</th>
                  </tr>
                </thead>
                <tbody class="text-gray-600">
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">Content-Type</td>
                    <td class="py-2">application/json</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-mono">Accept</td>
                    <td class="py-2">application/json</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Body Parameters -->
          <div>
            <h3 class="text-sm font-medium text-gray-900 mb-3 flex items-center">
              <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
              Body Parameters
            </h3>
            <div class="bg-gray-50 rounded p-3">
              <table class="w-full text-xs">
                <thead>
                  <tr class="border-b border-gray-200">
                    <th class="text-left py-2 font-medium text-gray-700">Field</th>
                    <th class="text-left py-2 font-medium text-gray-700">Type</th>
                    <th class="text-left py-2 font-medium text-gray-700">Required</th>
                  </tr>
                </thead>
                <tbody class="text-gray-600">
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">user_id</td>
                    <td class="py-2">integer</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">book_id</td>
                    <td class="py-2">integer</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">borrow_date</td>
                    <td class="py-2">date (YYYY-MM-DD)</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-mono">return_date</td>
                    <td class="py-2">date (YYYY-MM-DD)</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Example Request -->
        <div class="mt-5">
          <h3 class="text-sm font-medium text-gray-900 mb-2">Example Request</h3>
          <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
            <pre>POST /api/borrow-records HTTP/1.1
Content-Type: application/json

{
  "user_id": 1,
  "book_id": 5,
  "borrow_date": "2025-09-27",
  "return_date": "2025-10-11"
}</pre>
          </div>
        </div>
      </div>

      <!-- Response Documentation -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Response Details</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-4">
          <!-- Success Response -->
          <div>
            <h3 class="text-sm font-medium text-green-700 mb-2">Success Response</h3>
            <div class="bg-green-50 border border-green-200 rounded p-3">
              <div class="flex items-center space-x-2 mb-1">
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-mono">201</span>
                <span class="text-xs text-green-700">Created</span>
              </div>
              <div class="text-xs text-green-800">
                Returns the created borrow record with ID, user/book relationships, and timestamps.
              </div>
            </div>
          </div>

          <!-- Error Responses -->
          <div>
            <h3 class="text-sm font-medium text-red-700 mb-2">Error Responses</h3>
            <div class="space-y-2">
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">400</span>
                  <span class="text-xs text-red-700">Validation error</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">404</span>
                  <span class="text-xs text-red-700">User or book not found</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">409</span>
                  <span class="text-xs text-red-700">Book already borrowed</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">422</span>
                  <span class="text-xs text-red-700">Invalid date range</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Example Response -->
        <div>
          <h3 class="text-sm font-medium text-gray-900 mb-2">Example Response</h3>
          <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
            <pre>HTTP/1.1 201 Created
Content-Type: application/json

{
  "message": "Borrow record created successfully",
  "borrow_record": {
    "id": 15,
    "user_id": 1,
    "book_id": 5,
    "borrow_date": "2025-09-27",
    "return_date": "2025-10-11",
    "created_at": "2025-09-27T10:30:00.000000Z",
    "updated_at": "2025-09-27T10:30:00.000000Z",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    },
    "book": {
      "id": 5,
      "title": "The Great Gatsby",
      "author": "F. Scott Fitzgerald",
      "isbn": "978-0-7432-7356-5"
    }
  }
}</pre>
          </div>
        </div>
      </div>

      <!-- Interactive Testing -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Interactive Testing</h2>
        
        <div class="bg-gray-50 rounded p-4 mb-4">
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center space-x-2">
              <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-green-500">
                POST
              </span>
              <code class="text-xs font-mono text-gray-800">/api/borrow-records</code>
              <span class="text-xs text-gray-600">Create borrow record</span>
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
                @click="postConfig.showConfig = !postConfig.showConfig"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                {{ postConfig.showConfig ? 'Hide' : 'Show' }} Config
              </button>
              <button
                @click="createBorrowRecord"
                class="px-3 py-1 bg-green-600 text-white rounded text-xs hover:bg-green-700"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Configuration Panel -->
          <div v-if="postConfig.showConfig" class="space-y-3">
            <!-- Headers Editor -->
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">
                Headers <span class="text-gray-500">(JSON)</span>
              </label>
              <textarea
                v-model="postConfig.headers"
                rows="3"
                class="w-full px-2 py-2 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-green-500 focus:border-green-500"
              ></textarea>
            </div>

            <!-- Body Editor -->
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">
                Body <span class="text-gray-500">(JSON)</span>
              </label>
              <textarea
                v-model="postConfig.body"
                rows="4"
                class="w-full px-2 py-2 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-green-500 focus:border-green-500"
              ></textarea>
            </div>
          </div>
        </div>

        <!-- Response Display -->
        <ApiResponseCard
          v-if="postResponse"
          method="POST"
          endpoint="/api/borrow-records"
          :status="postResponse.status?.toString() || '201'"
          :status-text="postResponse.statusText || 'Created'"
          :response="postResponse"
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
          <pre> public function create(Request $request){
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);
        $record = BorrowRecord::create($data);
        return response()->json([
            'message' => 'Record created successfully',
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