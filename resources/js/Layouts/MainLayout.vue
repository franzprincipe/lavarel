<script setup>
import { Link } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import AOS from 'aos';
import 'aos/dist/aos.css';

onMounted(() => {
    AOS.init({
        duration: 800,
        once: true,
    });
});
</script>

<template>
  <div class="flex flex-col min-h-screen bg-gray-100 dark:bg-gray-900 font-sans antialiased">
    <!-- Navbar -->
    <header class="bg-white dark:bg-gray-800/50 backdrop-blur-md shadow-md sticky top-0 z-50">
      <nav class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
          <div class="text-2xl font-extrabold text-gray-900 dark:text-white">
            <Link href="/">Franz Principe</Link>
          </div>
          <div class="hidden md:flex items-center space-x-8">
            <Link href="/" class="text-gray-600 hover:text-indigo-700 dark:text-gray-300 dark:hover:text-indigo-400">Home</Link>
            <Link href="/products" class="text-gray-600 hover:text-indigo-700 dark:text-gray-300 dark:hover:text-indigo-400">Services</Link>
            <Link href="/about" class="text-gray-600 hover:text-indigo-700 dark:text-gray-300 dark:hover:text-indigo-400">About Me</Link>
            <Link href="/contact" class="text-gray-600 hover:text-indigo-700 dark:text-gray-300 dark:hover:text-indigo-400">Contact</Link>
          </div>
        </div>
      </nav>
    </header>

    <!-- Page Content -->
    <main class="flex-grow">
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
      <div class="container mx-auto px-6 text-center">
        <p>&copy; 2025 Franz Principe. San Pedro, Laguna, Philippines.</p>
      </div>
    </footer>
  </div>
</template>

<style scoped>
/* You can add component-specific styles here if needed */
</style>
