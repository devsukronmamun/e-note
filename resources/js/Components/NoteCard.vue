<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    note: Object,
});

const truncatedContent = computed(() => {
    const content = props.note.content;
    return content.length > 150 ? content.substring(0, 150) + '...' : content;
});

const truncateText = (text, limit = 40) =>{
  if (!text) return '';
  return text.length > limit ? text.substring(0, limit) + '...' : text;
}

</script>

<template>
    <Link :href="route('notes.show', note.id)" class="flex flex-col justify-between block bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6 hover:shadow-md transition-shadow duration-200">
        <div class="flex justify-between items-start h-20 pb-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 " :title="note.title">{{ truncateText(note.title) }}</h2>
        </div>
        <p class="flex-1 mt-2 text-gray-600 dark:text-gray-400 whitespace-pre-wrap">{{ truncatedContent }}</p>
        <div class="mt-4 border-t border-gray-200 dark:border-gray-700 pt-4 flex justify-between items-center text-sm text-gray-500 dark:text-gray-400">
            <span>
                {{ note.comments_count }} {{ note.comments_count === 1 ? 'comment' : 'comments' }}
            </span>
            <span class="text-xs text-gray-400">
                by {{ note?.user.name }}
            </span>
        </div>
    </Link>
</template>