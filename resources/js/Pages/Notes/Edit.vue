<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import NoteForm from '@/Components/NoteForm.vue';

const props = defineProps({
    note: Object,
});

const note = {
    id: props.note.id || undefined,
    title: props.note.title,
    content: props.note.content,
    is_public: props.note.is_public,
    shared_with_emails: props.note.shares.map(share => share.shared_to.email),
    action: 'edit',
};

</script>

<template>
    <Head title="Edit Note" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Edit Note</h2>
        </template>
         <div class="max-w-4xl mx-auto px-4 sm:px-4 lg:px-4">
        </div>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-4 lg:px-4">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <NoteForm v-if="route().current('notes.edit')" :note="note" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>