<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    categories: Array,
});

const form = useForm({
    name: '',
    description: '',
});

const editForm = useForm({
    name: '',
    description: '',
});

let editingId = null;

function startEdit(category) {
    editingId = category.id;
    editForm.name = category.name;
    editForm.description = category.description || '';
}

function cancelEdit() {
    editingId = null;
    editForm.reset();
}

function submitCreate() {
    form.post(route('admin.categories.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

function submitUpdate(categoryId) {
    editForm.put(route('admin.categories.update', categoryId), {
        preserveScroll: true,
        onSuccess: () => {
            editingId = null;
            editForm.reset();
        },
    });
}

function deleteCategory(categoryId) {
    if (confirm('Are you sure you want to delete this category?')) {
        useForm({}).delete(route('admin.categories.destroy', categoryId), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="Manage Categories" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Manage Categories</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Organize courses into categories.</p>
            </div>
        </template>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="glass-card lg:col-span-1">
                <div class="border-b border-gray-100/50 px-6 py-5 dark:border-gray-700/50">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">New Category</h3>
                </div>
                <form @submit.prevent="submitCreate" class="space-y-4 p-6">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="e.g. Web Development"
                            class="input-field w-full"
                            :class="{ 'border-red-500': form.errors.name }"
                        />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="3"
                            placeholder="Brief description of this category..."
                            class="input-field w-full"
                            :class="{ 'border-red-500': form.errors.description }"
                        ></textarea>
                        <p v-if="form.errors.description" class="mt-1 text-xs text-red-500">{{ form.errors.description }}</p>
                    </div>
                    <button type="submit" :disabled="form.processing" class="btn-primary w-full justify-center">
                        {{ form.processing ? 'Creating...' : 'Create Category' }}
                    </button>
                </form>
            </div>

            <div class="glass-card lg:col-span-2">
                <div class="border-b border-gray-100/50 px-6 py-5 dark:border-gray-700/50">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">All Categories ({{ categories.length }})</h3>
                </div>
                <div class="p-6">
                    <div v-if="categories.length" class="space-y-4">
                        <div v-for="category in categories" :key="category.id" class="rounded-lg border border-gray-100 p-4 dark:border-gray-700">
                            <template v-if="editingId === category.id">
                                <div class="space-y-3">
                                    <input
                                        v-model="editForm.name"
                                        type="text"
                                        class="input-field w-full"
                                        :class="{ 'border-red-500': editForm.errors.name }"
                                    />
                                    <p v-if="editForm.errors.name" class="text-xs text-red-500">{{ editForm.errors.name }}</p>
                                    <textarea
                                        v-model="editForm.description"
                                        rows="2"
                                        class="input-field w-full"
                                        :class="{ 'border-red-500': editForm.errors.description }"
                                    ></textarea>
                                    <p v-if="editForm.errors.description" class="text-xs text-red-500">{{ editForm.errors.description }}</p>
                                    <div class="flex gap-2">
                                        <button @click="submitUpdate(category.id)" :disabled="editForm.processing" class="btn-primary px-4 py-1.5 text-sm">
                                            {{ editForm.processing ? 'Saving...' : 'Save' }}
                                        </button>
                                        <button @click="cancelEdit" class="btn-secondary px-4 py-1.5 text-sm">Cancel</button>
                                    </div>
                                </div>
                            </template>
                            <template v-else>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-gray-100">{{ category.name }}</h4>
                                        <p v-if="category.description" class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ category.description }}</p>
                                        <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">{{ category.courses_count }} course(s)</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button @click="startEdit(category)" class="rounded-lg px-3 py-1.5 text-xs font-medium text-primary-600 transition-colors hover:bg-primary-50 dark:text-primary-400 dark:hover:bg-primary-900/50">Edit</button>
                                        <button @click="deleteCategory(category.id)" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/50">Delete</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                    <p v-else class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">No categories yet. Create your first category.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
