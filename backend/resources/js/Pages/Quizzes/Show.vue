<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    course: {
        type: Object,
        required: true,
    },
    quiz: {
        type: Object,
        required: true,
    },
    previousAttempts: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    answers: {},
});

const submit = () => {
    const payload = {
        quiz_id: props.quiz.id,
        answers: Object.entries(form.answers).map(([questionId, answer]) => ({
            question_id: Number(questionId),
            answer,
        })),
    };

    form.post(route('quizzes.attempts.store', props.quiz.id), {
        data: payload,
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};

const hasAttempted = props.previousAttempts && props.previousAttempts.length > 0;
</script>

<template>
    <Head :title="quiz.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <Link :href="route('courses.show', course.id)" class="hover:text-primary-600 dark:hover:text-primary-400">{{ course.title }}</Link>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-gray-900 dark:text-gray-200">{{ quiz.title }}</span>
                    </div>
                    <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        {{ quiz.title }}
                    </h2>
                </div>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-4xl space-y-6">
                <div v-if="hasAttempted" class="overflow-hidden rounded-xl bg-white shadow-lg dark:bg-gray-800">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
                        <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-gray-100">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Previous Attempts
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div
                                v-for="attempt in previousAttempts"
                                :key="attempt.id"
                                class="flex items-center justify-between rounded-lg border border-gray-100 p-4 dark:border-gray-700"
                            >
                                <div class="flex items-center gap-4">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full text-sm font-bold"
                                        :class="attempt.passed
                                            ? 'bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-400'
                                            : 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-400'"
                                    >
                                        {{ attempt.score }}%
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                            Score: {{ attempt.score }}%
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ attempt.completed_at }}</p>
                                    </div>
                                </div>
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="attempt.passed
                                        ? 'bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-400'
                                        : 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-400'"
                                >
                                    {{ attempt.passed ? 'Passed' : 'Failed' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl bg-white shadow-lg dark:bg-gray-800">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ quiz.title }}</h3>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ quiz.description }}</p>
                            </div>
                            <div class="rounded-lg bg-primary-50 px-4 py-2 text-center dark:bg-primary-900/30">
                                <p class="text-xs font-medium text-primary-600 dark:text-primary-400">Passing Score</p>
                                <p class="text-lg font-bold text-primary-700 dark:text-primary-300">{{ quiz.passing_score }}%</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <form @submit.prevent="submit">
                            <div class="space-y-8">
                                <div
                                    v-for="(question, index) in quiz.questions"
                                    :key="question.id"
                                    class="rounded-xl border border-gray-100 p-5 dark:border-gray-700"
                                >
                                    <div class="mb-4 flex items-start justify-between">
                                        <h4 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                            <span class="mr-2 inline-flex h-7 w-7 items-center justify-center rounded-full bg-primary-100 text-xs font-bold text-primary-700 dark:bg-primary-900 dark:text-primary-300">
                                                {{ index + 1 }}
                                            </span>
                                            {{ question.question_text }}
                                        </h4>
                                        <span class="ml-2 shrink-0 rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-400">
                                            {{ question.points }} pts
                                        </span>
                                    </div>

                                    <div v-if="question.type === 'multiple_choice'" class="space-y-2">
                                        <label
                                            v-for="option in question.options"
                                            :key="option"
                                            class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 p-3.5 transition-all hover:border-primary-300 hover:bg-primary-50/50 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50 dark:border-gray-600 dark:hover:border-primary-600 dark:hover:bg-primary-900/20 dark:has-[:checked]:border-primary-500 dark:has-[:checked]:bg-primary-900/30"
                                        >
                                            <input
                                                type="radio"
                                                :name="`question_${question.id}`"
                                                :value="option"
                                                v-model="form.answers[question.id]"
                                                class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-900 dark:focus:ring-primary-600"
                                            />
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ option }}</span>
                                        </label>
                                    </div>

                                    <div v-else-if="question.type === 'true_false'" class="grid grid-cols-2 gap-3">
                                        <label
                                            class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border-2 p-5 text-center transition-all hover:border-primary-400 hover:bg-primary-50/50 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50 dark:border-gray-600 dark:hover:border-primary-600 dark:hover:bg-primary-900/20 dark:has-[:checked]:border-primary-500 dark:has-[:checked]:bg-primary-900/30"
                                        >
                                            <input
                                                type="radio"
                                                :name="`question_${question.id}`"
                                                value="True"
                                                v-model="form.answers[question.id]"
                                                class="sr-only"
                                            />
                                            <svg class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span class="text-base font-semibold text-gray-800 dark:text-gray-200">True</span>
                                        </label>
                                        <label
                                            class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border-2 p-5 text-center transition-all hover:border-red-400 hover:bg-red-50/50 has-[:checked]:border-red-500 has-[:checked]:bg-red-50 dark:border-gray-600 dark:hover:border-red-600 dark:hover:bg-red-900/20 dark:has-[:checked]:border-red-500 dark:has-[:checked]:bg-red-900/30"
                                        >
                                            <input
                                                type="radio"
                                                :name="`question_${question.id}`"
                                                value="False"
                                                v-model="form.answers[question.id]"
                                                class="sr-only"
                                            />
                                            <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            <span class="text-base font-semibold text-gray-800 dark:text-gray-200">False</span>
                                        </label>
                                    </div>

                                    <div v-else-if="question.type === 'essay'">
                                        <textarea
                                            v-model="form.answers[question.id]"
                                            rows="5"
                                            class="block w-full rounded-lg border-gray-200 shadow-sm transition-colors placeholder:text-gray-400 focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:placeholder:text-gray-500 dark:focus:border-primary-500"
                                            placeholder="Write your answer here..."
                                        ></textarea>
                                    </div>

                                    <InputError :message="form.errors[`answers.${index}.answer`]" class="mt-2" />
                                </div>
                            </div>

                            <div class="mt-8 flex items-center justify-between border-t border-gray-100 pt-6 dark:border-gray-700">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ quiz.questions?.length || 0 }} question{{ quiz.questions?.length !== 1 ? 's' : '' }}
                                </p>
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    <svg v-if="form.processing" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                                    </svg>
                                    <svg v-else class="mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Submit Answers
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
