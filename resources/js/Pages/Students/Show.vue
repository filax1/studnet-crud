<template>
  <AuthenticatedLayout>
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h1 class="text-xl font-bold">{{ student.name }}</h1>
      <p><strong>Email:</strong> {{ student.email }}</p>
      <p><strong>Phone:</strong> {{ student.phone }}</p>
      <p><strong>Course:</strong> {{ student.course }}</p>
  <InertiaLink :href="`/students/${student.id}/edit`">Edit</InertiaLink>
    </div>
  </AppLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
const props = defineProps({ student: Object });
const student = props.student;
</script>

<script>
import { Link as InertiaLink } from '@inertiajs/vue3';

export default {
  components: { InertiaLink },
};
</script>
