<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = ref({
  name: '',
  email: '',
  message: '',
});

const handleSubmit = () => {
  alert('Message Sent!\n\n(This is a mock submission as per instructions).\n\nData:\n' + JSON.stringify(form.value, null, 2));
  form.value = {
    name: '',
    email: '',
    message: '',
  };
};
</script>

<template>
  <Head title="Contact Me" />
  <MainLayout>
    <div class="py-24 sm:py-32 bg-gray-50 dark:bg-gray-900">
      <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
          <div class="text-center mb-16" data-aos="fade-up">
            <h1 class="text-4xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-5xl">Get In Touch</h1>
            <p class="text-gray-600 dark:text-gray-300 mt-4 text-lg">I'm available for freelance projects. Let's build something amazing together.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="space-y-6 bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg" data-aos="fade-up">
              <div>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white">Contact Information</h3>
                <p class="text-gray-600 dark:text-gray-300">Fill up the form and I will get back to you within 24 hours.</p>
              </div>
              <div class="flex items-center space-x-4">
                <span class="text-indigo-700 dark:text-indigo-400">
                  <!-- Heroicon: Mail -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                </span>
                <a href="mailto:fjprincipe26@gmail.com" class="text-gray-700 dark:text-gray-300 hover:text-indigo-700 dark:hover:text-indigo-400">fjprincipe26@gmail.com</a>
              </div>
              <div class="flex items-center space-x-4">
                <span class="text-indigo-700 dark:text-indigo-400">
                  <!-- Heroicon: Location Marker -->
                   <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </span>
                <span class="text-gray-700 dark:text-gray-300">San Pedro, Laguna, Philippines</span>
              </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg" data-aos="fade-up" data-aos-delay="100">
              <form @submit.prevent="handleSubmit">
                <div class="mb-4">
                  <label for="name" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Name</label>
                  <input type="text" id="name" v-model="form.name" class="w-full px-3 py-2 border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-700" required>
                </div>
                <div class="mb-4">
                  <label for="email" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Email</label>
                  <input type="email" id="email" v-model="form.email" class="w-full px-3 py-2 border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-700" required>
                </div>
                <div class="mb-4">
                  <label for="message" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Message</label>
                  <textarea id="message" v-model="form.message" rows="5" class="w-full px-3 py-2 border dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-700" required></textarea>
                </div>
                <div>
                  <button type="submit" class="w-full bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-800 transition-colors">
                    Send Message
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>
