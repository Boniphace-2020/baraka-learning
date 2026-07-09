<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DangerButton from '@/Components/DangerButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    course: {
        type: Object,
        required: true,
    },
    quizzes: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <Head :title="`${course.title} - Quizzes`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    {{ course.title }} - Quizzes
                </h2>
                <Link :href="route('courses.quizzes.create', course.id)">
                    <PrimaryButton>Create Quiz</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="quizzes.length === 0" class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-center text-gray-500 dark:text-gray-400">
                        No quizzes yet.
                    </div>
                </div>

                <div v-for="quiz in quizzes" :key="quiz.id" class="mb-4 overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="flex items-center justify-between p-6">
                        <div class="flex-1">
                            <Link :href="route('courses.quizzes.show', [course.id, quiz.id])" class="text-lg font-semibold text-gray-900 hover:underline dark:text-gray-100">
                                {{ quiz.title }}
                            </Link>
                            <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-600 dark:text-gray-400">
                                <span>Passing Score: {{ quiz.passing_score }}%</span>
                                <span>Questions: {{ quiz.questions_count ?? 0 }}</span>
                                <span>Attempts: {{ quiz.attempts_count ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link :href="route('courses.quizzes.edit', [course.id, quiz.id])">
                                <PrimaryButton>Edit</PrimaryButton>
                            </Link>
                            <Link :href="route('courses.quizzes.destroy', [course.id, quiz.id])" method="delete" as="button" @click.prevent="(e) => { if (confirm('Delete this quiz?')) $el.click() }">
                                <DangerButton>Delete</DangerButton>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
