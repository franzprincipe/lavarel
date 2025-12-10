<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head } from '@inertiajs/vue3';

const skills = ['Laravel', 'Vue.js', 'PHP', 'MySQL', 'Tailwind CSS', 'Inertia.js'];
</script>

<template>
  <Head title="About Me" />
  <MainLayout>
    <div class="bg-white dark:bg-gray-900 py-24 sm:py-32">
      <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 items-start gap-y-16 gap-x-12 lg:grid-cols-3">
          <div class="lg:col-span-1 text-center lg:text-left" data-aos="fade-right">
            <img class="inline-block h-64 w-64 rounded-full shadow-xl object-cover" src="https://placehold.co/400x400/e0e7ff/3730a3?text=FP&font=lato" alt="Franz Principe">
            <h1 class="mt-6 text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
              Franz Principe
            </h1>
            <p class="mt-2 text-lg leading-8 text-indigo-700 dark:text-indigo-400">
              Full-Stack Developer
            </p>
          </div>
          <div class="lg:col-span-2" data-aos="fade-left" data-aos-delay="100">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white mb-6 text-center lg:text-left">About Me</h2>
            <div class="text-lg text-gray-700 dark:text-gray-300 space-y-6">
              <p>
                I am a Full-Stack Developer from San Pedro, Laguna, dedicated to building affordable and robust software solutions for Philippine businesses.
              </p>
              <p>
                My passion lies in using modern technologies to solve real-world problems. I specialize in building robust web applications using Laravel and Vue to help businesses grow and streamline their operations.
              </p>
            </div>
            <div class="mt-12">
              <h3 class="text-2xl font-bold text-center lg:text-left text-gray-800 dark:text-white mb-6">My Tech Stack</h3>
              <div class="flex flex-wrap justify-center lg:justify-start gap-3">
                <span
                  v-for="(skill, index) in skills"
                  :key="skill"
                  class="bg-indigo-100 text-indigo-800 text-sm font-semibold px-4 py-2 rounded-full"
                  data-aos="fade-up"
                  :data-aos-delay="50 * index"
                >
                  {{ skill }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>
