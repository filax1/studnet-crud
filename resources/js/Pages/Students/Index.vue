<template>
  <AuthenticatedLayout>
    <template #top-right>
      <InertiaLink href="/students/create" class="btn">Create Student</InertiaLink>
    </template>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
      <table class="min-w-full">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="student in students.data" :key="student.id">
            <td>{{ student.name }}</td>
            <td>{{ student.email }}</td>
            <td>{{ student.phone }}</td>
            <td>{{ student.course }}</td>
            <td>
              <InertiaLink :href="`/students/${student.id}`">Show</InertiaLink>
              |
              <InertiaLink :href="`/students/${student.id}/edit`">Edit</InertiaLink>
              |
              <form :action="`/students/${student.id}`" method="post" style="display:inline" @submit.prevent="destroy(student.id)">
                <input type="hidden" name="_method" value="delete" />
                <button type="submit">Delete</button>
              </form>
            </td>
          </tr>
        </tbody>
      </table>

      <div class="mt-4">
        <button v-if="students.prev_page_url" @click="visit(students.prev_page_url)">Prev</button>
        <button v-if="students.next_page_url" @click="visit(students.next_page_url)">Next</button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Inertia } from '@inertiajs/inertia';
import { Link as InertiaLink } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({ students: Object });
const students = ref(props.students);

function visit(url) {
  Inertia.visit(url);
}

function destroy(id) {
  if (!confirm('Delete this student?')) return;
  Inertia.delete(`/students/${id}`);
}
</script>

<script>
export default {
  components: {
    InertiaLink,
    AuthenticatedLayout,
  },
};
</script>
