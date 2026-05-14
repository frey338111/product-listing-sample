<template>
    <nav class="flex gap-2 overflow-x-auto pb-1" aria-label="Book categories">
        <button
            type="button"
            :class="buttonClass(null)"
            @click="$emit('select-category', null)"
        >
            All books
        </button>

        <button
            v-for="category in categories"
            :key="category.category_id"
            type="button"
            :class="buttonClass(category.category_id)"
            @click="$emit('select-category', category)"
        >
            {{ category.title }}
        </button>

        <span v-if="isLoading" class="whitespace-nowrap px-3 py-2 text-sm text-gray-500">
            Loading categories...
        </span>
    </nav>
</template>

<script setup>
defineEmits({
    'select-category': (category) => category === null || typeof category === 'object',
});

const props = defineProps({
    categories: {
        type: Array,
        required: true,
    },
    isLoading: {
        type: Boolean,
        default: false,
    },
    selectedCategoryId: {
        type: Number,
        default: null,
    },
});

function buttonClass(categoryId) {
    const base = 'whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium transition';

    if (props.selectedCategoryId === categoryId) {
        return `${base} bg-gray-900 text-white`;
    }

    return `${base} border border-gray-200 bg-white text-gray-700 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-950`;
}
</script>
