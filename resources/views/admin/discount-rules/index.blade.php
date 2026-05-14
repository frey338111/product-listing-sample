<script>
    window.discountRuleManager = function (routes, discountRules, linkOptions) {
        return {
            errors: {},
            form: {
                rule_id: null,
                title: '',
                rule_type: 'category',
                discount: '',
                enabled: true,
                links: [],
            },
            isSaving: false,
            modalOpen: false,
            discountRules: discountRules,
            linkOptions: linkOptions,

            selectedLinkOptions() {
                return this.linkOptions[this.form.rule_type] ?? [];
            },

            openCreate() {
                this.errors = {};
                this.form = {
                    rule_id: null,
                    title: '',
                    rule_type: 'category',
                    discount: '',
                    enabled: true,
                    links: [],
                };
                this.modalOpen = true;
            },

            openEdit(discountRule) {
                this.errors = {};
                this.form = {
                    rule_id: discountRule.rule_id,
                    title: discountRule.title ?? '',
                    rule_type: discountRule.rule_type ?? 'category',
                    discount: discountRule.discount ?? '',
                    enabled: Boolean(discountRule.enabled),
                    links: (discountRule.links ?? []).map(String),
                };
                this.modalOpen = true;
            },

            resetLinks() {
                this.form.links = [];
            },

            closeModal() {
                this.modalOpen = false;
            },

            async saveDiscountRule() {
                this.isSaving = true;
                this.errors = {};

                const isUpdate = Boolean(this.form.rule_id);
                const url = isUpdate
                    ? routes.update.replace('__DISCOUNT_RULE_ID__', this.form.rule_id)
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

                if (! response.ok) {
                    alert(data.message ?? 'Unable to save discount rule.');
                    return;
                }

                if (isUpdate) {
                    this.updateRow(data.discountRule);
                    this.closeModal();
                    return;
                }

                window.location.reload();
            },

            async deleteDiscountRule(discountRuleId) {
                if (!confirm('Delete this discount rule?')) {
                    return;
                }

                const response = await fetch(routes.destroy.replace('__DISCOUNT_RULE_ID__', discountRuleId), {
                    method: 'DELETE',
                    headers: this.headers(),
                });

                if (!response.ok) {
                    const data = await response.json();
                    alert(data.message ?? 'Unable to delete discount rule.');
                    return;
                }

                document.querySelector(`[data-discount-rule-row="${discountRuleId}"]`)?.remove();
                delete this.discountRules[discountRuleId];
            },

            updateRow(discountRule) {
                this.discountRules[discountRule.rule_id] = discountRule;

                const row = document.querySelector(`[data-discount-rule-row="${discountRule.rule_id}"]`);

                if (!row) {
                    return;
                }

                row.querySelector('[data-discount-rule-title]').textContent = discountRule.title;
                row.querySelector('[data-discount-rule-type]').textContent = this.typeLabel(discountRule.rule_type);
                row.querySelector('[data-discount-rule-discount]').textContent = `${discountRule.discount}%`;
                row.querySelector('[data-discount-rule-enabled]').textContent = discountRule.enabled ? 'Yes' : 'No';
            },

            typeLabel(ruleType) {
                return ruleType === 'customer_group' ? 'Customer Group' : 'Category';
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
            {{ __('Discount Rules') }}
        </h2>
    </x-slot>

    <div
        x-data="discountRuleManager({
            store: @js(route('admin.discount-rules.store')),
            update: @js(route('admin.discount-rules.update', ['discountRule' => '__DISCOUNT_RULE_ID__'])),
            destroy: @js(route('admin.discount-rules.destroy', ['discountRule' => '__DISCOUNT_RULE_ID__'])),
        }, @js($discountRules->getCollection()->mapWithKeys(fn ($discountRule) => [
            $discountRule->rule_id => [
                'rule_id' => $discountRule->rule_id,
                'title' => $discountRule->title,
                'rule_type' => $discountRule->rule_type,
                'discount' => $discountRule->discount,
                'enabled' => $discountRule->enabled,
                'links' => $discountRule->links->pluck('link_id')->all(),
            ],
        ])->all()), {
            category: @js($categories->map(fn ($category) => [
                'id' => $category->category_id,
                'label' => $category->title,
            ])->values()->all()),
            customer_group: @js($customerGroups->map(fn ($customerGroup) => [
                'id' => $customerGroup->group_id,
                'label' => $customerGroup->group_title,
            ])->values()->all()),
        })"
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
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Discount</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Enabled</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($discountRules as $discountRule)
                                    <tr data-discount-rule-row="{{ $discountRule->rule_id }}">
                                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $discountRule->rule_id }}</td>
                                        <td data-discount-rule-title class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $discountRule->title }}</td>
                                        <td data-discount-rule-type class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ str_replace('_', ' ', Str::title($discountRule->rule_type)) }}</td>
                                        <td data-discount-rule-discount class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $discountRule->discount }}%</td>
                                        <td data-discount-rule-enabled class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $discountRule->enabled ? 'Yes' : 'No' }}</td>
                                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                                            <button
                                                type="button"
                                                x-on:click="openEdit(discountRules[{{ $discountRule->rule_id }}])"
                                                class="font-medium text-indigo-600 hover:text-indigo-900"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                x-on:click="deleteDiscountRule({{ $discountRule->rule_id }})"
                                                class="ms-4 font-medium text-red-600 hover:text-red-900"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">No discount rules found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $discountRules->links() }}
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
                <form x-on:submit.prevent="saveDiscountRule()">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900" x-text="form.rule_id ? 'Edit Discount Rule' : 'Add Discount Rule'"></h3>

                        <div class="mt-6 grid gap-5">
                            <div>
                                <label for="discount-rule-title" class="block text-sm font-medium text-gray-700">Title</label>
                                <input
                                    id="discount-rule-title"
                                    type="text"
                                    x-model="form.title"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                <p x-show="errors.title" x-text="errors.title?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label for="discount-rule-type" class="block text-sm font-medium text-gray-700">Rule Type</label>
                                <select
                                    id="discount-rule-type"
                                    x-model="form.rule_type"
                                    x-on:change="resetLinks()"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="category">Category</option>
                                    <option value="customer_group">Customer Group</option>
                                </select>
                                <p x-show="errors.rule_type" x-text="errors.rule_type?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label for="discount-rule-links" class="block text-sm font-medium text-gray-700" x-text="form.rule_type === 'customer_group' ? 'Customer Groups' : 'Categories'"></label>
                                <select
                                    id="discount-rule-links"
                                    name="links[]"
                                    multiple
                                    x-model="form.links"
                                    class="mt-1 block min-h-32 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <template x-for="option in selectedLinkOptions()" x-bind:key="option.id">
                                        <option x-bind:value="String(option.id)" x-text="option.label"></option>
                                    </template>
                                </select>
                                <p x-show="errors.links" x-text="errors.links?.[0]" class="mt-2 text-sm text-red-600"></p>
                                <p x-show="errors['links.0']" x-text="errors['links.0']?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>

                            <div>
                                <label for="discount-rule-discount" class="block text-sm font-medium text-gray-700">Discount (%)</label>
                                <input
                                    id="discount-rule-discount"
                                    type="number"
                                    min="0"
                                    max="99"
                                    x-model="form.discount"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                <p x-show="errors.discount" x-text="errors.discount?.[0]" class="mt-2 text-sm text-red-600"></p>
                            </div>

                            <label class="flex items-center gap-3">
                                <input
                                    type="checkbox"
                                    x-model="form.enabled"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                >
                                <span class="text-sm font-medium text-gray-700">Enabled</span>
                            </label>
                            <p x-show="errors.enabled" x-text="errors.enabled?.[0]" class="text-sm text-red-600"></p>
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
