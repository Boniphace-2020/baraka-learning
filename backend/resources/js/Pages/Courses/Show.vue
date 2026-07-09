<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    course: { type: Object, required: true },
    lessons: { type: Array, default: () => [] },
    quizzes: { type: Array, default: () => [] },
    instructor: { type: Object, default: null },
});

const auth = computed(() => usePage().props.auth);
const user = computed(() => auth.value?.user || null);

const isEnrolled = computed(() => {
    if (!user.value) return false;
    return props.course.enrollments?.some(e => e.user_id === user.value.id);
});

const isOwner = computed(() => {
    if (!user.value) return false;
    return user.value.id === props.course.user_id || user.value.role === 'admin';
});

const displayLessons = computed(() => props.lessons?.length ? props.lessons : (props.course.lessons || []));
const displayQuizzes = computed(() => props.quizzes?.length ? props.quizzes : (props.course.quizzes || []));
const displayInstructor = computed(() => props.instructor || props.course.instructor || null);

function formatPrice(price) {
    return '$' + parseFloat(price).toFixed(2);
}
</script>

<template>
    <Head :title="course.title + ' — EduLearn'" />

    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <nav class="border-b border-white/10 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center space-x-2">
                    <svg class="h-7 w-7 text-white" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="32" height="32" rx="8" fill="currentColor" opacity="0.2"/>
                        <path d="M16 6L6 12v8l10 6 10-6v-8L16 6z" stroke="currentColor" stroke-width="2" fill="none"/>
                        <path d="M16 18a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-width="2" fill="none"/>
                    </svg>
                    <span class="text-lg font-bold tracking-tight text-white">EduLearn</span>
                </Link>
                <div class="flex items-center gap-4">
                    <Link :href="route('courses.index')" class="text-sm font-medium text-white/70 hover:text-white transition-colors">Courses</Link>
                    <template v-if="user">
                        <Link :href="route('dashboard')" class="text-sm font-medium text-white/70 hover:text-white transition-colors">Dashboard</Link>
                        <Link :href="route('logout')" method="post" as="button" class="rounded-lg bg-white/20 px-3 py-1.5 text-sm font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/30">Log Out</Link>
                    </template>
                    <template v-else>
                        <Link :href="route('login')" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Log in</Link>
                        <Link :href="route('register')" class="rounded-lg bg-white/20 px-3 py-1.5 text-sm font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/30">Get Started</Link>
                    </template>
                </div>
            </div>
        </nav>
        <div class="bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid gap-8 lg:grid-cols-3 lg:items-end">
                    <div class="lg:col-span-2">
                        <div class="mb-3 flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-white backdrop-blur">
                                {{ course.category?.name || 'Uncategorized' }}
                            </span>
                            <span
                                class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium backdrop-blur"
                                :class="course.status === 'published' ? 'bg-emerald-400/20 text-emerald-200' : 'bg-amber-400/20 text-amber-200'"
                            >
                                {{ course.status }}
                            </span>
                        </div>
                        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
                            {{ course.title }}
                        </h1>
                        <div v-if="displayInstructor" class="mt-4 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/20 text-sm font-semibold text-white">
                                {{ displayInstructor.name.charAt(0).toUpperCase() }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-white">{{ displayInstructor.name }}</p>
                                <p class="text-xs text-primary-200">Instructor</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-6 backdrop-blur lg:text-right dark:bg-gray-800/50">
                        <p class="text-4xl font-bold text-white">{{ formatPrice(course.price) }}</p>
                        <div class="mt-4 flex flex-col gap-3 lg:items-end">
                            <Link
                                v-if="user && !isEnrolled"
                                :href="route('courses.enroll', course.id)"
                                method="post"
                                as="button"
                                class="btn-primary w-full lg:w-auto"
                            >
                                Enroll Now
                            </Link>
                            <Link
                                v-if="user && isEnrolled"
                                :href="route('courses.show', course.id)"
                                class="btn-primary w-full lg:w-auto !bg-emerald-500 hover:!bg-emerald-400"
                            >
                                Continue Learning
                            </Link>
                            <div v-if="isOwner" class="mt-2 flex gap-2">
                                <Link
                                    :href="route('courses.manage')"
                                    class="btn-outline !border-white/40 !text-white hover:!bg-white/10 !px-4 !py-2 text-xs"
                                >
                                    Manage Course
                                </Link>
                                <Link
                                    :href="route('courses.edit', course.id)"
                                    class="btn-outline !border-white/40 !text-white hover:!bg-white/10 !px-4 !py-2 text-xs"
                                >
                                    Edit
                                </Link>
                            </div>
                        </div>
                        <p v-if="!user" class="mt-4 text-sm text-primary-200">
                            <Link :href="route('login')" class="font-medium text-white underline hover:text-primary-100">Log in</Link>
                            to enroll in this course.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-8">
                    <div class="card p-8">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">About This Course</h2>
                        <p class="mt-4 leading-relaxed text-gray-600 dark:text-gray-400">
                            {{ course.description || 'No description provided.' }}
                        </p>
                    </div>

                    <div class="card p-8">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Lessons</h2>
                        <div v-if="displayLessons.length" class="mt-6 space-y-3">
                            <div
                                v-for="lesson in displayLessons"
                                :key="lesson.id"
                                class="flex items-center gap-4 rounded-xl border border-gray-100 bg-gray-50 p-4 transition-colors hover:border-primary-200 hover:bg-primary-50/50 dark:border-gray-700 dark:bg-gray-800/50 dark:hover:border-primary-700 dark:hover:bg-primary-900/20"
                            >
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-100 text-sm font-bold text-primary-700 dark:bg-primary-900 dark:text-primary-300">
                                    {{ lesson.order_number || lesson.order || displayLessons.indexOf(lesson) + 1 }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ lesson.title }}</p>
                                    <p v-if="lesson.duration" class="text-xs text-gray-500 dark:text-gray-400">{{ lesson.duration }}</p>
                                </div>
                                <span
                                    v-if="lesson.status"
                                    class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="lesson.status === 'published' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300'"
                                >
                                    {{ lesson.status }}
                                </span>
                            </div>
                        </div>
                        <p v-else class="mt-4 text-sm text-gray-500 dark:text-gray-400">No lessons have been added yet.</p>
                    </div>

                    <div class="card p-8">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Quizzes</h2>
                        <div v-if="displayQuizzes.length" class="mt-6 space-y-3">
                            <div
                                v-for="quiz in displayQuizzes"
                                :key="quiz.id"
                                class="flex items-center gap-4 rounded-xl border border-gray-100 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50"
                            >
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-sm font-bold text-amber-700 dark:bg-amber-900 dark:text-amber-300">
                                    Q
                                </span>
                                <p class="font-medium text-gray-900 dark:text-gray-100">{{ quiz.title }}</p>
                            </div>
                        </div>
                        <p v-else class="mt-4 text-sm text-gray-500 dark:text-gray-400">No quizzes have been added yet.</p>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-1">
                    <div class="card p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Course Details</h3>
                        <dl class="mt-5 space-y-4 divide-y divide-gray-100 dark:divide-gray-700">
                            <div class="flex items-center justify-between pt-4 first:pt-0">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Status</dt>
                                <dd>
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                        :class="course.status === 'published' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300'"
                                    >
                                        {{ course.status }}
                                    </span>
                                </dd>
                            </div>
                            <div class="flex items-center justify-between pt-4">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Category</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ course.category?.name || '—' }}</dd>
                            </div>
                            <div class="flex items-center justify-between pt-4">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Lessons</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ displayLessons.length }}</dd>
                            </div>
                            <div class="flex items-center justify-between pt-4">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Quizzes</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ displayQuizzes.length }}</dd>
                            </div>
                            <div v-if="course.created_at" class="flex items-center justify-between pt-4">
                                <dt class="text-sm text-gray-500 dark:text-gray-400">Created</dt>
                                <dd class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ new Date(course.created_at).toLocaleDateString() }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div v-if="user && !isEnrolled" class="card p-6">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Ready to start learning? Enroll now to get full access to all lessons and quizzes.
                        </p>
                        <Link
                            :href="route('courses.enroll', course.id)"
                            method="post"
                            as="button"
                            class="btn-primary mt-4 w-full"
                        >
                            Enroll Now — {{ formatPrice(course.price) }}
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
