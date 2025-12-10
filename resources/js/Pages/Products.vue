<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const services = [
  {
    title: 'Starter Web Package',
    price: '₱15,000',
    description: 'A professional landing page with contact forms and basic on-page SEO to get your business online quickly.',
    image: 'https://placehold.co/400x250/e0e7ff/3730a3?text=Starter&font=lato'
  },
  {
    title: 'Business Bundle',
    price: '₱45,000',
    description: 'A multi-page website with a content management system (CMS) for easy updates and blog management.',
    image: 'https://placehold.co/400x250/c7d2fe/3730a3?text=Business&font=lato'
  },
  {
    title: 'Custom Web App',
    price: '₱80,000+',
    description: 'A complete, tailor-made Laravel-based system to automate your business processes and workflows.',
    image: 'https://placehold.co/400x250/a5b4fc/3730a3?text=Custom&font=lato'
  }
];
</script>

<template>
  <Head title="Services" />
  <MainLayout>
    <div class="bg-gray-50 dark:bg-gray-900 py-24 sm:py-32">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
          <h1 class="text-4xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-5xl">Professional Web Services</h1>
          <p class="text-gray-600 dark:text-gray-300 mt-4 text-lg">Solutions tailored for local businesses in the Philippines.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div
            v-for="(service, index) in services"
            :key="service.title"
            class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden flex flex-col transition-transform duration-300 hover:-translate-y-2"
            data-aos="fade-up"
            :data-aos-delay="100 * (index + 1)"
          >
            <img :src="service.image" :alt="service.title" class="w-full h-48 object-cover">
            <div class="p-8 flex flex-col flex-grow">
              <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ service.title }}</h2>
              <p class="text-4xl font-extrabold text-indigo-700 dark:text-indigo-400 my-4">{{ service.price }}</p>
              <p class="text-gray-600 dark:text-gray-300 flex-grow">{{ service.description }}</p>
              <div class="mt-8">
                <Link href="/contact" class="w-full text-center inline-block bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-800 transition-colors">
                  Get Quote
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>
