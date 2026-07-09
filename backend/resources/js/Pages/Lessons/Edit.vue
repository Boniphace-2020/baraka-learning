<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    course: Object,
    lesson: Object,
});

const form = useForm({
    title: props.lesson.title,
    slug: props.lesson.slug,
    content: props.lesson.content,
    video_url: props.lesson.video_url,
    order: props.lesson.order,
    status: props.lesson.status,
});

const generateSlug = (title) => {
    return title
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '');
};

const updateSlug = () => {
    if (!form.slug || form.slug === generateSlug(form.title_old || '')) {
        form.slug = generateSlug(form.title);
    }
    form.title_old = form.title;
};

const submit = () => {
    form.put(route('courses.lessons.update', [props.course.id, props.lesson.id]));
};
</script>

<template>
    <Head title="Edit Lesson" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Edit Lesson: {{ lesson.title }}
                </h2>
                <Link :href="route('courses.lessons.index', course.id)">
                    <SecondaryButton>Back</SecondaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <InputLabel for="title" value="Title" />
                                <TextInput
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    class="mt-1 block w-full"
                                    @input="updateSlug"
                                />
                                <InputError :message="form.errors.title" />
                            </div>

                            <div>
                                <InputLabel for="slug" value="Slug" />
                                <TextInput
                                    id="slug"
                                    v-model="form.slug"
                                    type="text"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.slug" />
                            </div>

                            <div>
                                <InputLabel for="content" value="Content" />
                                <textarea
                                    id="content"
                                    v-model="form.content"
                                    rows="10"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                                ></textarea>
                                <InputError :message="form.errors.content" />
                            </div>

                            <div>
                                <InputLabel for="video_url" value="Video URL" />
                                <TextInput
                                    id="video_url"
                                    v-model="form.video_url"
                                    type="url"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.video_url" />
                            </div>

                            <div>
                                <InputLabel for="order" value="Order" />
                                <TextInput
                                    id="order"
                                    v-model="form.order"
                                    type="number"
                                    class="mt-1 block w-full"
                                />
                                <InputError :message="form.errors.order" />
                            </div>

                            <div>
                                <InputLabel for="status" value="Status" />
                                <select
                                    id="status"
                                    v-model="form.status"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
                                >
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                </select>
                                <InputError :message="form.errors.status" />
                            </div>

                            <div class="flex items-center gap-4">
                                <PrimaryButton :disabled="form.processing">Update</PrimaryButton>
                                <Link :href="route('courses.lessons.index', course.id)">
                                    <SecondaryButton type="button">Cancel</SecondaryButton>
                                </Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
