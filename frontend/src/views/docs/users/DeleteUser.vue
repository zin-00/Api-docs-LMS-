<script setup>
import { ref, reactive } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const deleteResponse = ref(null);
const userId = ref(""); // user input for user ID

const deleteConfig = reactive({
  headers: JSON.stringify({
    "Accept": "application/json",
    "Authorization": "Bearer YOUR_TOKEN_HERE"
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

// Delete user API call
const deleteUser = async () => {
  if (!userId.value) {
    deleteResponse.value = {
      status: 400,
      statusText: "Bad Request",
      data: { message: "User ID is required" },
      error: true
    };
    return;
  }

  try {
    const headers = parseJSON(deleteConfig.headers);

    const response = await axios.delete(`${API_BASE_URL}/users/${userId.value}`, { headers });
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
    "Accept": "application/json",
    "Authorization": "Bearer YOUR_TOKEN_HERE"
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
          <code class="text-lg font-mono text-gray-800 bg-gray-100 px-3 py-1 rounded">/api/users/:id</code>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Delete User</h1>
        <p class="text-sm text-gray-600 mb-4">
          Permanently delete a user account. This action cannot be undone and requires admin privileges.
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
            <div class="text-lg font-bold text-purple-600">Admin</div>
            <div class="text-xs text-purple-700">Required</div>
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
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">Accept</td>
                    <td class="py-2">application/json</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-mono">Authorization</td>
                    <td class="py-2">Bearer {admin_token}</td>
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
                    <td class="py-2 text-xs">User ID to delete</td>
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
            <pre>DELETE /api/users/5 HTTP/1.1
Accept: application/json
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...</pre>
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
                Returns confirmation message with deleted user data (password excluded).
              </div>
            </div>
          </div>

          <!-- Error Responses -->
          <div>
            <h3 class="text-sm font-medium text-red-700 mb-2">Error Responses</h3>
            <div class="space-y-2">
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">401</span>
                  <span class="text-xs text-red-700">Unauthorized (invalid token)</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">403</span>
                  <span class="text-xs text-red-700">Forbidden (not admin)</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">404</span>
                  <span class="text-xs text-red-700">User not found</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">409</span>
                  <span class="text-xs text-red-700">User has active borrows</span>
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
  "message": "User deleted successfully",
  "user": {
    "id": 5,
    "name": "John Doe",
    "email": "john.doe@example.com",
    "email_verified_at": "2025-09-27T10:30:00.000000Z",
    "created_at": "2025-09-20T08:15:00.000000Z",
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
              <code class="text-xs font-mono text-gray-800">/api/users/</code>
              <input
                v-model="userId"
                type="text"
                placeholder=":id"
                class="w-20 px-2 py-1 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-red-500 focus:border-red-500"
              />
              <span class="text-xs text-gray-600">Delete user</span>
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
                @click="deleteUser"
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
                rows="4"
                class="w-full px-2 py-2 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-red-500 focus:border-red-500"
              ></textarea>
            </div>
          </div>

          <div class="text-xs text-gray-500 mt-2">
            <p><strong>⚠️ Critical Warning:</strong> Enter a user ID to permanently delete the user account. This requires admin privileges and cannot be undone.</p>
          </div>
        </div>

        <!-- Response Display -->
        <ApiResponseCard
          v-if="deleteResponse"
          method="DELETE"
          :endpoint="`/api/users/${userId || ':id'}`"
          :status="deleteResponse.status?.toString() || '200'"
          :status-text="deleteResponse.statusText || 'OK'"
          :response="deleteResponse"
        />
      </div>

      <!-- Critical Security Notice -->
      <div class="bg-red-50 border border-red-200 rounded p-4">
        <h3 class="text-sm font-medium text-red-900 mb-2">🚨 Critical Security Notice</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-red-800">
          <div><strong>Admin Only:</strong> Requires admin/super-admin privileges</div>
          <div><strong>Authentication:</strong> Valid admin Bearer token required</div>
          <div><strong>Self-Protection:</strong> Users cannot delete their own account</div>
          <div><strong>Active Borrows:</strong> Fails if user has unreturned books</div>
          <div><strong>Audit Logging:</strong> User deletions are heavily logged</div>
          <div><strong>Data Privacy:</strong> Consider GDPR compliance requirements</div>
          <div><strong>Alternative:</strong> Consider account deactivation instead</div>
          <div><strong>Recovery:</strong> Only possible from database backup</div>
        </div>
      </div>

      <!-- Danger Zone -->
      <div class="bg-red-50 border-2 border-red-300 rounded p-4">
        <h3 class="text-sm font-medium text-red-900 mb-2">⚠️ Extreme Danger Zone</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-red-800">
          <div><strong>Permanent Action:</strong> Absolutely cannot be undone</div>
          <div><strong>Data Loss:</strong> All user data permanently removed</div>
          <div><strong>History Loss:</strong> All borrow history deleted</div>
          <div><strong>Email Lost:</strong> Email becomes available again</div>
          <div><strong>Sessions Invalid:</strong> All user sessions terminated</div>
          <div><strong>Relationships:</strong> Foreign key constraints checked</div>
          <div><strong>Legal Compliance:</strong> May require user consent</div>
          <div><strong>Backup Critical:</strong> Must backup before deletion</div>
        </div>
      </div>

      <!-- Additional Info -->
      <div class="bg-blue-50 border border-blue-200 rounded p-4">
        <h3 class="text-sm font-medium text-blue-900 mb-2">Additional Info</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-blue-700">
          <div><strong>Rate Limit:</strong> 10 requests per minute (strict)</div>
          <div><strong>Prerequisites:</strong> No active book borrows</div>
          <div><strong>Cascade Delete:</strong> Removes user's borrow history</div>
          <div><strong>Response Time:</strong> Typically under 300ms</div>
          <div><strong>Use Case:</strong> Remove inactive/spam accounts</div>
          <div><strong>Authorization:</strong> Super admin or admin role required</div>
          <div><strong>Audit Trail:</strong> Full deletion audit logged</div>
          <div><strong>Best Practice:</strong> Return all books first</div>
        </div>
      </div>

      <!-- Alternative Actions -->
      <div class="bg-yellow-50 border border-yellow-200 rounded p-4">
        <h3 class="text-sm font-medium text-yellow-900 mb-2">🔄 Safer Alternatives</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-yellow-800">
          <div>
            <h4 class="font-medium text-yellow-900 mb-1">Account Deactivation</h4>
            <ul class="space-y-1 list-disc list-inside">
              <li>Set user status to 'inactive'</li>
              <li>Preserve data for potential reactivation</li>
              <li>Prevent login without data loss</li>
              <li>Maintain borrow history integrity</li>
            </ul>
          </div>
          <div>
            <h4 class="font-medium text-yellow-900 mb-1">Data Anonymization</h4>
            <ul class="space-y-1 list-disc list-inside">
              <li>Replace personal data with generic values</li>
              <li>Comply with privacy regulations</li>
              <li>Preserve statistical integrity</li>
              <li>Maintain referential integrity</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Backend Implementation Example -->
      <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Backend Implementation</h3>
        <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
          <pre> public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json([
            'message' => 'User deleted successfully',
            'user' => $user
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