<script setup>
import { ref, watch, onMounted } from "vue";
import { RouterLink, useRoute } from "vue-router";

const props = defineProps({
  links: {
    type: Array,
    required: true,
    default: () => [],
  },
});

const route = useRoute();

// Keep track of open submenus
const openSubmenus = ref({});

// Toggle submenu manually
const toggleSubmenu = (key) => {
  openSubmenus.value[key] = !openSubmenus.value[key];
};

// Auto-open submenu if active route is inside it
onMounted(() => {
  props.links.forEach((link, index) => {
    if (link.children?.some((child) => child.to === route.path)) {
      openSubmenus.value[index] = true;
    }
  });
});

// Update submenu state when route changes
watch(
  () => route.path,
  (newPath) => {
    props.links.forEach((link, index) => {
      if (link.children?.some((child) => child.to === newPath)) {
        openSubmenus.value[index] = true;
      }
    });
  }
);
</script>

<template>
  <div class="h-screen bg-gray-50 border-r border-gray-300 w-72 flex flex-col fixed">
    <!-- Header -->
    <div class="px-6 py-4 bg-white border-b border-gray-300">
      <h1 class="text-xl font-semibold text-gray-800">Docs</h1>
    </div>

    <!-- Nav Links -->
    <div class="flex-1 overflow-y-auto p-4">
      <nav class="space-y-2">
        <div v-for="(link, index) in links" :key="index">
          <!-- Parent Link with Submenu -->
          <div v-if="link.children">
            <button
              class="flex items-center justify-between w-full px-4 py-3 text-left text-gray-700 hover:bg-white hover:shadow-sm rounded-lg text-sm font-medium transition-colors duration-150"
              @click="toggleSubmenu(index)"
              :aria-expanded="openSubmenus[index]"
              role="button"
            >
              <span>{{ link.label }}</span>
              <svg
                class="w-4 h-4 text-gray-500 transition-transform duration-200"
                :class="{ 'rotate-180': openSubmenus[index] }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>

            <!-- Submenu -->
            <div
              v-if="openSubmenus[index]"
              class="ml-6 mt-2 space-y-1 border-l-2 border-gray-200 pl-4"
            >
              <RouterLink
                v-for="(child, cIndex) in link.children"
                :key="cIndex"
                :to="child.to"
                class="block px-3 py-2 text-sm rounded-md transition-colors duration-150"
                :class="[
                  route.path === child.to
                    ? 'text-blue-600 font-semibold bg-white shadow-sm'
                    : 'text-gray-600 hover:text-gray-800 hover:bg-white',
                ]"
              >
                {{ child.label }}
              </RouterLink>
            </div>
          </div>

          <!-- Regular Link -->
          <RouterLink
            v-else
            :to="link.to"
            class="block px-4 py-3 text-sm font-medium rounded-lg transition-colors duration-150"
            :class="[
              route.path === link.to
                ? 'bg-white shadow-sm text-blue-600'
                : 'text-gray-700 hover:bg-white hover:shadow-sm hover:text-gray-800',
            ]"
          >
            {{ link.label }}
          </RouterLink>
        </div>
      </nav>
    </div>
  </div>
</template>
