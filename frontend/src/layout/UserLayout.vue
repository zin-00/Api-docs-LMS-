<script setup>
import SideBar from "@/components/sidebar/SideBar.vue";

const links = [
  { label: "Introduction", to: "/introduction" },
  {
    label: "Users",
    children: [
      { label: 'Overview', to: '/overview'},
      { label: "GET All Users",     to: "/get-users" },
      { label: "GET Single User",   to: "/get-user" },
      { label: "POST New User",     to: "/create-user" },
      { label: "PUT Update User",   to: "/update-user-full" },
      { label: "PATCH Update User", to: "/update-user-partial" },
      { label: "DELETE User",       to: "/delete-user" },
    ],
  },
  {
    label: "Books",
    children: [
      { label: 'Overview'},
      { label: "GET All Books", to: "/get-books" },
      { label: "GET Single Book", to: "/get-book" },     
      { label: "POST Create New Book",   to: "/create-book" },
      { label: "UPDATE Book",    to: "/update-book" },
      { label: "PATCH Book",     to: "/patch-book" },
      { label: "Delete",    to: "/delete-book" },
    ],
  },
  {
    label: 'Categories',
    children: [
        { label: 'Overview'},
        { label: "GET All Categories", to: "/get-categories" },
        { label: "GET Single Category", to: "/get-category" },
        { label: "POST Create New Category", to: "/create-category" },
        { label: "UPDATE Category", to: "/update-category" },
        { label: "PATCH Category", to: "/patch-category" },
        { label: "DELETE Category", to: "/delete-category" },
    ]
  },
  {
    label: 'Borrow Records',
    children: [
        { label: 'Overview'},
        { label: "GET All Borrow Records", to: "/get-borrow-records" },
        { label: "GET Single Borrow Record", to: "/get-borrow-record" },
        { label: "POST Create New Borrow Record", to: "create-borrow-record" },
        { label: "UPDATE Borrow Record", to: "/update-borrow-record" },
        { label: "PATCH Borrow Record", to: "/patch-borrow-record" },
        { label: "DELETE Borrow Record", to: "/delete-borrow-record" },
    ]
  },
  {
    label: 'Reservations',
    children: [
        { label: 'Overview'},
        { label: "GET All Reservations", to: "/get-reservations" },
        { label: "GET Single Reservation", to: "/get-reservation" },
        { label: "POST Create New Reservation", to: "/create-reservation" },
        { label: "UPDATE Reservation", to: "/update-reservation" },
        { label: "PATCH Reservation", to: "/patch-reservation" },
        { label: "DELETE Reservation", to: "/delete-reservation" },
    ]
  }
];


</script>

<template>
  <div class="min-h-screen bg-gray-100 flex">
    <!-- Sidebar (fixed width: 288px / 18rem) -->
    <div class="w-72 fixed top-0 left-0 h-screen z-40">
      <SideBar :links="links" />
    </div>

    <!-- Main Content (shifted with margin-left to match sidebar width) -->
    <div class="flex-1 ml-72 transition-all duration-300 ease-in-out min-h-screen">
      <header class="bg-white shadow sticky top-0 z-30" v-if="$slots.header">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <slot name="header" />
        </div>
      </header>

      <main class="relative">
        <slot />
      </main>
    </div>
  </div>
</template>