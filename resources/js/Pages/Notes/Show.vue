<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed } from 'vue';


const props = defineProps({
    note: Object,
});

const form = useForm({
    content: '',
});

const authUser = usePage().props.auth.user;
const canUpdateOrDelete = computed(() => {
    return authUser && authUser.id === props.note.user_id;
});

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString("id-ID", {
    year: "numeric",
    month: "long",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit"
  });
}
const deleteNote = () => {
    Swal.fire({
    title: 'Are you sure?',
    text: 'This note will be permanently deleted!',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            form.delete(route('notes.destroy', props.note), {
                onSuccess: () => {
                    Swal.fire('Deleted!', 'The note has been deleted successfully.', 'success')
                }
            })
        }
    })
};

const addComment = () => {
    form.post(route('comments.store', props.note.id), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

</script>

<template>
    <Head :title="note.title" />

    <AuthenticatedLayout>
      

        <div class="py-6">
            <div class="w-full mx-auto sm:px-4 lg:px-4">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="prose dark:prose-invert max-w-none">
                            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight pb-4 border-b border-gray-200">
                                {{ note.title }}
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    Created by {{ note.user.name }}
                                </span>
                            </h2>
                            <div class="mt-4 whitespace-pre-wrap" v-html="note.content"></div>
                        </div>

                        <div v-if="canUpdateOrDelete" class="flex justify-end space-x-2">
                            <Link :href="route('notes.edit', note)" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Edits
                            </Link>
                            <button @click="deleteNote" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-8 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm-rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 ">Comments</h3>
                        <div class="mt-4 space-y-4">
                            <div v-for="comment in note.comments" :key="comment.id" class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                <p class="text-gray-700 dark:text-gray-300">{{ comment.content }}</p>
                                <div class="flex justify-between">
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">by: {{ comment.user.name }} , <span class="text-gray-500 dark:text-gray-400">{{ formatDate(comment.created_at) }}</span> </p>
                                    <!-- <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"></p> -->
                                </div>
                            </div>
                            <div v-if="note.comments.length === 0" class="text-gray-500 dark:text-gray-400">No comments yet.</div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                    <form @submit.prevent="addComment">
                        <textarea v-model="form.content" placeholder="Add a comment..." class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm"></textarea>
                        <div class="mt-2 flex justify-end">
                            <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-gray-800 text-white font-semibold rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 text-sm disabled:opacity-25">
                                Post Comment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

