<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from './InputError.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    note: Object,
});


const form = useForm({
    id: props.note.id || undefined,
    title: props.note.title || '',
    content: props.note.content || '',
    is_public: props.note.is_public || false,
    shared_with_emails: props.note.shared_with_emails || [],
    errors: props.errors
});

const tagInput = ref('');

const addEmailTag = (event) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let email = tagInput.value.value.trim();
    if (email.endsWith(',')) {
        email = email.slice(0, -1);
    }
    if (email && emailRegex.test(email) && !form.shared_with_emails.includes(email)) {
        form.shared_with_emails.push(email);
    }
    tagInput.value = '';
    if (event) {
        event.preventDefault();
    }
};

const handleTagInput = (event) => {
    if (event.key === ',' || event.key === 'Enter' || event.key === ' ') {
        addEmailTag(event);
    }
};

const handlePaste = (event) => {
    event.preventDefault();
    const pastedText = event.clipboardData.getData('text');
    const emails = pastedText.split(/[,;\s]+/).filter(Boolean);
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    emails.forEach(email => {
        const trimmedEmail = email.trim();
        if (trimmedEmail && emailRegex.test(trimmedEmail) && !form.shared_with_emails.includes(trimmedEmail)) {
            form.shared_with_emails.push(trimmedEmail);
        }
    });
};

const removeEmailFromShare = (emailToRemove) => {
    form.shared_with_emails = form.shared_with_emails.filter(email => email !== emailToRemove);
};

const createNote = () => {
    form.post(route('notes.store'), {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({
                title: 'Success!',
                text: 'Note has been added 🎉',
                icon: 'success',
            })

            form.reset();
            tagInput.value = '';
        },
        onError: (errors) => {
            form.errors = errors;
            console.log(form.errors.title);

        },
    });

};

const updateNote = () => {
    form.put(route('notes.update', props.note.id), {
        preserveScroll: true,
        onSuccess:()=>{
            Swal.fire({
                title: 'Success!',
                text: 'Note has been updated 🎉',
                icon: 'success',
            })
        },
        onError: (errors) => {
            form.errors = errors;
            console.log(form.errors.title);

        },
    });

};

const actionNote = () => {
    if (props.note.action === 'edit') {
        updateNote();
    } else {
        createNote();
    }


}

const getSpesificError = (idx, message)=>{
    return form.shared_with_emails[idx]+" "+message
}
</script>

<template>
    <form @submit.prevent="actionNote" class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 mb-6">
        <input v-model="form.title" placeholder="Title" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mb-4" :class="{ 'mb-0': form.errors?.title }" />
        <InputError class="mt-2 mb-4" :message="form.errors?.title" />

        <textarea v-model="form.content" 
        placeholder="Content" 
        class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm mb-4" 
        :class="{ 'mb-0': form.errors?.title, 'h-96': form.content.length > 100 }"></textarea>
        <InputError class="mt-2 mb-4" :message="form.errors?.content" />

        <div v-if="!form.is_public" class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Share with (optional)</label>
            <div @click="$refs.tagInput.focus()" class="flex flex-wrap items-center gap-2 p-2 w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus-within:border-indigo-500 dark:focus-within:border-indigo-600 focus-within:ring-1 focus-within:ring-indigo-500 dark:focus-within:ring-indigo-600 rounded-md shadow-sm">
                <span v-for="email in form.shared_with_emails" :key="email" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                    {{ email }}
                    <button @click="removeEmailFromShare(email)" type="button" class="flex-shrink-0 ml-1.5 -mr-1 h-4 w-4 rounded-full inline-flex items-center justify-center text-indigo-400 hover:bg-indigo-200 hover:text-indigo-500 focus:outline-none focus:bg-indigo-500 focus:text-white">
                        <span class="sr-only">Remove {{ email }}</span>
                        <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                            <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                        </svg>
                    </button>
                </span>
                <input
                    ref="tagInput"
                    v-model="tagInput.value"
                    @keydown="handleTagInput"
                    @blur="addEmailTag"
                    @paste="handlePaste"
                    placeholder="Add emails and press space ..."
                    type="text"
                    class="flex-grow p-0 border-none focus:ring-0 focus:text-gray-600 text-sm bg-transparent text-gray-300"
                    :class="{ 'mb-0': form.errors?.shared_with_emails }"
                />
                
            </div>
            <ul>
                <li 
                v-for="msg in Object.entries(form.errors || {}).filter(([key]) => key.startsWith('shared_with_emails.')).map(([_, msg]) => msg)" :key="key" class="text-red-500">
                    {{ getSpesificError(msg.split('.')[1].split(' ')[0], msg.split('.')[1].slice(1) )}}
                </li>
            </ul>
        </div>

        <div class="flex items-center flex-col mt-4">
            <label class="w-full flex items-center">
                <input type="checkbox" v-model="form.is_public" class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600" />
                <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Public</span>
            </label>
            <div class="w-full flex justify-end">
                <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-25">
                    {{ props.note.action === 'edit' ? 'Update Note' : 'Add Note' }}
                </button>
            </div>
        </div>
    </form>
</template>