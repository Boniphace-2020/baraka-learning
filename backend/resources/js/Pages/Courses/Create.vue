<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    categories: { type: Array, required: true },
});

const form = useForm({
    title: '',
    slug: '',
    category_id: '',
    description: '',
    price: '',
    status: 'draft',
});

function generateSlug(title) {
    return title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
}

function onTitleInput(e) {
    form.title = e.target.value;
    if (!form.slug || form.slug === generateSlug(form.title.slice(0, -1))) {
        form.slug = generateSlug(form.title);
    }
}

function submit() {
    form.post(route('courses.store'));
}
</script>

<template>
    <Head title="Create Course" />

    <AuthenticatedLayout>
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div>
                <h1 class="section-title">Create Course</h1>
                <p class="section-subtitle">Share your knowledge with the world.</p>
            </div>

            <div class="card mt-8 p-8">
                <form @submit.prevent="submit" class="space-y-8">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <InputLabel for="title" value="Course Title" />
                            <TextInput
                                id="title"
                                type="text"
                                class="mt-1.5 block w-full"
                                :value="form.title"
                                @input="onTitleInput"
                                autofocus
                                placeholder="e.g. Advanced JavaScript Masterclass"
                            />
                            <InputError :message="form.errors.title" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="slug" value="Slug" />
                            <TextInput
                                id="slug"
                                type="text"
                                class="mt-1.5 block w-full"
                                v-model="form.slug"
                                placeholder="course-slug"
                            />
                            <InputError :message="form.errors.slug" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="category_id" value="Category" />
                            <select
                                id="category_id"
                                v-model="form.category_id"
                                class="mt-1.5 block w-full rounded-xl border-0 bg-gray-50 py-3 pl-4 pr-10 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-500 dark:bg-gray-700 dark:text-gray-100 dark:ring-gray-600"
                            >
                                <option value="" disabled>Select a category</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <InputError :message="form.errors.category_id" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <InputLabel for="description" value="Description" />
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="6"
                            class="mt-1.5 block w-full rounded-xl border-0 bg-gray-50 py-3 px-4 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-500 dark:bg-gray-700 dark:text-gray-100 dark:ring-gray-600 dark:placeholder-gray-500"
                            placeholder="Describe what students will learn..."
                        ></textarea>
                        <InputError :message="form.errors.description" class="mt-2" />
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <InputLabel for="price" value="Price ($)" />
                            <TextInput
                                id="price"
                                type="number"
                                step="0.01"
                                min="0"
                                class="mt-1.5 block w-full"
                                v-model="form.price"
                                placeholder="29.99"
                            />
                            <InputError :message="form.errors.price" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="status" value="Status" />
                            <select
                                id="status"
                                v-model="form.status"
                                class="mt-1.5 block w-full rounded-xl border-0 bg-gray-50 py-3 pl-4 pr-10 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-500 dark:bg-gray-700 dark:text-gray-100 dark:ring-gray-600"
                            >
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                            <InputError :message="form.errors.status" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4 border-t border-gray-100 pt-6 dark:border-gray-700">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="btn-primary"
                        >
                            <svg v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                            </svg>
                            {{ form.processing ? 'Creating...' : 'Create Course' }}
                        </button>
                        <Link :href="route('courses.manage')" class="btn-secondary">
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
