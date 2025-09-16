<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import NoteForm from '@/Components/NoteForm.vue';
import NoteCard from '@/Components/NoteCard.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    notes: Array,
});
</script>

<template>
  <Head title="My Notes" />

  <AuthenticatedLayout>
    <template #header>
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ route().current('notes.index') ? 'My Notes' : (route().current('notes.public') ? 'Public Notes' : 'Shared With Me') }}
        </h2>
    </template>

    <div class="w-full mx-auto p-4 sm:px-4 lg:px-4">
      <div v-if="notes.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <NoteCard v-for="note in notes" :key="note.id" :note="note.note" />
      </div>
      <div v-else class="text-center text-gray-500 mt-10">
        <p>No notes found.</p>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
