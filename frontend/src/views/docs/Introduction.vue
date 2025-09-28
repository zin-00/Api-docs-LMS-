<script setup>
import { ref } from "vue";
import UserLayout from "@/layout/UserLayout.vue";

// Sample data for demonstration
const sampleData = ref({
  users: {
    name: "John Doe",
    email: "john@example.com",
    password: "securepassword123"
  },
  categories: {
    name: "Science Fiction",
    description: "Books exploring imaginative concepts and futuristic settings"
  },
  books: {
    title: "Dune",
    author: "Frank Herbert",
    description: "A epic science fiction novel set in the distant future",
    isbn: "978-0441172719",
    status: "available",
    category_id: 1
  },
  borrow_records: {
    user_id: 1,
    book_id: 1,
    borrow_date: "2024-01-15",
    return_date: "2024-02-15"
  },
  reservations: {
    user_id: 1,
    book_id: 1,
    reservation_date: "2024-01-10"
  }
});
</script>

<template>
  <UserLayout>
    <div class="max-w-6xl mx-auto p-6 space-y-8">
      <!-- Hero Section -->
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Library Management System API</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
          A public RESTful API for managing library operations including book cataloging, 
          user management, borrowing system, and reservation tracking.
        </p>
        <div class="mt-4 inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-medium">
          <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
          </svg>
          Public API - No Authentication Required
        </div>
      </div>

      <!-- System Overview -->
      <div class="bg-white rounded-lg border border-gray-200 p-8 mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
          <div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-4">System Overview</h2>
            <p class="text-gray-600 mb-6">
              This public API provides complete management capabilities for a modern library system. 
              Built with Laravel and Vue.js, it handles user accounts, book inventory, 
              borrowing operations, and reservation systems with robust validation.
            </p>
            
            <div class="space-y-4">
              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full"></div>
                <span class="text-gray-700">Public access - No API keys required</span>
              </div>
              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full"></div>
                <span class="text-gray-700">User registration and management</span>
              </div>
              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full"></div>
                <span class="text-gray-700">Book cataloging with categories</span>
              </div>
              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full"></div>
                <span class="text-gray-700">Borrowing and return tracking</span>
              </div>
              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full"></div>
                <span class="text-gray-700">Book reservation system</span>
              </div>
              <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full"></div>
                <span class="text-gray-700">Real-time book availability status</span>
              </div>
            </div>
          </div>
          
          <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
            <div class="grid grid-cols-2 gap-4">
              <div class="text-center p-4 bg-white rounded-lg border border-gray-200">
                <div class="text-2xl font-bold text-blue-600">5</div>
                <div class="text-sm text-gray-600">Entities</div>
              </div>
              <div class="text-center p-4 bg-white rounded-lg border border-gray-200">
                <div class="text-2xl font-bold text-green-600">25+</div>
                <div class="text-sm text-gray-600">API Endpoints</div>
              </div>
              <div class="text-center p-4 bg-white rounded-lg border border-gray-200">
                <div class="text-2xl font-bold text-purple-600">Public</div>
                <div class="text-sm text-gray-600">Access</div>
              </div>
              <div class="text-center p-4 bg-white rounded-lg border border-gray-200">
                <div class="text-2xl font-bold text-orange-600">JSON</div>
                <div class="text-sm text-gray-600">Response Format</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Start -->
      <div class="bg-green-50 border border-green-200 rounded-lg p-6 mb-8">
        <div class="flex items-start space-x-4">
          <div class="flex-shrink-0">
            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <div>
            <h3 class="text-lg font-medium text-green-900 mb-2">Quick Start</h3>
            <p class="text-green-700 mb-3">
              This API is completely public and requires no authentication. You can start making requests immediately.
            </p>
            <div class="bg-green-100 rounded-lg p-4">
              <code class="text-sm text-green-800 font-mono">
                // Example: Fetch all books<br>
                fetch('http://localhost:8000/api/books')<br>
                  .then(response => response.json())<br>
                  .then(data => console.log(data));
              </code>
            </div>
          </div>
        </div>
      </div>

      <!-- Database Schema -->
      <div class="bg-white rounded-lg border border-gray-200 p-8 mb-8">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">Database Schema</h2>
        
        <div class="space-y-6">
          <!-- Users Table -->
          <div class="border border-gray-200 rounded-lg overflow-hidden">
            <div class="bg-blue-50 px-4 py-3 border-b border-gray-200">
              <h3 class="font-semibold text-blue-900 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                </svg>
                users Table
              </h3>
            </div>
            <div class="p-4">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Field</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Type</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Description</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <tr><td class="px-4 py-2">id</td><td class="px-4 py-2">BigInteger</td><td class="px-4 py-2">Primary key</td></tr>
                  <tr><td class="px-4 py-2">name</td><td class="px-4 py-2">String</td><td class="px-4 py-2">User's full name</td></tr>
                  <tr><td class="px-4 py-2">email</td><td class="px-4 py-2">String</td><td class="px-4 py-2">Unique email address</td></tr>
                  <tr><td class="px-4 py-2">password</td><td class="px-4 py-2">String</td><td class="px-4 py-2">Hashed password</td></tr>
                  <tr><td class="px-4 py-2">timestamps</td><td class="px-4 py-2">DateTime</td><td class="px-4 py-2">Created/updated dates</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Categories Table -->
          <div class="border border-gray-200 rounded-lg overflow-hidden">
            <div class="bg-green-50 px-4 py-3 border-b border-gray-200">
              <h3 class="font-semibold text-green-900 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                </svg>
                categories Table
              </h3>
            </div>
            <div class="p-4">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Field</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Type</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Description</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <tr><td class="px-4 py-2">id</td><td class="px-4 py-2">BigInteger</td><td class="px-4 py-2">Primary key</td></tr>
                  <tr><td class="px-4 py-2">name</td><td class="px-4 py-2">String</td><td class="px-4 py-2">Category name</td></tr>
                  <tr><td class="px-4 py-2">description</td><td class="px-4 py-2">Text</td><td class="px-4 py-2">Category description</td></tr>
                  <tr><td class="px-4 py-2">timestamps</td><td class="px-4 py-2">DateTime</td><td class="px-4 py-2">Created/updated dates</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Books Table -->
          <div class="border border-gray-200 rounded-lg overflow-hidden">
            <div class="bg-purple-50 px-4 py-3 border-b border-gray-200">
              <h3 class="font-semibold text-purple-900 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                </svg>
                books Table
              </h3>
            </div>
            <div class="p-4">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Field</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Type</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Description</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <tr><td class="px-4 py-2">id</td><td class="px-4 py-2">BigInteger</td><td class="px-4 py-2">Primary key</td></tr>
                  <tr><td class="px-4 py-2">title</td><td class="px-4 py-2">String</td><td class="px-4 py-2">Book title</td></tr>
                  <tr><td class="px-4 py-2">author</td><td class="px-4 py-2">String</td><td class="px-4 py-2">Book author</td></tr>
                  <tr><td class="px-4 py-2">description</td><td class="px-4 py-2">Text</td><td class="px-4 py-2">Book description</td></tr>
                  <tr><td class="px-4 py-2">isbn</td><td class="px-4 py-2">String</td><td class="px-4 py-2">International Standard Book Number</td></tr>
                  <tr><td class="px-4 py-2">status</td><td class="px-4 py-2">Enum</td><td class="px-4 py-2">available, borrowed, or lost</td></tr>
                  <tr><td class="px-4 py-2">category_id</td><td class="px-4 py-2">Foreign Key</td><td class="px-4 py-2">References categories.id</td></tr>
                  <tr><td class="px-4 py-2">timestamps</td><td class="px-4 py-2">DateTime</td><td class="px-4 py-2">Created/updated dates</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Borrow Records Table -->
          <div class="border border-gray-200 rounded-lg overflow-hidden">
            <div class="bg-orange-50 px-4 py-3 border-b border-gray-200">
              <h3 class="font-semibold text-orange-900 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
                borrow_records Table
              </h3>
            </div>
            <div class="p-4">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Field</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Type</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Description</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <tr><td class="px-4 py-2">id</td><td class="px-4 py-2">BigInteger</td><td class="px-4 py-2">Primary key</td></tr>
                  <tr><td class="px-4 py-2">user_id</td><td class="px-4 py-2">Foreign Key</td><td class="px-4 py-2">References users.id</td></tr>
                  <tr><td class="px-4 py-2">book_id</td><td class="px-4 py-2">Foreign Key</td><td class="px-4 py-2">References books.id</td></tr>
                  <tr><td class="px-4 py-2">borrow_date</td><td class="px-4 py-2">Date</td><td class="px-4 py-2">Date book was borrowed</td></tr>
                  <tr><td class="px-4 py-2">return_date</td><td class="px-4 py-2">Date</td><td class="px-4 py-2">Expected return date</td></tr>
                  <tr><td class="px-4 py-2">timestamps</td><td class="px-4 py-2">DateTime</td><td class="px-4 py-2">Created/updated dates</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Reservations Table -->
          <div class="border border-gray-200 rounded-lg overflow-hidden">
            <div class="bg-red-50 px-4 py-3 border-b border-gray-200">
              <h3 class="font-semibold text-red-900 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                reservations Table
              </h3>
            </div>
            <div class="p-4">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Field</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Type</th>
                    <th class="px-4 py-2 text-left font-medium text-gray-700">Description</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                  <tr><td class="px-4 py-2">id</td><td class="px-4 py-2">BigInteger</td><td class="px-4 py-2">Primary key</td></tr>
                  <tr><td class="px-4 py-2">user_id</td><td class="px-4 py-2">Foreign Key</td><td class="px-4 py-2">References users.id</td></tr>
                  <tr><td class="px-4 py-2">book_id</td><td class="px-4 py-2">Foreign Key</td><td class="px-4 py-2">References books.id</td></tr>
                  <tr><td class="px-4 py-2">reservation_date</td><td class="px-4 py-2">Date</td><td class="px-4 py-2">Date reservation was made</td></tr>
                  <tr><td class="px-4 py-2">timestamps</td><td class="px-4 py-2">DateTime</td><td class="px-4 py-2">Created/updated dates</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- API Base Information -->
      <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
        <div class="flex items-start space-x-4">
          <div class="flex-shrink-0">
            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="flex-1">
            <h3 class="text-lg font-medium text-blue-900 mb-2">API Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
              <div>
                <span class="font-medium text-blue-800">Base URL:</span>
                <code class="ml-2 text-blue-700 bg-blue-100 px-2 py-1 rounded">http://localhost:8000/api</code>
              </div>
              <div>
                <span class="font-medium text-blue-800">Authentication:</span>
                <span class="ml-2 text-blue-700">None (Public API)</span>
              </div>
              <div>
                <span class="font-medium text-blue-800">Response Format:</span>
                <span class="ml-2 text-blue-700">JSON</span>
              </div>
              <div>
                <span class="font-medium text-blue-800">HTTP Methods:</span>
                <span class="ml-2 text-blue-700">GET, POST, PUT, PATCH, DELETE</span>
              </div>
            </div>
            <div class="mt-3 p-3 bg-blue-100 rounded-lg">
              <p class="text-blue-700 text-sm">
                <strong>Note:</strong> This is a public API for demonstration purposes. 
                In a production environment, consider implementing proper authentication 
                and authorization mechanisms.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </UserLayout>
</template>