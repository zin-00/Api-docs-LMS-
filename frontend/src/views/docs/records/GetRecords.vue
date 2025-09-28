<script setup>
import { ref } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const getResponse = ref(null);

// Fetch borrow records
const fetchBorrowRecords = async () => {
  try {
    const response = await axios.get(`${API_BASE_URL}/borrow-records`, {
      headers: { Accept: "application/json" },
    });
    getResponse.value = {
      status: response.status,
      statusText: response.statusText,
      headers: response.headers,
      data: response.data,
      config: {
        url: `${API_BASE_URL}/borrow-records`,
        method: 'GET'
      }
    };
  } catch (error) {
    getResponse.value = {
      status: error.response?.status || 500,
      statusText: error.response?.statusText || "Error",
      headers: error.response?.headers || {},
      data: error.response?.data || { message: error.message },
      error: true,
    };
  }
};
</script>

<template>
  <UserLayout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
      
      <!-- Header -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <div class="flex items-center space-x-3 mb-3">
          <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold uppercase text-white bg-blue-500">
            GET
          </span>
          <code class="text-lg font-mono text-gray-800 bg-gray-100 px-3 py-1 rounded">/api/borrow-records</code>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Get All Borrow Records</h1>
        <p class="text-sm text-gray-600 mb-4">
          Retrieve a list of all borrow records in the library system, including user and book information.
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
            <div class="text-lg font-bold text-purple-600">Public</div>
            <div class="text-xs text-purple-700">Access</div>
          </div>
          <div class="bg-orange-50 p-3 rounded border border-orange-200">
            <div class="text-lg font-bold text-orange-600">GET</div>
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
                    <td class="py-2 font-mono">Accept</td>
                    <td class="py-2">application/json</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-mono">Content-Type</td>
                    <td class="py-2">application/json</td>
                    <td class="py-2 text-gray-400">Optional</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Query Parameters -->
          <div>
            <h3 class="text-sm font-medium text-gray-900 mb-3 flex items-center">
              <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
              Query Parameters
            </h3>
            <div class="bg-gray-50 rounded p-3">
              <table class="w-full text-xs">
                <thead>
                  <tr class="border-b border-gray-200">
                    <th class="text-left py-2 font-medium text-gray-700">Parameter</th>
                    <th class="text-left py-2 font-medium text-gray-700">Type</th>
                    <th class="text-left py-2 font-medium text-gray-700">Required</th>
                    <th class="text-left py-2 font-medium text-gray-700">Description</th>
                  </tr>
                </thead>
                <tbody class="text-gray-600">
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">page</td>
                    <td class="py-2">integer</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">Page number for pagination</td>
                  </tr>
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">per_page</td>
                    <td class="py-2">integer</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">Number of records per page</td>
                  </tr>
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">user_id</td>
                    <td class="py-2">integer</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">Filter by specific user</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-mono">book_id</td>
                    <td class="py-2">integer</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">Filter by specific book</td>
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
            <pre>GET /api/borrow-records?page=1&per_page=10 HTTP/1.1
Accept: application/json</pre>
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
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-mono">200</span>
                <span class="text-xs text-green-700">OK</span>
              </div>
              <div class="text-xs text-green-800">
                Returns a paginated list of borrow records with user and book relationships.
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
                  <span class="text-xs text-red-700">Invalid query parameters</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">500</span>
                  <span class="text-xs text-red-700">Server error</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Example Response -->
        <div>
          <h3 class="text-sm font-medium text-gray-900 mb-2">Example Response</h3>
          <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
            <pre>HTTP/1.1 200 OK
Content-Type: application/json

{
  "data": [
    {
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
    },
    {
      "id": 16,
      "user_id": 2,
      "book_id": 8,
      "borrow_date": "2025-09-26",
      "return_date": "2025-10-10",
      "created_at": "2025-09-26T14:20:00.000000Z",
      "updated_at": "2025-09-26T14:20:00.000000Z",
      "user": {
        "id": 2,
        "name": "Jane Smith",
        "email": "jane@example.com"
      },
      "book": {
        "id": 8,
        "title": "To Kill a Mockingbird",
        "author": "Harper Lee",
        "isbn": "978-0-06-112008-4"
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 45,
    "last_page": 5,
    "from": 1,
    "to": 10
  },
  "links": {
    "first": "/api/borrow-records?page=1",
    "last": "/api/borrow-records?page=5",
    "prev": null,
    "next": "/api/borrow-records?page=2"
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
              <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-blue-500">
                GET
              </span>
              <code class="text-xs font-mono text-gray-800">/api/borrow-records</code>
              <span class="text-xs text-gray-600">Get all borrow records</span>
            </div>
            <button
              @click="fetchBorrowRecords"
              class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700"
            >
              Send Request
            </button>
          </div>

          <div class="text-xs text-gray-500 mt-2">
            <p>Click "Send Request" to retrieve all borrow records from the system.</p>
          </div>
        </div>

        <!-- Response Display -->
        <ApiResponseCard
          v-if="getResponse"
          method="GET"
          endpoint="/api/borrow-records"
          :status="getResponse.status?.toString() || '200'"
          :status-text="getResponse.statusText || 'OK'"
          :response="getResponse"
        />
      </div>

      <!-- Additional Info -->
      <div class="bg-blue-50 border border-blue-200 rounded p-4">
        <h3 class="text-sm font-medium text-blue-900 mb-2">Additional Info</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-blue-700">
          <div><strong>Rate Limit:</strong> 60 req/min</div>
          <div><strong>Data Format:</strong> Paginated response with metadata</div>
          <div><strong>Includes:</strong> User and book relationships</div>
          <div><strong>Filtering:</strong> By user_id and book_id</div>
          <div><strong>Pagination:</strong> Default 15 records per page</div>
          <div><strong>Authentication:</strong> May be required for sensitive data</div>
          <div><strong>Response Time:</strong> Under 150ms</div>
          <div><strong>Use Case:</strong> Admin dashboard, reporting</div>
        </div>
      </div>
           <!-- Backend Implementation Example -->
      <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Backend Implementation</h3>
        <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
          <pre>    public function index(Request $request){
        $data = BorrowRecord::with(['user', 'book'])->get();
        return response()->json([
            'message' => 'Records fetched successfully',
            'records' => $data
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