<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    attempt: Object,
});
</script>

<template>
    <Head title="Attempt Detail" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Attempt Detail
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6">
                        <div class="mb-6">
                            <p class="text-2xl font-bold" :class="attempt.passed ? 'text-green-600' : 'text-red-600'">
                                Score: {{ attempt.score }}% - {{ attempt.passed ? 'Passed' : 'Failed' }}
                            </p>
                            <p class="text-gray-500 dark:text-gray-400">
                                Completed: {{ attempt.completed_at }}
                            </p>
                        </div>

                        <div v-if="attempt.quiz?.questions">
                            <div v-for="(question, index) in attempt.quiz.questions" :key="question.id" class="mb-6 rounded border p-4 dark:border-gray-600">
                                <p class="mb-2 font-medium text-gray-900 dark:text-gray-100">
                                    {{ index + 1 }}. {{ question.question_text }}
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Type: {{ question.type }} | Points: {{ question.points }}
                                </p>
                                <div v-if="question.type === 'multiple_choice' && question.options" class="mt-2">
                                    <div v-for="(option, i) in question.options" :key="i" class="py-1">
                                        {{ option }}
                                    </div>
                                </div>
                                <div v-if="question.type === 'true_false'" class="mt-2">
                                    True / False
                                </div>
                            </div>
                        </div>

                        <Link :href="route('quizzes.attempts.index', attempt.quiz_id)" class="text-blue-600 hover:underline dark:text-blue-400">
                            Back to Attempts
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
