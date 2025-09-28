<script setup>
import { ref, reactive } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const patchResponse = ref(null);
const recordId = ref(""); // user input for borrow record ID

const patchConfig = reactive({
  body: JSON.stringify({
    return_date: "2025-10-15"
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

// Update borrow record API call
const updateBorrowRecord = async () => {
  if (!recordId.value) {
    patchResponse.value = {
      status: 400,
      statusText: "Bad Request",
      data: { message: "Borrow record ID is required" },
      error: true
    };
    return;
  }

  try {
    const body = parseJSON(patchConfig.body);
    const headers = parseJSON(patchConfig.headers);

    const response = await axios.patch(`${API_BASE_URL}/borrow-records/${recordId.value}`, body, { headers });
    patchResponse.value = formatResponse(response);
  } catch (error) {
    patchResponse.value = formatError(error);
  }
};

// Format JSON in textareas
const formatJSON = () => {
  try {
    patchConfig.body = JSON.stringify(JSON.parse(patchConfig.body), null, 2);
    patchConfig.headers = JSON.stringify(JSON.parse(patchConfig.headers), null, 2);
  } catch (error) {
    console.error("Invalid JSON format");
  }
};

// Reset to default values
const resetToDefault = () => {
  patchConfig.body = JSON.stringify({
    return_date: "2025-10-15"
  }, null, 2);

  patchConfig.headers = JSON.stringify({
    "Content-Type": "application/json",
    "Accept": "application/json"
  }, null, 2);
};

// Predefined update scenarios
const updateScenarios = {
  extendReturn: {
    name: "Extend Return Date",
    body: {
      return_date: "2025-10-20",
      notes: "Extended by user request"
    }
  },
  markReturned: {
    name: "Mark as Returned",
    body: {
      status: "returned",
      return_date: new Date().toISOString().split('T')[0],
      notes: "Book returned in good condition"
    }
  },
  addNotes: {
    name: "Add Admin Notes",
    body: {
      notes: "User requested extension due to travel"
    }
  },
  markOverdue: {
    name: "Mark as Overdue",
    body: {
      status: "overdue",
      notes: "Automatic overdue status update"
    }
  }
};

const applyScenario = (scenario) => {
  patchConfig.body = JSON.stringify(scenario.body, null, 2);
};
</script>

<template>
  <UserLayout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
      
      <!-- Header -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <div class="flex items-center space-x-3 mb-3">
          <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold uppercase text-white bg-purple-500">
            PATCH
          </span>
          <code class="text-lg font-mono text-gray-800 bg-gray-100 px-3 py-1 rounded">/api/borrow-records/:id</code>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Update Borrow Record (Partial Update)</h1>
        <p class="text-sm text-gray-600 mb-4">
          Partially update specific fields of an existing borrow record. Ideal for individual field updates without sending the entire record.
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
            <div class="text-lg font-bold text-orange-600">PATCH</div>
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
                    <th class="text-left py-2 font-medium text-gray-700">Description</th>
                  </tr>
                </thead>
                <tbody class="text-gray-600">
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">return_date</td>
                    <td class="py-2">date (YYYY-MM-DD)</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">New return date for extension</td>
                  </tr>
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">status</td>
                    <td class="py-2">string</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">active, returned, or overdue</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-mono">notes</td>
                    <td class="py-2">string</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">Admin notes about the record</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Example Requests -->
        <div class="mt-5">
          <h3 class="text-sm font-medium text-gray-900 mb-2">Example Requests</h3>
          <div class="space-y-3">
            <div>
              <h4 class="text-xs font-medium text-gray-700 mb-1">Extend Return Date</h4>
              <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
                <pre>PATCH /api/borrow-records/15 HTTP/1.1
Content-Type: application/json

{
  "return_date": "2025-10-20"
}</pre>
              </div>
            </div>
            <div>
              <h4 class="text-xs font-medium text-gray-700 mb-1">Mark as Returned</h4>
              <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
                <pre>PATCH /api/borrow-records/15 HTTP/1.1
Content-Type: application/json

{
  "status": "returned"
}</pre>
              </div>
            </div>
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
                Returns the updated borrow record with only the modified fields reflected.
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
                  <span class="text-xs text-red-700">Bad Request (invalid data)</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">404</span>
                  <span class="text-xs text-red-700">Borrow record not found</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">422</span>
                  <span class="text-xs text-red-700">Validation error</span>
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
  "message": "Borrow record updated successfully",
  "data": {
    "id": 15,
    "user_id": 1,
    "book_id": 5,
    "borrow_date": "2025-09-27",
    "return_date": "2025-10-20",
    "status": "active",
    "notes": "Extended by user request",
    "updated_at": "2025-09-28T14:20:00.000000Z",
    "user": {
      "id": 1,
      "name": "John Doe"
    },
    "book": {
      "id": 5,
      "title": "The Great Gatsby"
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
              <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-purple-500">
                PATCH
              </span>
              <code class="text-xs font-mono text-gray-800">/api/borrow-records/</code>
              <input
                v-model="recordId"
                type="text"
                placeholder=":id"
                class="w-20 px-2 py-1 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-purple-500 focus:border-purple-500"
              />
              <span class="text-xs text-gray-600">Partial update</span>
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
                Reset
              </button>
              <button
                @click="patchConfig.showConfig = !patchConfig.showConfig"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                {{ patchConfig.showConfig ? 'Hide' : 'Show' }} Config
              </button>
              <button
                @click="updateBorrowRecord"
                class="px-3 py-1 bg-purple-600 text-white rounded text-xs hover:bg-purple-700"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Quick Scenarios -->
          <div class="mb-3">
            <h4 class="text-xs font-medium text-gray-700 mb-2">Quick Scenarios</h4>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="(scenario, key) in updateScenarios"
                :key="key"
                @click="applyScenario(scenario)"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                {{ scenario.name }}
              </button>
            </div>
          </div>

          <!-- Configuration Panel -->
          <div v-if="patchConfig.showConfig" class="space-y-3">
            <!-- Headers Editor -->
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">
                Headers <span class="text-gray-500">(JSON)</span>
              </label>
              <textarea
                v-model="patchConfig.headers"
                rows="3"
                class="w-full px-2 py-2 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-purple-500 focus:border-purple-500"
              ></textarea>
            </div>

            <!-- Body Editor -->
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">
                Body <span class="text-gray-500">(JSON - send only fields to update)</span>
              </label>
              <textarea
                v-model="patchConfig.body"
                rows="4"
                class="w-full px-2 py-2 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-purple-500 focus:border-purple-500"
              ></textarea>
            </div>
          </div>

          <div class="text-xs text-gray-500 mt-2">
            <p><strong>PATCH vs PUT:</strong> PATCH allows partial updates - send only the fields you want to change.</p>
          </div>
        </div>

        <!-- Response Display -->
        <ApiResponseCard
          v-if="patchResponse"
          method="PATCH"
          :endpoint="`/api/borrow-records/${recordId || ':id'}`"
          :status="patchResponse.status?.toString() || '200'"
          :status-text="patchResponse.statusText || 'OK'"
          :response="patchResponse"
        />
      </div>

      <!-- Additional Info -->
      <div class="bg-blue-50 border border-blue-200 rounded p-4">
        <h3 class="text-sm font-medium text-blue-900 mb-2">Additional Info</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-blue-700">
          <div><strong>Rate Limit:</strong> 60 req/min</div>
          <div><strong>Partial Updates:</strong> Send only changed fields</div>
          <div><strong>Efficiency:</strong> Smaller payload than PUT</div>
          <div><strong>Idempotent:</strong> Yes (same as PUT)</div>
          <div><strong>Common Use:</strong> Field-specific updates</div>
          <div><strong>Bandwidth:</strong> Optimized for mobile</div>
          <div><strong>Response Time:</strong> Under 100ms</div>
          <div><strong>Safety:</strong> Won't override unsent fields</div>
        </div>
      </div>

      <!-- Backend Implementation -->
      <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Backend Implementation</h3>
        <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
          <pre>    public function update(Request $request, $id){
        $record = BorrowRecord::with(['book', 'user'])->findOrFail($id);
        $data = $request->validate([
            'user_id' => 'sometimes|integer',
            'book_id' => 'sometimes|integer',
            'borrow_date' => 'sometimes|date',
            'return_date' => 'sometimes|date'
        ]);
        $record->update($data);
        return response()->json([
            'message' => 'Record updated successfully',
            'record' => $record
        ]);
    }</pre>
        </div>
      </div>

      <!-- PATCH vs PUT Comparison -->
      <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
        <h3 class="text-sm font-medium text-yellow-900 mb-2">PATCH vs PUT</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-yellow-800">
          <div>
            <h4 class="font-semibold mb-1">PATCH (Partial Update)</h4>
            <ul class="space-y-1">
              <li>• Update only specific fields</li>
              <li>• Smaller request payload</li>
              <li>• More efficient for mobile</li>
              <li>• Safe for concurrent updates</li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-1">PUT (Full Update)</h4>
            <ul class="space-y-1">
              <li>• Replace entire resource</li>
              <li>• Must send all required fields</li>
              <li>• Larger request payload</li>
              <li>• Can cause data loss if fields missing</li>
            </ul>
          </div>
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