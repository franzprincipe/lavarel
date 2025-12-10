<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Welcome" />
  <MainLayout>
    <!-- Hero Section -->
    <section class="bg-gray-50 dark:bg-gray-800">
      <div class="container mx-auto px-6 py-24 sm:py-32">
        <div class="grid grid-cols-1 items-center gap-y-16 gap-x-8 lg:grid-cols-2">
          <div class="text-left" data-aos="fade-right">
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-5xl md:text-6xl">
              Your Partner for <span class="text-indigo-700 dark:text-indigo-400">Digital Growth</span> in Laguna
            </h1>
            <p class="mt-6 text-lg leading-8 text-gray-600 dark:text-gray-300">
              Specializing in custom web development and robust software solutions to help your business thrive in the modern digital landscape.
            </p>
            <div class="mt-10">
              <Link href="/products" class="inline-block bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg hover:bg-indigo-800 transition-colors duration-300">
                View My Services
              </Link>
            </div>
          </div>
          <div class="flex justify-center lg:justify-end" data-aos="fade-left">
            <img src="https://placehold.co/500x500/e0e7ff/3730a3?text=FP%5CnDigital+Solutions&font=lato" alt="Digital Solutions" class="rounded-lg shadow-xl object-cover">
          </div>
        </div>
      </div>
    </section>

    <!-- Why Work With Me Section -->
    <section class="py-20 bg-white dark:bg-gray-900">
      <div class="container mx-auto px-6">
        <div class="text-center mb-12" data-aos="fade-up">
          <h2 class="text-3xl font-bold text-gray-800 dark:text-white">Why Work With Me?</h2>
          <p class="text-gray-600 dark:text-gray-300">Direct collaboration with an experienced freelance developer.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
          <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg" data-aos="fade-up" data-aos-delay="100">
            <h3 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Personalized Attention</h3>
            <p class="text-gray-600 dark:text-gray-300">You'll work directly with me. I will be your single point of contact, ensuring clear communication and a deep understanding of your project needs.</p>
          </div>
          <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg" data-aos="fade-up" data-aos-delay="200">
            <h3 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Cost-Effective Solutions</h3>
            <p class="text-gray-600 dark:text-gray-300">Without the overhead of a large agency, I can provide top-tier development services at a more affordable price point for local businesses.</p>
          </div>
          <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg" data-aos="fade-up" data-aos-delay="300">
            <h3 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">Fast Turnaround</h3>
            <p class="text-gray-600 dark:text-gray-300">My streamlined process and dedicated focus mean your project gets completed faster, allowing you to launch your digital presence sooner.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Call to Action Section -->
    <section class="bg-indigo-900 text-white" data-aos="fade-up">
      <div class="container mx-auto px-6 py-16 text-center">
        <h2 class="text-3xl font-bold">Helping Local Businesses in San Pedro Thrive Online</h2>
        <p class="mt-4">Ready to take your business to the next level? Get a free, no-obligation quote today.</p>
        <div class="mt-8">
          <Link href="/contact" class="inline-block bg-white text-indigo-900 font-bold py-3 px-8 rounded-lg hover:bg-gray-200 transition-colors">
            Get a Free Quote
          </Link>
        </div>
      </div>
    </section>

  </MainLayout>
</template>
