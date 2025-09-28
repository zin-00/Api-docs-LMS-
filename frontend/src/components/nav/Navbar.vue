<script setup>
import { ref } from 'vue'
import { motion } from 'motion-v'

// Props
const props = defineProps({
  navLinks: {
    type: Array,
    default: () => [
      { name: 'Home', href: '#home', active: true },
      { name: 'About', href: '#about', active: false },
      { name: 'Services', href: '#services', active: false },
      { name: 'Contact', href: '#contact', active: false }
    ]
  },
  brandName: { type: String, default: 'Brand' },
  transparent: { type: Boolean, default: false },
  sticky: { type: Boolean, default: true },
  hoverColor: { type: String, default: '#3b82f6' },
  showCTA: { type: Boolean, default: true },
  ctaText: { type: String, default: 'Get Started' }
})

const emit = defineEmits(['brand-click', 'link-click', 'cta-click'])
const mobileMenuOpen = ref(false)

// Methods
const toggleMobileMenu = () => (mobileMenuOpen.value = !mobileMenuOpen.value)
const handleBrandClick = (e) => emit('brand-click', e)
const handleLinkClick = (link, e) => {
  emit('link-click', link, e)
  mobileMenuOpen.value = false
}
const handleCTAClick = (e) => {
  emit('cta-click', e)
  mobileMenuOpen.value = false
}
</script>

<template>
  <!-- Navbar wrapper -->
  <motion.nav
    :class="[
      'w-full z-50 transition-colors duration-300',
      sticky ? 'fixed top-0' : 'relative',
      transparent ? 'bg-transparent' : 'bg-white text-gray-700 shadow-md'
    ]"
    :initial="{ y: -100, opacity: 0 }"
    :animate="{ y: 0, opacity: 1 }"
    :transition="{ duration: 0.6, ease: 'easeOut' }"
  >
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
      <!-- Brand -->
      <motion.div
        class="text-2xl font-bold font-mono cursor-pointer"
        :whileHover="{ scale: 1.05 }"
        @click="handleBrandClick"
      >
        {{ brandName }}
      </motion.div>

      <!-- Desktop links -->
      <div class="hidden md:flex space-x-8 font-mono">
        <motion.a
          v-for="(link, i) in navLinks"
          :key="link.name"
          :href="link.href"
          class="relative hover:opacity-80"
          :class="{ 'font-semibold underline underline-offset-4': link.active }"
          :whileHover="{ scale: 1.05, color: hoverColor }"
          :whileTap="{ scale: 0.95 }"
          @click="handleLinkClick(link, $event)"
        >
          {{ link.name }}
        </motion.a>
      </div>

      <!-- Desktop CTA -->
      <motion.button
        v-if="showCTA"
        class="hidden md:block px-5 py-2 bg-white text-amber-500 rounded-lg shadow hover:bg-gray-100 font-mono"
        :whileHover="{ scale: 1.05 }"
        :whileTap="{ scale: 0.95 }"
        @click="handleCTAClick"
      >
        {{ ctaText }}
      </motion.button>

      <!-- Mobile toggle -->
      <motion.button
        class="md:hidden flex flex-col justify-center items-center w-8 h-8 space-y-1.5"
        :whileTap="{ scale: 0.9 }"
        @click="toggleMobileMenu"
        aria-label="Toggle menu"
      >
        <motion.span
          class="block w-6 h-0.5 bg-white rounded"
          :animate="mobileMenuOpen ? { rotate: 45, y: 6 } : { rotate: 0, y: 0 }"
        />
        <motion.span
          class="block w-6 h-0.5 bg-white rounded"
          :animate="mobileMenuOpen ? { opacity: 0 } : { opacity: 1 }"
        />
        <motion.span
          class="block w-6 h-0.5 bg-white rounded"
          :animate="mobileMenuOpen ? { rotate: -45, y: -6 } : { rotate: 0, y: 0 }"
        />
      </motion.button>
    </div>

    <!-- Mobile menu -->
    <motion.div
      v-if="mobileMenuOpen"
      class="md:hidden bg-amber-500 text-white flex flex-col space-y-4 px-6 py-4"
      :initial="{ height: 0, opacity: 0 }"
      :animate="{ height: 'auto', opacity: 1 }"
      :exit="{ height: 0, opacity: 0 }"
    >
      <a
        v-for="link in navLinks"
        :key="link.name"
        :href="link.href"
        class="block font-mono hover:opacity-80"
        :class="{ 'font-semibold underline underline-offset-4': link.active }"
        @click="handleLinkClick(link, $event)"
      >
        {{ link.name }}
      </a>

      <motion.button
        v-if="showCTA"
        class="w-full px-5 py-2 bg-white text-amber-500 rounded-lg font-mono"
        :whileTap="{ scale: 0.95 }"
        @click="handleCTAClick"
      >
        {{ ctaText }}
      </motion.button>
    </motion.div>
  </motion.nav>
</template>
