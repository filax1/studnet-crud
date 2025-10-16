<template>
  <AuthenticatedLayout>
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h1 class="text-xl font-bold">Edit Student</h1>
      <form @submit.prevent="submit">
        <div>
          <label>Name</label>
          <input v-model="form.name" />
          <div v-if="errors.name" class="text-red-600">{{ errors.name }}</div>
        </div>

        <div>
          <label>Email</label>
          <input v-model="form.email" />
          <div v-if="errors.email" class="text-red-600">{{ errors.email }}</div>
        </div>

        <div>
          <label>Phone</label>
          <input v-model="form.phone" />
        </div>

        <div>
          <label>Course</label>
          <input v-model="form.course" />
        </div>

        <button type="submit">Update</button>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Inertia } from '@inertiajs/inertia';
import { reactive } from 'vue';

const props = defineProps({ student: Object });

const form = reactive({
  name: props.student.name || '',
  email: props.student.email || '',
  phone: props.student.phone || '',
  course: props.student.course || '',
});

const errors = reactive({});

function submit() {
  Inertia.put(`/students/${props.student.id}`, form, {
    onError: (e) => Object.assign(errors, e),
  });
}
</script>
