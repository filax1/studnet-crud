<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <InertiaLink href="/" class="flex items-center px-3">Home</InertiaLink>
            <InertiaLink href="/dashboard" class="flex items-center px-3">Dashboard</InertiaLink>
            <InertiaLink href="/students" class="flex items-center px-3">Students</InertiaLink>
          </div>
          <div class="flex items-center">
            <slot name="top-right"></slot>
          </div>
        </div>
      </div>
    </nav>

    <main class="py-6">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <slot />
      </div>
    </main>
  </div>
</template>

<script>
import { Link as InertiaLink } from '@inertiajs/vue3';

export default {
  components: {
    InertiaLink,
  },
};
</script>
