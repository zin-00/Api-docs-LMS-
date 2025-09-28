<script setup>
import { ref, reactive } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const deleteResponse = ref(null);
const bookId = ref(""); // user input for book ID

const deleteConfig = reactive({
  headers: JSON.stringify({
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

// Delete book API call
const deleteBook = async () => {
  if (!bookId.value) {
    deleteResponse.value = {
      status: 400,
      statusText: "Bad Request",
      data: { message: "Book ID is required" },
      error: true
    };
    return;
  }

  try {
    const headers = parseJSON(deleteConfig.headers);

    const response = await axios.delete(`${API_BASE_URL}/books/${bookId.value}`, { headers });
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
    console.error("Invalid JSON format");
  }
};

// Reset to default values
const resetToDefault = () => {
  deleteConfig.headers = JSON.stringify({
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
          <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold uppercase text-white bg-red-500">
            DELETE
          </span>
          <code class="text-lg font-mono text-gray-800 bg-gray-100 px-3 py-1 rounded">/api/books/:id</code>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Delete Book</h1>
        <p class="text-sm text-gray-600 mb-4">
          Permanently delete an existing book from the library. This action cannot be undone.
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
            <div class="text-lg font-bold text-orange-600">DELETE</div>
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
                  <tr>
                    <td class="py-2 font-mono">Accept</td>
                    <td class="py-2">application/json</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- URL Parameters -->
          <div>
            <h3 class="text-sm font-medium text-gray-900 mb-3 flex items-center">
              <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
              URL Parameters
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
                  <tr>
                    <td class="py-2 font-mono">id</td>
                    <td class="py-2">integer</td>
                    <td class="py-2 text-green-600">Yes</td>
                    <td class="py-2 text-xs">Book ID to delete</td>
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
            <pre>DELETE /api/books/5 HTTP/1.1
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
                Returns confirmation message with deleted book data.
              </div>
            </div>
          </div>

          <!-- Error Responses -->
          <div>
            <h3 class="text-sm font-medium text-red-700 mb-2">Error Responses</h3>
            <div class="space-y-2">
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">404</span>
                  <span class="text-xs text-red-700">Book not found</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">409</span>
                  <span class="text-xs text-red-700">Book is currently borrowed</span>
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
  "message": "Book deleted successfully",
  "book": {
    "id": 5,
    "title": "The Great Gatsby",
    "author": "F. Scott Fitzgerald",
    "description": "A classic American novel",
    "isbn": "978-0-7432-7356-5",
    "status": "available",
    "category_id": 1,
    "created_at": "2025-09-27T10:30:00.000000Z",
    "updated_at": "2025-09-27T10:30:00.000000Z"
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
              <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-red-500">
                DELETE
              </span>
              <code class="text-xs font-mono text-gray-800">/api/books/</code>
              <input
                v-model="bookId"
                type="text"
                placeholder=":id"
                class="w-20 px-2 py-1 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-red-500 focus:border-red-500"
              />
              <span class="text-xs text-gray-600">Delete book</span>
            </div>
            <div class="flex space-x-2">
              <button
                @click="formatJSON"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                Format JSON
              </button>
              <button
                @click="resetToDefault"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                Reset to Default
              </button>
              <button
                @click="deleteConfig.showConfig = !deleteConfig.showConfig"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                {{ deleteConfig.showConfig ? 'Hide' : 'Show' }} Configuration
              </button>
              <button
                @click="deleteBook"
                class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Configuration Panel -->
          <div v-if="deleteConfig.showConfig" class="space-y-3">
            <!-- Headers Editor -->
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">
                Headers <span class="text-gray-500">(JSON format)</span>
              </label>
              <textarea
                v-model="deleteConfig.headers"
                rows="3"
                class="w-full px-2 py-2 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-red-500 focus:border-red-500"
              ></textarea>
            </div>
          </div>

          <div class="text-xs text-gray-500 mt-2">
            <p><strong>⚠️ Warning:</strong> Enter a book ID to permanently delete the book. This action cannot be undone.</p>
          </div>
        </div>

        <!-- Response Display -->
        <ApiResponseCard
          v-if="deleteResponse"
          method="DELETE"
          :endpoint="`/api/books/${bookId || ':id'}`"
          :status="deleteResponse.status?.toString() || '200'"
          :status-text="deleteResponse.statusText || 'OK'"
          :response="deleteResponse"
        />
      </div>

      <!-- Danger Notice -->
      <div class="bg-red-50 border border-red-200 rounded p-4">
        <h3 class="text-sm font-medium text-red-900 mb-2">⚠️ Danger Zone</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-red-800">
          <div><strong>Permanent Action:</strong> Cannot be undone</div>
          <div><strong>Borrow Check:</strong> Fails if book is currently borrowed</div>
          <div><strong>Data Loss:</strong> Book data permanently removed</div>
          <div><strong>History Loss:</strong> All borrow history deleted</div>
          <div><strong>Backup Recommended:</strong> Create backup before deletion</div>
          <div><strong>ISBN Lost:</strong> ISBN becomes available again</div>
          <div><strong>Alternative:</strong> Consider status change to 'retired'</div>
          <div><strong>Recovery:</strong> Only possible from database backup</div>
        </div>
      </div>

      <!-- Additional Info -->
      <div class="bg-blue-50 border border-blue-200 rounded p-4">
        <h3 class="text-sm font-medium text-blue-900 mb-2">Additional Info</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-blue-700">
          <div><strong>Rate Limit:</strong> 30 requests per minute</div>
          <div><strong>Prerequisites:</strong> Book must not be borrowed</div>
          <div><strong>Cascade Delete:</strong> Removes borrow history</div>
          <div><strong>Response Time:</strong> Typically under 150ms</div>
          <div><strong>Use Case:</strong> Remove damaged/lost books</div>
          <div><strong>Status Check:</strong> Verifies book availability</div>
          <div><strong>Audit Trail:</strong> Deletion is logged</div>
          <div><strong>Best Practice:</strong> Return book first if borrowed</div>
        </div>
      </div>

      <!-- Backend Implementation Example -->
      <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Backend Implementation</h3>
        <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
          <pre>    public function destroy(Request $request, $id)
    {
        $book = Book::with(['category'])->findOrFail($id);
        $book->delete();
        return response()->json([
            'message' => 'Book deleted successfully',
            'book' => $book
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

textarea {
  resize: vertical;
  min-height: 80px;
}

input:focus, textarea:focus {
  outline: none;
  ring: 1px;
}
</style>