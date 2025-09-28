<script setup>
import { ref, onMounted, computed } from 'vue'
import { motion } from "motion-v"
import router from '@/router'

// Reactive state
const isLoading = ref(false)
const progress = ref(0)
const showRipple = ref(false)
const loadingTexts = [
  'Initializing API Documentation...',
  'Loading Components...',
  'Preparing Interface...',
  'Almost Ready...',
  'Redirecting...'
]
const currentTextIndex = ref(0)

// Computed
const loadingText = computed(() => loadingTexts[currentTextIndex.value])

// Generate random background boxes
const backgroundBoxes = ref([])

const generateBoxes = () => {
  const boxes = []
  for (let i = 0; i < 25; i++) {
    const size = Math.random() * 40 + 20 // 20-60px
    const duration = Math.random() * 20 + 15 // 15-35 seconds
    const delay = Math.random() * 5 // 0-5 second delay
    
    boxes.push({
      size,
      x: Math.random() * 100, // 0-100%
      y: Math.random() * 100, // 0-100%
      initialX: -100,
      initialY: Math.random() * 100,
      animateX: window.innerWidth + 100,
      animateY: Math.random() * window.innerHeight,
      rotate: Math.random() * 360,
      duration,
      delay
    })
  }
  
  // Add some boxes that move vertically
  for (let i = 0; i < 15; i++) {
    const size = Math.random() * 30 + 15
    const duration = Math.random() * 25 + 20
    const delay = Math.random() * 3
    
    boxes.push({
      size,
      x: Math.random() * 100,
      y: Math.random() * 100,
      initialX: Math.random() * window.innerWidth,
      initialY: -100,
      animateX: Math.random() * window.innerWidth,
      animateY: window.innerHeight + 100,
      rotate: Math.random() * 180,
      duration,
      delay
    })
  }
  
  // Add diagonal moving boxes
  for (let i = 0; i < 10; i++) {
    const size = Math.random() * 50 + 25
    const duration = Math.random() * 30 + 20
    const delay = Math.random() * 4
    
    boxes.push({
      size,
      x: Math.random() * 100,
      y: Math.random() * 100,
      initialX: -100,
      initialY: -100,
      animateX: window.innerWidth + 100,
      animateY: window.innerHeight + 100,
      rotate: Math.random() * 360,
      duration,
      delay
    })
  }
  
  backgroundBoxes.value = boxes
}

// Handle button click
const handleGetStarted = async () => {
  // Show ripple effect
  showRipple.value = true
  setTimeout(() => showRipple.value = false, 600)
  
  // Start loading
  isLoading.value = true
  progress.value = 0
  currentTextIndex.value = 0
  
  // Animate progress and text changes
  const progressInterval = setInterval(() => {
    progress.value += 2
    
    // Change text based on progress
    if (progress.value >= 20 && currentTextIndex.value === 0) {
      currentTextIndex.value = 1
    } else if (progress.value >= 40 && currentTextIndex.value === 1) {
      currentTextIndex.value = 2
    } else if (progress.value >= 70 && currentTextIndex.value === 2) {
      currentTextIndex.value = 3
    } else if (progress.value >= 90 && currentTextIndex.value === 3) {
      currentTextIndex.value = 4
    }
    
    if (progress.value >= 100) {
      clearInterval(progressInterval)
      
      // Simulate redirect to API docs
      setTimeout(() => {
        router.push('/introduction')
        isLoading.value = false
        progress.value = 0
        currentTextIndex.value = 0
      }, 500)
    }
  }, 100)
}

// Initialize boxes on mount
onMounted(() => {
  generateBoxes()
  
  // Regenerate boxes when window resizes
  window.addEventListener('resize', generateBoxes)
})
</script>
<template>
  <motion.div class="min-h-screen flex flex-col bg-white overflow-hidden relative">
    <!-- Animated Background Boxes -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
      <motion.div
        v-for="(box, index) in backgroundBoxes"
        :key="`box-${index}`"
        class="absolute bg-black opacity-10"
        :style="{
          width: `${box.size}px`,
          height: `${box.size}px`,
          left: `${box.x}%`,
          top: `${box.y}%`,
        }"
        :initial="{ 
          x: box.initialX, 
          y: box.initialY, 
          rotate: 0,
          opacity: 0 
        }"
        :animate="{ 
          x: box.animateX, 
          y: box.animateY, 
          rotate: box.rotate,
          opacity: [0, 0.15, 0.05, 0.2, 0.08]
        }"
        :transition="{ 
          duration: box.duration, 
          repeat: Infinity, 
          ease: 'linear',
          delay: box.delay
        }"
      />
    </div>

    <!-- Main Content -->
    <motion.div
      class="flex flex-1 justify-center items-center relative z-10"
      :initial="{ opacity: 0, y: 20 }"
      :animate="{ opacity: 1, y: 0 }"
      :transition="{ duration: 0.5, delay: 0.2 }"
    >
      <!-- Loading Overlay -->
      <motion.div
        v-if="isLoading"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        :initial="{ opacity: 0 }"
        :animate="{ opacity: 1 }"
        :transition="{ duration: 0.3 }"
      >
        <motion.div
          class="bg-white p-8 rounded-xl shadow-2xl text-center"
          :initial="{ scale: 0.8, opacity: 0 }"
          :animate="{ scale: 1, opacity: 1 }"
          :transition="{ duration: 0.4 }"
        >
          <!-- Loading Animation -->
          <motion.div
            class="w-16 h-16 border-4 border-gray-200 border-t-black rounded-full mx-auto mb-4"
            :animate="{ rotate: 360 }"
            :transition="{ duration: 1, repeat: Infinity, ease: 'linear' }"
          />
          
          <!-- Loading Text Animation -->
          <motion.h2
            class="text-xl font-semibold text-gray-800 mb-2"
            :initial="{ opacity: 0, y: 10 }"
            :animate="{ opacity: 1, y: 0 }"
            :transition="{ duration: 0.5, delay: 0.2 }"
          >
            {{ loadingText }}
          </motion.h2>
          
          <!-- Progress Bar -->
          <div class="w-64 h-2 bg-gray-200 rounded-full overflow-hidden">
            <motion.div
              class="h-full bg-black rounded-full"
              :initial="{ width: '0%' }"
              :animate="{ width: '100%' }"
              :transition="{ duration: 5, ease: 'easeInOut' }"
            />
          </div>
          
          <!-- Progress Text -->
          <motion.p
            class="text-sm text-gray-600 mt-2"
            :animate="{ opacity: [0.5, 1, 0.5] }"
            :transition="{ duration: 1.5, repeat: Infinity }"
          >
            {{ Math.round(progress) }}% Complete
          </motion.p>
        </motion.div>
      </motion.div>

      <!-- Get Started Button -->
      <motion.button
        v-if="!isLoading"
        :whileHover="{ 
          scale: 1.1,
          boxShadow: '0 20px 40px rgba(0,0,0,0.3)',
          y: -5
        }"
        :whileTap="{ scale: 0.9 }"
        class="p-5 bg-gray-800 rounded-lg text-white font-mono relative overflow-hidden group"
        @click="handleGetStarted"
      >
        <!-- Button Background Animation -->
        <motion.div
          class="absolute inset-0 bg-gradient-to-r from-gray-900 to-black"
          :initial="{ x: '-100%' }"
          :whileHover="{ x: '0%' }"
          :transition="{ duration: 0.3 }"
        />
        
        <!-- Button Text -->
        <span class="relative z-10 flex items-center space-x-2">
          <span>Get Started</span>
          <motion.svg
            class="w-5 h-5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            :animate="{ x: [0, 5, 0] }"
            :transition="{ duration: 1.5, repeat: Infinity }"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
          </motion.svg>
        </span>
        
        <!-- Button Ripple Effect -->
        <motion.div
          v-if="showRipple"
          class="absolute inset-0 rounded-lg"
          :initial="{ scale: 0, opacity: 1 }"
          :animate="{ scale: 2, opacity: 0 }"
          :transition="{ duration: 0.6 }"
          style="background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%)"
        />
      </motion.button>
    </motion.div>
  </motion.div>
</template>

<style scoped>
.group:hover .group-hover\:translate-x-1 {
  transform: translateX(0.25rem);
}
</style>