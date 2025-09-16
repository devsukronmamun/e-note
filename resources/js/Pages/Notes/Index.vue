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

    <div class="w-full min-h-auto flex flex-col">
      <div class="w-full p-4 sm:p-4 lg:p-4">
        <NoteForm class="w-full p-4 " v-if="route().current('notes.index')" :note="{}" />
      </div>
      <div class="flex-1 flex mx-auto px-4 sm:px-4 lg:px-4">
        <div class="flex flex-row w-full" >
          <div v-if="notes.length > 0" class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-4 gap-6" :class="!route().current('notes.index') ?? 'grid-cols-1 sm:grid-cols-1 lg:grid-cols-4'">
          <NoteCard v-for="note in notes" :key="note.id" :note="note" />
          </div>
          <div v-else class="text-center text-gray-500 mt-10">
            <p>No notes found.</p>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
