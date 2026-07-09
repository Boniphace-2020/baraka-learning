<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    quiz: Object,
    attempts: Array,
});
</script>

<template>
    <Head :title="`Attempts - ${quiz.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Attempts: {{ quiz.title }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6">
                        <div v-if="attempts.length">
                            <div v-for="attempt in attempts" :key="attempt.id" class="mb-4 rounded border p-4 dark:border-gray-600">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                            Score: {{ attempt.score }}%
                                        </p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ attempt.passed ? 'Passed' : 'Failed' }}
                                            &middot; {{ attempt.completed_at }}
                                        </p>
                                    </div>
                                    <Link :href="route('quizzes.attempts.show', attempt.id)" class="text-blue-600 hover:underline dark:text-blue-400">
                                        View Details
                                    </Link>
                                </div>
                            </div>
                        </div>
                        <p v-else class="text-gray-500 dark:text-gray-400">No attempts yet.</p>
                        <Link :href="route('courses.quizzes.show', [quiz.course_id, quiz.id])" class="mt-4 inline-block text-blue-600 hover:underline dark:text-blue-400">
                            Back to Quiz
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
