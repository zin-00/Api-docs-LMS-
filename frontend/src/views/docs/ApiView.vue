<script setup>
import { ref, reactive, computed } from "vue";
import axios from "axios";
import UserLayout from "@/layout/UserLayout.vue";
import ApiResponseCard from "@/components/card/ApiResponseCard.vue";

const API_BASE_URL = "http://localhost:8000/api";

// Response states
const getResponse = ref(null);
const getSingleResponse = ref(null);
const postResponse = ref(null);
const putResponse = ref(null);
const patchResponse = ref(null);
const deleteResponse = ref(null);

// Request configurations
const getSingleConfig = reactive({
  id: "1",
  showConfig: false
});

const postConfig = reactive({
  body: JSON.stringify({ 
    name: "John Doe", 
    email: "john@example.com", 
    password: "123456" 
  }, null, 2),
  showConfig: false
});

const putConfig = reactive({
  id: "1",
  body: JSON.stringify({ 
    name: "Updated John Doe",
    email: "updated.john@example.com",
    password: "newpassword123"
  }, null, 2),
  showConfig: false
});

const patchConfig = reactive({
  id: "1",
  body: JSON.stringify({ 
    email: "patched.john@example.com" 
  }, null, 2),
  showConfig: false
});

const deleteConfig = reactive({
  id: "1",
  showConfig: false
});

// Computed endpoints
const getSingleEndpoint = computed(() => `/api/users/${getSingleConfig.id || '{id}'}`);
const putEndpoint = computed(() => `/api/users/${putConfig.id || '{id}'}`);
const patchEndpoint = computed(() => `/api/users/${patchConfig.id || '{id}'}`);
const deleteEndpoint = computed(() => `/api/users/${deleteConfig.id || '{id}'}`);

// Helper function to parse JSON safely
const parseJSON = (jsonString) => {
  try {
    return JSON.parse(jsonString);
  } catch (error) {
    console.error('Invalid JSON:', error);
    return {};
  }
};

// Helper function to format axios response
const formatResponse = (response) => {
  return {
    status: response.status,
    statusText: response.statusText,
    data: response.data
  };
};

// Helper function to format axios error
const formatError = (error) => {
  if (error.response) {
    return {
      status: error.response.status,
      statusText: error.response.statusText,
      data: error.response.data,
      error: true
    };
  } else if (error.request) {
    return {
      error: true,
      message: "No response received from server",
      details: error.message
    };
  } else {
    return {
      error: true,
      message: error.message
    };
  }
};

// API methods
const getUsers = async () => {
  try {
    const response = await axios.get(`${API_BASE_URL}/users`);
    getResponse.value = formatResponse(response);
  } catch (error) {
    getResponse.value = formatError(error);
  }
};

const getSingleUser = async () => {
  try {
    if (!getSingleConfig.id || getSingleConfig.id.trim() === '') {
      throw new Error('ID parameter is required');
    }
    
    const response = await axios.get(`${API_BASE_URL}/users/${getSingleConfig.id}`);
    getSingleResponse.value = formatResponse(response);
  } catch (error) {
    getSingleResponse.value = formatError(error);
  }
};

const createUser = async () => {
  try {
    const body = parseJSON(postConfig.body);
    
    const response = await axios.post(`${API_BASE_URL}/users`, body);
    
    postResponse.value = formatResponse(response);
  } catch (error) {
    postResponse.value = formatError(error);
  }
};

const updateUser = async () => {
  try {
    if (!putConfig.id || putConfig.id.trim() === '') {
      throw new Error('ID parameter is required');
    }
    
    const body = parseJSON(putConfig.body);
    
    const response = await axios.put(`${API_BASE_URL}/users/${putConfig.id}`, body);
    
    putResponse.value = formatResponse(response);
  } catch (error) {
    putResponse.value = formatError(error);
  }
};

const patchUser = async () => {
  try {
    if (!patchConfig.id || patchConfig.id.trim() === '') {
      throw new Error('ID parameter is required');
    }
    
    const body = parseJSON(patchConfig.body);
    
    const response = await axios.patch(`${API_BASE_URL}/users/${patchConfig.id}`, body);
    
    patchResponse.value = formatResponse(response);
  } catch (error) {
    patchResponse.value = formatError(error);
  }
};

const deleteUser = async () => {
  try {
    if (!deleteConfig.id || deleteConfig.id.trim() === '') {
      throw new Error('ID parameter is required');
    }
    
    const response = await axios.delete(`${API_BASE_URL}/users/${deleteConfig.id}`);
    
    deleteResponse.value = formatResponse(response);
  } catch (error) {
    deleteResponse.value = formatError(error);
  }
};

// Format JSON function
const formatJSON = (config, field) => {
  try {
    const parsed = JSON.parse(config[field]);
    config[field] = JSON.stringify(parsed, null, 2);
  } catch (error) {
    // Invalid JSON, leave as is
  }
};

// Clear JSON function
const clearJSON = (config, field) => {
  if (field === 'body') {
    config[field] = JSON.stringify({}, null, 2);
  }
};
</script>

<template>
  <UserLayout>
    <div class="max-w-4xl mx-auto p-6 space-y-8">
      <!-- Documentation Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">User Management API</h1>
        <p class="text-gray-600">RESTful API for managing user accounts</p>
        
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
          <div class="flex items-start space-x-3">
            <div class="flex-shrink-0">
              <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div>
              <h3 class="text-md font-medium text-blue-900">Base URL</h3>
              <code class="text-sm text-blue-700 bg-blue-100 px-2 py-1 rounded mt-1 inline-block">
                http://localhost:8000/api
              </code>
            </div>
          </div>
        </div>
      </div>

      <!-- User Data Structure -->
      <div class="bg-white rounded-lg border border-gray-200 p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">User Data Structure</h2>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Field</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Required</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr>
                <td class="px-4 py-3 text-sm font-mono text-gray-900">id</td>
                <td class="px-4 py-3 text-sm text-gray-600">Integer</td>
                <td class="px-4 py-3 text-sm text-gray-600">Auto</td>
                <td class="px-4 py-3 text-sm text-gray-600">Unique identifier</td>
              </tr>
              <tr class="bg-gray-50">
                <td class="px-4 py-3 text-sm font-mono text-gray-900">name</td>
                <td class="px-4 py-3 text-sm text-gray-600">String</td>
                <td class="px-4 py-3 text-sm text-gray-600">Yes</td>
                <td class="px-4 py-3 text-sm text-gray-600">Full name of the user</td>
              </tr>
              <tr>
                <td class="px-4 py-3 text-sm font-mono text-gray-900">email</td>
                <td class="px-4 py-3 text-sm text-gray-600">String</td>
                <td class="px-4 py-3 text-sm text-gray-600">Yes</td>
                <td class="px-4 py-3 text-sm text-gray-600">Unique email address</td>
              </tr>
              <tr class="bg-gray-50">
                <td class="px-4 py-3 text-sm font-mono text-gray-900">password</td>
                <td class="px-4 py-3 text-sm text-gray-600">String</td>
                <td class="px-4 py-3 text-sm text-gray-600">Yes</td>
                <td class="px-4 py-3 text-sm text-gray-600">User password (min: 6 characters)</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- API Endpoints -->
      <div class="bg-white rounded-lg border border-gray-200 p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">API Endpoints</h2>
        
        <div class="space-y-4">
          <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-blue-500">GET</span>
            <span class="font-mono text-sm">/users</span>
            <span class="text-sm text-gray-600">Retrieve all users</span>
          </div>
          
          <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-blue-500">GET</span>
            <span class="font-mono text-sm">/users/{id}</span>
            <span class="text-sm text-gray-600">Retrieve a specific user</span>
          </div>
          
          <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-green-500">POST</span>
            <span class="font-mono text-sm">/users</span>
            <span class="text-sm text-gray-600">Create a new user</span>
          </div>
          
          <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-orange-500">PUT</span>
            <span class="font-mono text-sm">/users/{id}</span>
            <span class="text-sm text-gray-600">Update a user (full update)</span>
          </div>
          
          <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-purple-500">PATCH</span>
            <span class="font-mono text-sm">/users/{id}</span>
            <span class="text-sm text-gray-600">Update a user (partial update)</span>
          </div>
          
          <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold uppercase text-white bg-red-500">DELETE</span>
            <span class="font-mono text-sm">/users/{id}</span>
            <span class="text-sm text-gray-600">Delete a user</span>
          </div>
        </div>
      </div>

      <!-- Testing Interface -->
      <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">API Testing</h2>
        <p class="text-gray-600">Test endpoints with custom parameters and request bodies</p>
      </div>

      <!-- GET All Users -->
      <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase text-white bg-blue-500">
                GET
              </span>
              <code class="text-sm font-mono text-gray-800">/api/users</code>
            </div>
            <button
              @click="getUsers"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition-colors text-sm"
            >
              Send Request
            </button>
          </div>
        </div>
        
        <ApiResponseCard
          v-if="getResponse"
          method="GET"
          endpoint="/api/users"
          :status="getResponse.status?.toString() || '200'"
          :status-text="getResponse.statusText || 'OK'"
          :response="getResponse"
        />
      </div>

      <!-- GET Single User -->
      <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase text-white bg-blue-500">
                GET
              </span>
              <code class="text-sm font-mono text-gray-800">{{ getSingleEndpoint }}</code>
            </div>
            <div class="flex space-x-2">
              <button
                @click="getSingleConfig.showConfig = !getSingleConfig.showConfig"
                class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
              >
                {{ getSingleConfig.showConfig ? 'Hide' : 'Show' }} Params
              </button>
              <button
                @click="getSingleUser"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition-colors text-sm"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Parameters Input -->
          <div v-if="getSingleConfig.showConfig" class="space-y-4 border-t pt-4 mt-4">
            <div>
              <label class="text-sm font-medium text-gray-700 mb-2 block">Parameters</label>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label class="text-xs text-gray-500 mb-1 block">User ID</label>
                  <input
                    v-model="getSingleConfig.id"
                    type="text"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter user ID"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <ApiResponseCard
          v-if="getSingleResponse"
          method="GET"
          :endpoint="getSingleEndpoint"
          :status="getSingleResponse.status?.toString() || '200'"
          :status-text="getSingleResponse.statusText || 'OK'"
          :response="getSingleResponse"
        />
      </div>

      <!-- POST Create User -->
      <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase text-white bg-green-500">
                POST
              </span>
              <code class="text-sm font-mono text-gray-800">/api/users</code>
            </div>
            <div class="flex space-x-2">
              <button
                @click="postConfig.showConfig = !postConfig.showConfig"
                class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
              >
                {{ postConfig.showConfig ? 'Hide' : 'Show' }} Body
              </button>
              <button
                @click="createUser"
                class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition-colors text-sm"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Body Input -->
          <div v-if="postConfig.showConfig" class="space-y-4 border-t pt-4 mt-4">
            <div>
              <div class="flex items-center justify-between mb-2">
                <label class="text-sm font-medium text-gray-700">Request Body</label>
                <div class="flex space-x-2">
                  <button
                    @click="formatJSON(postConfig, 'body')"
                    class="text-xs text-blue-600 hover:text-blue-800"
                  >
                    Format JSON
                  </button>
                  <button
                    @click="clearJSON(postConfig, 'body')"
                    class="text-xs text-gray-600 hover:text-gray-800"
                  >
                    Clear
                  </button>
                </div>
              </div>
              <textarea
                v-model="postConfig.body"
                rows="6"
                class="w-full px-3 py-2 border border-gray-300 rounded-md font-mono text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500"
                placeholder="Enter request body in JSON format"
              ></textarea>
            </div>
          </div>
        </div>
        
        <ApiResponseCard
          v-if="postResponse"
          method="POST"
          endpoint="/api/users"
          :status="postResponse.status?.toString() || '201'"
          :status-text="postResponse.statusText || 'Created'"
          :response="postResponse"
        />
      </div>

      <!-- PUT Update User -->
      <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase text-white bg-orange-500">
                PUT
              </span>
              <code class="text-sm font-mono text-gray-800">{{ putEndpoint }}</code>
            </div>
            <div class="flex space-x-2">
              <button
                @click="putConfig.showConfig = !putConfig.showConfig"
                class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
              >
                {{ putConfig.showConfig ? 'Hide' : 'Show' }} Config
              </button>
              <button
                @click="updateUser"
                class="px-4 py-2 bg-orange-600 text-white rounded-lg shadow hover:bg-orange-700 transition-colors text-sm"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Parameters & Body Input -->
          <div v-if="putConfig.showConfig" class="space-y-4 border-t pt-4 mt-4">
            <!-- Parameters -->
            <div>
              <label class="text-sm font-medium text-gray-700 mb-2 block">Parameters</label>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label class="text-xs text-gray-500 mb-1 block">User ID</label>
                  <input
                    v-model="putConfig.id"
                    type="text"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                    placeholder="Enter user ID"
                  />
                </div>
              </div>
            </div>

            <!-- Body -->
            <div>
              <div class="flex items-center justify-between mb-2">
                <label class="text-sm font-medium text-gray-700">Request Body</label>
                <div class="flex space-x-2">
                  <button
                    @click="formatJSON(putConfig, 'body')"
                    class="text-xs text-blue-600 hover:text-blue-800"
                  >
                    Format JSON
                  </button>
                  <button
                    @click="clearJSON(putConfig, 'body')"
                    class="text-xs text-gray-600 hover:text-gray-800"
                  >
                    Clear
                  </button>
                </div>
              </div>
              <textarea
                v-model="putConfig.body"
                rows="6"
                class="w-full px-3 py-2 border border-gray-300 rounded-md font-mono text-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                placeholder="Enter request body in JSON format"
              ></textarea>
            </div>
          </div>
        </div>
        
        <ApiResponseCard
          v-if="putResponse"
          method="PUT"
          :endpoint="putEndpoint"
          :status="putResponse.status?.toString() || '200'"
          :status-text="putResponse.statusText || 'OK'"
          :response="putResponse"
        />
      </div>

      <!-- PATCH User -->
      <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase text-white bg-purple-500">
                PATCH
              </span>
              <code class="text-sm font-mono text-gray-800">{{ patchEndpoint }}</code>
            </div>
            <div class="flex space-x-2">
              <button
                @click="patchConfig.showConfig = !patchConfig.showConfig"
                class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
              >
                {{ patchConfig.showConfig ? 'Hide' : 'Show' }} Config
              </button>
              <button
                @click="patchUser"
                class="px-4 py-2 bg-purple-600 text-white rounded-lg shadow hover:bg-purple-700 transition-colors text-sm"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Parameters & Body Input -->
          <div v-if="patchConfig.showConfig" class="space-y-4 border-t pt-4 mt-4">
            <!-- Parameters -->
            <div>
              <label class="text-sm font-medium text-gray-700 mb-2 block">Parameters</label>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label class="text-xs text-gray-500 mb-1 block">User ID</label>
                  <input
                    v-model="patchConfig.id"
                    type="text"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    placeholder="Enter user ID"
                  />
                </div>
              </div>
            </div>

            <!-- Body -->
            <div>
              <div class="flex items-center justify-between mb-2">
                <label class="text-sm font-medium text-gray-700">Request Body</label>
                <div class="flex space-x-2">
                  <button
                    @click="formatJSON(patchConfig, 'body')"
                    class="text-xs text-blue-600 hover:text-blue-800"
                  >
                    Format JSON
                  </button>
                  <button
                    @click="clearJSON(patchConfig, 'body')"
                    class="text-xs text-gray-600 hover:text-gray-800"
                  >
                    Clear
                  </button>
                </div>
              </div>
              <textarea
                v-model="patchConfig.body"
                rows="6"
                class="w-full px-3 py-2 border border-gray-300 rounded-md font-mono text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                placeholder="Enter request body in JSON format"
              ></textarea>
            </div>
          </div>
        </div>
        
        <ApiResponseCard
          v-if="patchResponse"
          method="PATCH"
          :endpoint="patchEndpoint"
          :status="patchResponse.status?.toString() || '200'"
          :status-text="patchResponse.statusText || 'OK'"
          :response="patchResponse"
        />
      </div>

      <!-- DELETE User -->
      <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase text-white bg-red-500">
                DELETE
              </span>
              <code class="text-sm font-mono text-gray-800">{{ deleteEndpoint }}</code>
            </div>
            <div class="flex space-x-2">
              <button
                @click="deleteConfig.showConfig = !deleteConfig.showConfig"
                class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
              >
                {{ deleteConfig.showConfig ? 'Hide' : 'Show' }} Params
              </button>
              <button
                @click="deleteUser"
                class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition-colors text-sm"
              >
                Send Request
              </button>
            </div>
          </div>

          <!-- Parameters Input -->
          <div v-if="deleteConfig.showConfig" class="space-y-4 border-t pt-4 mt-4">
            <!-- Parameters -->
            <div>
              <label class="text-sm font-medium text-gray-700 mb-2 block">Parameters</label>
              <div class="grid grid-cols-1 gap-4">
                <div>
                  <label class="text-xs text-gray-500 mb-1 block">User ID</label>
                  <input
                    v-model="deleteConfig.id"
                    type="text"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500"
                    placeholder="Enter user ID"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <ApiResponseCard
          v-if="deleteResponse"
          method="DELETE"
          :endpoint="deleteEndpoint"
          :status="deleteResponse.status?.toString() || '200'"
          :status-text="deleteResponse.statusText || 'OK'"
          :response="deleteResponse"
        />
      </div>
    </div>
  </UserLayout>
</template>