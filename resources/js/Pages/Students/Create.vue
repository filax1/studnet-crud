<template>
  <AuthenticatedLayout>
    <div class="bg-white p-6 shadow sm:rounded-lg">
      <h1 class="text-xl font-bold">Create Student</h1>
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

        <button type="submit">Save</button>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Inertia } from '@inertiajs/inertia';
import { reactive } from 'vue';

const form = reactive({ name: '', email: '', phone: '', course: '' });
const errors = reactive({});

function submit() {
  Inertia.post('/students', form, {
    onError: (e) => {
      Object.assign(errors, e);
    }
  });
}
</script>
