<script setup>
import { ref, reactive } from "vue";
import axios from "axios";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";
import UserLayout from "@/layout/UserLayout.vue";

const API_BASE_URL = "http://localhost:8000/api";
const patchResponse = ref(null);
const userId = ref(""); // user input for user ID

const patchConfig = reactive({
  body: JSON.stringify({
    name: "Updated Name"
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

// Partial update user API call
const partialUpdateUser = async () => {
  if (!userId.value) {
    patchResponse.value = {
      status: 400,
      statusText: "Bad Request",
      data: { message: "User ID is required" },
      error: true
    };
    return;
  }

  try {
    const body = parseJSON(patchConfig.body);
    const headers = parseJSON(patchConfig.headers);

    const response = await axios.patch(`${API_BASE_URL}/users/${userId.value}`, body, { headers });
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
    name: "Updated Name"
  }, null, 2);

  patchConfig.headers = JSON.stringify({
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
          <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold uppercase text-white bg-indigo-500">
            PATCH
          </span>
          <code class="text-lg font-mono text-gray-800 bg-gray-100 px-3 py-1 rounded">/api/users/:id</code>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Update User (Partial Update)</h1>
        <p class="text-sm text-gray-600 mb-4">
          Partially update an existing user. Only send the fields you want to change.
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
            <div class="text-xs text-purple-700">Required</div>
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
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">Accept</td>
                    <td class="py-2">application/json</td>
                    <td class="py-2 text-green-600">Yes</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-mono">Authorization</td>
                    <td class="py-2">Bearer {token}</td>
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
                    <td class="py-2 font-mono">name</td>
                    <td class="py-2">string (max: 255)</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">User's full name</td>
                  </tr>
                  <tr class="border-b border-gray-100">
                    <td class="py-2 font-mono">email</td>
                    <td class="py-2">email (unique)</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">User's email address</td>
                  </tr>
                  <tr>
                    <td class="py-2 font-mono">password</td>
                    <td class="py-2">string (min: 6)</td>
                    <td class="py-2 text-gray-400">Optional</td>
                    <td class="py-2 text-xs">New password (auto-hashed)</td>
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
            <pre>PATCH /api/users/5 HTTP/1.1
Content-Type: application/json
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...

{
  "name": "Updated User Name"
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
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-mono">200</span>
                <span class="text-xs text-green-700">OK</span>
              </div>
              <div class="text-xs text-green-800">
                Returns the updated user with only modified fields changed.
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
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">401</span>
                  <span class="text-xs text-red-700">Unauthorized (invalid token)</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">403</span>
                  <span class="text-xs text-red-700">Forbidden (insufficient permissions)</span>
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
                  <span class="text-xs text-red-700">Email already exists</span>
                </div>
              </div>
              <div class="bg-red-50 border border-red-200 rounded p-2">
                <div class="flex items-center space-x-2">
                  <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-mono">422</span>
                  <span class="text-xs text-red-700">Validation error</span>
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
  "message": "User updated successfully",
  "user": {
    "id": 5,
    "name": "Updated User Name",
    "email": "user@example.com",
    "email_verified_at": "2025-09-27T10:30:00.000000Z",
    "created_at": "2025-09-20T08:15:00.000000Z",
    "updated_at": "2025-09-28T14:20:00.000000Z"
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
              <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-indigo-500">
                PATCH
              </span>
              <code class="text-xs font-mono text-gray-800">/api/users/</code>
              <input
                v-model="userId"
                type="text"
                placeholder=":id"
                class="w-20 px-2 py-1 border border-gray-300 rounded text-xs focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
              />
              <span class="text-xs text-gray-600">Partial update user</span>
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
                @click="patchConfig.showConfig = !patchConfig.showConfig"
                class="px-2 py-1 text-xs border border-gray-300 rounded hover:bg-gray-50"
              >
                {{ patchConfig.showConfig ? 'Hide' : 'Show' }} Configuration
              </button>
              <button
                @click="partialUpdateUser"
                class="px-3 py-1 bg-indigo-600 text-white rounded text-xs hover:bg-indigo-700"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Configuration Panel -->
          <div v-if="patchConfig.showConfig" class="space-y-3">
            <!-- Headers Editor -->
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">
                Headers <span class="text-gray-500">(JSON format)</span>
              </label>
              <textarea
                v-model="patchConfig.headers"
                rows="4"
                class="w-full px-2 py-2 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
              ></textarea>
            </div>

            <!-- Body Editor -->
            <div>
              <label class="block text-xs font-medium text-gray-700 mb-1">
                Request Body <span class="text-gray-500">(JSON format)</span>
              </label>
              <textarea
                v-model="patchConfig.body"
                rows="4"
                class="w-full px-2 py-2 border border-gray-300 rounded font-mono text-xs focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
              ></textarea>
            </div>
          </div>

          <div class="text-xs text-gray-500 mt-2">
            <p>Enter a user ID and modify the request body with only the fields you want to update. Password will be automatically hashed.</p>
          </div>
        </div>

        <!-- Response Display -->
        <ApiResponseCard
          v-if="patchResponse"
          method="PATCH"
          :endpoint="`/api/users/${userId || ':id'}`"
          :status="patchResponse.status?.toString() || '200'"
          :status-text="patchResponse.statusText || 'OK'"
          :response="patchResponse"
        />
      </div>

      <!-- Security Notice -->
      <div class="bg-red-50 border border-red-200 rounded p-4">
        <h3 class="text-sm font-medium text-red-900 mb-2">🔒 Security Considerations</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-red-800">
          <div><strong>Authentication:</strong> Requires valid Bearer token</div>
          <div><strong>Password Hashing:</strong> Automatically bcrypt hashed</div>
          <div><strong>Email Uniqueness:</strong> Must be unique when provided</div>
          <div><strong>Password Response:</strong> Never returned in response</div>
          <div><strong>Authorization:</strong> Users can only update own profile</div>
          <div><strong>Admin Override:</strong> Admins can update any user</div>
          <div><strong>Audit Logging:</strong> User updates are logged</div>
          <div><strong>Rate Limiting:</strong> Applied to prevent abuse</div>
        </div>
      </div>

      <!-- Additional Info -->
      <div class="bg-blue-50 border border-blue-200 rounded p-4">
        <h3 class="text-sm font-medium text-blue-900 mb-2">Additional Info</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-blue-700">
          <div><strong>Rate Limit:</strong> 30 requests per minute</div>
          <div><strong>Partial Updates:</strong> Only send fields to change</div>
          <div><strong>Password Optional:</strong> Only include to change password</div>
          <div><strong>Email Validation:</strong> Must be valid email format when provided</div>
          <div><strong>Name Length:</strong> Maximum 255 characters when provided</div>
          <div><strong>Password Minimum:</strong> 6 characters minimum when provided</div>
          <div><strong>Response Time:</strong> Typically under 150ms</div>
          <div><strong>Use Case:</strong> Minor user profile modifications</div>
        </div>
      </div>

      <!-- PATCH vs PUT Comparison -->
      <div class="bg-amber-50 border border-amber-200 rounded p-4">
        <h3 class="text-sm font-medium text-amber-900 mb-2">PATCH vs PUT</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-amber-800">
          <div>
            <h4 class="font-medium text-amber-900 mb-1">PATCH (Partial Update)</h4>
            <ul class="space-y-1 list-disc list-inside">
              <li>Only send fields to change</li>
              <li>Other fields remain unchanged</li>
              <li>More efficient for minor changes</li>
              <li>Perfect for single field updates</li>
              <li>All validation rules use "sometimes"</li>
            </ul>
          </div>
          <div>
            <h4 class="font-medium text-amber-900 mb-1">PUT (Complete Replace)</h4>
            <ul class="space-y-1 list-disc list-inside">
              <li>Send all fields (complete resource)</li>
              <li>Replaces entire resource</li>
              <li>Required fields must be included</li>
              <li>Best for complete profile updates</li>
              <li>Validation rules use "required"</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Common Use Cases -->
      <div class="bg-green-50 border border-green-200 rounded p-4">
        <h3 class="text-sm font-medium text-green-900 mb-2">Common Use Cases</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-green-800">
          <div>
            <h4 class="font-medium text-green-900 mb-1">Name Update</h4>
            <pre class="bg-green-100 p-2 rounded font-mono text-xs">{"name": "New Name"}</pre>
          </div>
          <div>
            <h4 class="font-medium text-green-900 mb-1">Email Update</h4>
            <pre class="bg-green-100 p-2 rounded font-mono text-xs">{"email": "new@email.com"}</pre>
          </div>
          <div>
            <h4 class="font-medium text-green-900 mb-1">Password Change</h4>
            <pre class="bg-green-100 p-2 rounded font-mono text-xs">{"password": "newpass123"}</pre>
          </div>
        </div>
      </div>

      <!-- Backend Implementation Example -->
      <div class="bg-gray-50 border border-gray-200 rounded p-4">
        <h3 class="text-sm font-medium text-gray-900 mb-2">Backend Implementation</h3>
        <div class="bg-gray-900 text-green-400 p-3 rounded font-mono text-xs overflow-x-auto">
          <pre>public function update(Request $request, $id) {
    $user = User::findOrFail($id);

    $data = $request->validate([
        'name' => 'sometimes|string|max:255',
        'email' => 'sometimes|email|unique:users,email,' . $user->id,
        'password' => 'nullable|string|min:6',
    ]);

    // Hash password if included
    if (!empty($data['password'])) {
        $data['password'] = bcrypt($data['password']);
    } else {
        unset($data['password']);
    }
    
    $user->update($data);

    return response()->json([
        'message' => 'User updated successfully',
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