<template>
    <div class="min-h-screen bg-stone-50">
        <header class="border-b border-gray-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between gap-4">
                    <a href="/" class="text-lg font-semibold text-gray-950">Book sListing</a>

                    <button
                        v-if="isAuthenticated"
                        type="button"
                        class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 transition hover:border-gray-400 hover:text-gray-950"
                        @click="logout"
                    >
                        Logout
                    </button>

                    <a
                        v-else
                        :href="loginUrl"
                        class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 transition hover:border-gray-400 hover:text-gray-950"
                    >
                        Login
                    </a>
                </div>

                <Navigation
                    :categories="categories"
                    :is-loading="isLoadingCategories"
                    :selected-category-id="selectedCategoryId"
                    @select-category="selectCategory"
                />
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <p v-if="errorMessage" class="mt-8 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ errorMessage }}
            </p>

            <section class="mt-10">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-950">
                            {{ selectedCategoryTitle }}
                        </h2>
                        <span class="mt-2 block max-w-3xl text-sm leading-6 text-gray-600">
                            {{ selectedCategoryDesc }}
                        </span>
                    </div>
                    <span v-if="isLoadingProducts" class="text-sm text-gray-500">Loading books...</span>
                </div>

                <div v-if="products.length" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="product in products"
                        :key="product.product_id"
                        class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="text-base font-semibold text-gray-950">{{ product.title }}</h3>
                            <span class="flex flex-col items-end gap-1 whitespace-nowrap text-sm">
                                <span
                                    v-if="hasDiscount(product)"
                                    class="font-semibold text-red-700"
                                >
                                    {{ formatPrice(product.final_price) }}
                                </span>
                                <span
                                    :class="hasDiscount(product) ? 'text-xs font-medium text-gray-400 line-through' : 'font-semibold text-gray-700'"
                                >
                                    {{ formatPrice(product.price) }}
                                </span>
                            </span>
                        </div>

                        <p class="mt-2 text-sm font-medium text-gray-500">{{ product.category?.title }}</p>
                        <p class="mt-3 text-sm leading-6 text-gray-600">{{ product.description }}</p>
                    </article>
                </div>

                <p v-else-if="!isLoadingProducts && !errorMessage" class="mt-5 rounded-md border border-gray-200 bg-white px-4 py-6 text-sm text-gray-500">
                    No books found for this category.
                </p>

                <div
                    v-if="paginatorInfo && paginatorInfo.lastPage > 1"
                    class="mt-6 flex flex-col items-center justify-between gap-3 border-t border-gray-200 pt-5 sm:flex-row"
                >
                    <p class="text-sm text-gray-600">
                        Page {{ paginatorInfo.currentPage }} of {{ paginatorInfo.lastPage }}
                    </p>

                    <div class="flex gap-2">
                        <button
                            type="button"
                            :disabled="paginatorInfo.currentPage === 1"
                            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:border-gray-400 disabled:cursor-not-allowed disabled:opacity-50"
                            @click="goToPage(paginatorInfo.currentPage - 1)"
                        >
                            Previous
                        </button>
                        <button
                            type="button"
                            :disabled="!paginatorInfo.hasMorePages"
                            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:border-gray-400 disabled:cursor-not-allowed disabled:opacity-50"
                            @click="goToPage(paginatorInfo.currentPage + 1)"
                        >
                            Next
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import Navigation from './Navigation.vue';

const props = defineProps({
    isAuthenticated: {
        type: Boolean,
        default: false,
    },
    loginUrl: {
        type: String,
        required: true,
    },
    logoutUrl: {
        type: String,
        required: true,
    },
});

const categories = ref([]);
const errorMessage = ref('');
const isLoadingCategories = ref(true);
const isLoadingProducts = ref(false);
const page = ref(1);
const paginatorInfo = ref(null);
const products = ref([]);
const selectedCategory = ref(null);

const selectedCategoryId = computed(() => selectedCategory.value?.category_id ?? null);
const selectedCategoryTitle = computed(() => selectedCategory.value?.title ?? 'All books');
const selectedCategoryDesc = computed(() => selectedCategory.value?.description ?? 'All books');

onMounted(async () => {
    await loadCategories();
    await loadProducts();
});

async function selectCategory(category) {
    selectedCategory.value = category;
    page.value = 1;
    await loadProducts();
}

async function goToPage(nextPage) {
    if (!paginatorInfo.value || nextPage < 1 || nextPage > paginatorInfo.value.lastPage) {
        return;
    }

    page.value = nextPage;
    await loadProducts();
}

async function logout() {
    await fetch(props.logoutUrl, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
    });

    window.location.href = '/';
}

async function graphql(query, variables = {}) {
    const response = await fetch('/graphql', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            query,
            variables,
        }),
    });

    const result = await response.json();

    if (!response.ok || result.errors) {
        throw new Error(result.errors?.[0]?.message ?? 'Unable to load data.');
    }

    return result.data;
}

async function loadCategories() {
    try {
        const data = await graphql(`
            query HomepageCategories {
                categories {
                    category_id
                    title
                    description
                }
            }
        `);

        categories.value = data.categories;
    } catch (error) {
        errorMessage.value = error.message;
    } finally {
        isLoadingCategories.value = false;
    }
}

async function loadProducts() {
    isLoadingProducts.value = true;
    errorMessage.value = '';

    try {
        const categoryIds = selectedCategoryId.value ? [selectedCategoryId.value] : [];
        const data = await graphql(`
            query HomepageProducts($categoryIds: [Int!], $first: Int!, $page: Int) {
                products(categoryIds: $categoryIds, first: $first, page: $page) {
                    data {
                        product_id
                        title
                        description
                        price
                        final_price
                        category {
                            title
                        }
                    }
                    paginatorInfo {
                        currentPage
                        hasMorePages
                        lastPage
                        total
                    }
                }
            }
        `, {
            categoryIds,
            first: 9,
            page: page.value,
        });

        products.value = data.products.data;
        paginatorInfo.value = data.products.paginatorInfo;
    } catch (error) {
        products.value = [];
        paginatorInfo.value = null;
        errorMessage.value = error.message;
    } finally {
        isLoadingProducts.value = false;
    }
}

function hasDiscount(product) {
    return Number(product.final_price) !== Number(product.price);
}

function formatPrice(price) {
    return new Intl.NumberFormat('en-GB', {
        style: 'currency',
        currency: 'GBP',
    }).format(Number(price ?? 0));
}
</script>
