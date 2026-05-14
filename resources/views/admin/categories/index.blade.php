<script>
    window.categoryManager = function (routes, categories) {
        return {
            errors: {},
            form: {
                category_id: null,
                title: '',
                description: '',
            },
            isSaving: false,
            modalOpen: false,
            categories: categories,

            openCreate() {
                this.errors = {};
                this.form = {
                    category_id: null,
                    title: '',
                    description: '',
                };
                this.modalOpen = true;
            },

            openEdit(category) {
                this.errors = {};
                this.form = {
                    category_id: category.category_id,
                    title: category.title ?? '',
                    description: category.description ?? '',
                };
                this.modalOpen = true;
            },

            closeModal() {
                this.modalOpen = false;
            },

            async saveCategory() {
                this.isSaving = true;
                this.errors = {};

                const isUpdate = Boolean(this.form.category_id);
                const url = isUpdate
                    ? routes.update.replace('__CATEGORY_ID__', this.form.category_id)
                    : routes.store;

                const response = await fetch(url, {
                    method: isUpdate ? 'PATCH' : 'POST',
                    headers: this.headers(),
                    body: JSON.stringify(this.form),
                });

                const data = await response.json();
                this.isSaving = false;

                if (response.status === 422) {
                    this.errors = data.errors ?? {};

                    if (data.message && !data.errors) {
                        alert(data.message);
                    }

                    return;
                }

                if (!response.ok) {
                    alert(data.message ?? 'Unable to save category.');
                    return;
                }

                if (isUpdate) {
                    this.updateRow(data.category);
                    this.closeModal();
                    return;
                }

                window.location.reload();
            },

            async deleteCategory(categoryId) {
                if (!confirm('Delete this category?')) {
                    return;
                }

                const response = await fetch(routes.destroy.replace('__CATEGORY_ID__', categoryId), {
                    method: 'DELETE',
                    headers: this.headers(),
                });

                if (!response.ok) {
                    const data = await response.json();
                    alert(data.message ?? 'Unable to delete category.');
                    return;
                }

                document.querySelector(`[data-category-row="${categoryId}"]`)?.remove();
                delete this.categories[categoryId];
            },

            updateRow(category) {
                this.categories[category.category_id] = category;

                const row = document.querySelector(`[data-category-row="${category.category_id}"]`);

                if (!row) {
                    return;
                }

                row.querySelector('[data-category-title]').textContent = category.title;
                row.querySelector('[data-category-description]').textContent = category.description ?? '';
            },

            headers() {
                return {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                };
            },
        };
    };
</script>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Categories') }}
        </h2>
    </x-slot>

    <div
        x-data="categoryManager({
            store: @js(route('admin.categories.store')),
            update: @js(route('admin.categories.update', ['category' => '__CATEGORY_ID__'])),
            destroy: @js(route('admin.categories.destroy', ['category' => '__CATEGORY_ID__'])),
        }, @js($categories->getCollection()->mapWithKeys(fn ($category) => [
            $category->category_id => [
                'category_id' => $category->category_id,
                'title' => $category->title,
                'description' => $category->description,
            ],
        ])->all()))"
        class="py-12"
    >
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex justify-end">
                        <button
                            type="button"
                            x-on:click="openCreate()"
                            class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-gray-700 focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-gray-900"
                        >
                            Add New
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Title</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Description</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($categories as $category)
                                    <tr data-category-row="{{ $category->category_id }}">
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $category->category_id }}</td>
                                        <td data-category-title class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $category->title }}</td>
                                        <td data-category-description class="px-4 py-3 text-sm text-gray-700">{{ $category->description }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                                            <button
                                                type="button"
                                                x-on:click="openEdit(categories[{{ $category->category_id }}])"
                                                class="font-medium text-indigo-600 hover:text-indigo-900"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                x-on:click="deleteCategory({{ $category->category_id }})"
                                                class="ms-4 font-medium text-red-600 hover:text-red-900"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">No categories found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>

        <div
            x-show="modalOpen"
            x-on:keydown.escape.window="closeModal()"
            class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
            style="display: none;"
        >
            <div x-show="modalOpen" x-on:click="closeModal()" class="fixed inset-0 bg-gray-500 opacity-75"></div>

            <div
                x-show="modalOpen"
                class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl sm:w-full sm:max-w-2xl sm:mx-auto"
            >
                <form x-on:submit.prevent="saveCategory()">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900" x-text="form.category_id ? 'Edit Category' : 'Add Category'"></h3>

                        <div class="mt-6 grid gap-5">
                            <div>
                                <label for="category-title" class="block text-sm font-medium text-gray-700">Title</label>
                                <input
                                    id="category-title"
                                    type="text"
                                    x-model="form.title"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                <p x-show="errors.title" x-text="errors.title?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label for="category-description" class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea
                                    id="category-description"
                                    rows="4"
                                    x-model="form.description"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                ></textarea>
                                <p x-show="errors.description" x-text="errors.description?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 bg-gray-50 px-6 py-4">
                        <button
                            type="button"
                            x-on:click="closeModal()"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            x-bind:disabled="isSaving"
                            class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-gray-700 focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-gray-900 disabled:opacity-50"
                        >
                            <span x-text="isSaving ? 'Saving...' : 'Save'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
