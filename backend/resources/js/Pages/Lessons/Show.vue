<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    lesson: Object,
    course: Object,
});

const form = useForm({});

const markComplete = () => {
    form.post(route('lessons.progress', props.lesson.id));
};
</script>

<template>
    <Head :title="lesson.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <Link :href="route('courses.show', course.id)" class="hover:text-primary-600 dark:hover:text-primary-400">{{ course.title }}</Link>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-gray-900 dark:text-gray-200">{{ lesson.title }}</span>
                    </div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        {{ lesson.title }}
                    </h2>
                </div>
                <Link :href="route('courses.lessons.index', course.id)">
                    <SecondaryButton>Back to Lessons</SecondaryButton>
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-4xl">
                <div class="overflow-hidden rounded-xl bg-white shadow-lg dark:bg-gray-800">
                    <div v-if="lesson.video_url" class="relative">
                        <div class="aspect-video w-full">
                            <iframe
                                :src="lesson.video_url"
                                class="h-full w-full"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="prose prose-gray max-w-none dark:prose-invert" v-html="lesson.content"></div>

                        <div v-if="lesson.quizzes?.length" class="mt-8 rounded-xl border border-primary-100 bg-primary-50 p-6 dark:border-primary-900 dark:bg-primary-900/30">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-100 dark:bg-primary-800">
                                    <svg class="h-5 w-5 text-primary-600 dark:text-primary-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-primary-800 dark:text-primary-200">Related {{ lesson.quizzes.length > 1 ? 'Quizzes' : 'Quiz' }}</p>
                                    <p class="text-sm text-primary-600 dark:text-primary-400">Test your knowledge of this lesson</p>
                                </div>
                            </div>
                            <div class="mt-4 space-y-2">
                                <Link
                                    v-for="quiz in lesson.quizzes"
                                    :key="quiz.id"
                                    :href="route('quizzes.show', quiz.id)"
                                    class="flex items-center justify-between rounded-lg bg-white px-4 py-3 text-sm font-medium text-primary-700 shadow-sm transition-colors hover:bg-primary-100 dark:bg-primary-800/50 dark:text-primary-200 dark:hover:bg-primary-800"
                                >
                                    <span>{{ quiz.title }}</span>
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </Link>
                            </div>
                        </div>

                        <div class="mt-8 flex items-center justify-between border-t border-gray-100 pt-6 dark:border-gray-700">
                            <div>
                                <Link
                                    v-if="lesson.prev"
                                    :href="route('courses.lessons.show', [course.id, lesson.prev.id])"
                                >
                                    <SecondaryButton>
                                        <span class="flex items-center gap-1">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                            </svg>
                                            {{ lesson.prev.title }}
                                        </span>
                                    </SecondaryButton>
                                </Link>
                            </div>

                            <div class="flex items-center gap-3">
                                <PrimaryButton @click="markComplete" :disabled="form.processing" class="!bg-green-600 hover:!bg-green-500 focus:!ring-green-500">
                                    <svg class="mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ form.processing ? 'Saving...' : 'Mark as Complete' }}
                                </PrimaryButton>
                            </div>

                            <div>
                                <Link
                                    v-if="lesson.next"
                                    :href="route('courses.lessons.show', [course.id, lesson.next.id])"
                                >
                                    <SecondaryButton>
                                        <span class="flex items-center gap-1">
                                            {{ lesson.next.title }}
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </span>
                                    </SecondaryButton>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
