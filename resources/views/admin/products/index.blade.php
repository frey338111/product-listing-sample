<script>
    window.productManager = function (routes, products) {
        return {
            errors: {},
            form: {
                product_id: null,
                title: '',
                description: '',
                category_id: '',
                price: '',
            },
            isSaving: false,
            modalOpen: false,
            products: products,

            openCreate() {
                this.errors = {};
                this.form = {
                    product_id: null,
                    title: '',
                    description: '',
                    category_id: '',
                    price: '',
                };
                this.modalOpen = true;
            },

            openEdit(product) {
                this.errors = {};
                this.form = {
                    product_id: product.product_id,
                    title: product.title ?? '',
                    description: product.description ?? '',
                    category_id: product.category_id ?? '',
                    price: product.price ?? '',
                };
                this.modalOpen = true;
            },

            closeModal() {
                this.modalOpen = false;
            },

            async saveProduct() {
                this.isSaving = true;
                this.errors = {};

                const isUpdate = Boolean(this.form.product_id);
                const url = isUpdate
                    ? routes.update.replace('__PRODUCT_ID__', this.form.product_id)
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
                    return;
                }

                if (!response.ok) {
                    alert(data.message ?? 'Unable to save product.');
                    return;
                }

                if (isUpdate) {
                    this.updateRow(data.product);
                    this.closeModal();
                    return;
                }

                window.location.reload();
            },

            async deleteProduct(productId) {
                if (!confirm('Delete this product?')) {
                    return;
                }

                const response = await fetch(routes.destroy.replace('__PRODUCT_ID__', productId), {
                    method: 'DELETE',
                    headers: this.headers(),
                });

                if (!response.ok) {
                    const data = await response.json();
                    alert(data.message ?? 'Unable to delete product.');
                    return;
                }

                document.querySelector(`[data-product-row="${productId}"]`)?.remove();
                delete this.products[productId];
            },

            updateRow(product) {
                this.products[product.product_id] = product;

                const row = document.querySelector(`[data-product-row="${product.product_id}"]`);

                if (!row) {
                    return;
                }

                row.querySelector('[data-product-title]').textContent = product.title;
                row.querySelector('[data-product-category]').textContent = product.category_title;
                row.querySelector('[data-product-price]').textContent = product.price_formatted;
                row.querySelector('[data-product-description]').textContent = product.description ?? '';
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
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Books') }}
            </h2>
        </div>
    </x-slot>

    <div
        x-data="productManager({
            store: @js(route('admin.products.store')),
            update: @js(route('admin.products.update', ['product' => '__PRODUCT_ID__'])),
            destroy: @js(route('admin.products.destroy', ['product' => '__PRODUCT_ID__'])),
        }, @js($products->getCollection()->mapWithKeys(fn ($product) => [
            $product->product_id => [
                'product_id' => $product->product_id,
                'title' => $product->title,
                'description' => $product->description,
                'category_id' => $product->category_id,
                'category_title' => $product->category?->title ?? 'Uncategorized',
                'price' => $product->price,
                'price_formatted' => '£'.number_format((float) $product->price, 2),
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
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Category</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Price</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Description</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($products as $product)
                                    <tr data-product-row="{{ $product->product_id }}">
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $product->product_id }}</td>
                                        <td data-product-title class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $product->title }}</td>
                                        <td data-product-category class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $product->category?->title ?? 'Uncategorized' }}</td>
                                        <td data-product-price class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">£{{ number_format((float) $product->price, 2) }}</td>
                                        <td data-product-description class="px-4 py-3 text-sm text-gray-700">{{ $product->description }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                                            <button
                                                type="button"
                                                x-on:click="openEdit(products[{{ $product->product_id }}])"
                                                class="font-medium text-indigo-600 hover:text-indigo-900"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                x-on:click="deleteProduct({{ $product->product_id }})"
                                                class="ms-4 font-medium text-red-600 hover:text-red-900"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">No products found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $products->links() }}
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
                <form x-on:submit.prevent="saveProduct()">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900" x-text="form.product_id ? 'Edit Product' : 'Add Product'"></h3>

                        <div class="mt-6 grid gap-5">
                            <div>
                                <label for="product-title" class="block text-sm font-medium text-gray-700">Title</label>
                                <input
                                    id="product-title"
                                    type="text"
                                    x-model="form.title"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                <p x-show="errors.title" x-text="errors.title?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label for="product-category" class="block text-sm font-medium text-gray-700">Category</label>
                                <select
                                    id="product-category"
                                    x-model="form.category_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">Uncategorized</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->category_id }}">{{ $category->title }}</option>
                                    @endforeach
                                </select>
                                <p x-show="errors.category_id" x-text="errors.category_id?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label for="product-price" class="block text-sm font-medium text-gray-700">Price</label>
                                <input
                                    id="product-price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    x-model="form.price"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                <p x-show="errors.price" x-text="errors.price?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label for="product-description" class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea
                                    id="product-description"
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
