<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    stats: Object,
    recentCourses: Array,
    recentEnrollments: Array,
});

const user = computed(() => usePage().props.auth.user);
const isAdmin = computed(() => user.value?.role === 'admin');

const statsCards = computed(() => [
    {
        label: 'Total Courses',
        value: props.stats?.total_courses ?? 0,
        icon: 'book-open',
        gradient: 'from-blue-500 to-blue-600',
    },
    {
        label: 'Enrolled Courses',
        value: props.stats?.enrolled_courses ?? 0,
        icon: 'academic-cap',
        gradient: 'from-emerald-500 to-emerald-600',
    },
    {
        label: 'Completed Lessons',
        value: props.stats?.completed_lessons ?? 0,
        icon: 'check-circle',
        gradient: 'from-violet-500 to-violet-600',
    },
    {
        label: 'Quiz Attempts',
        value: props.stats?.quiz_attempts ?? 0,
        icon: 'clipboard-list',
        gradient: 'from-amber-500 to-amber-600',
    },
]);

const adminStats = computed(() => [
    {
        label: 'Total Users',
        value: props.stats?.total_users ?? 0,
        icon: 'users',
        gradient: 'from-rose-500 to-rose-600',
    },
    {
        label: 'Total Enrollments',
        value: props.stats?.total_enrollments ?? 0,
        icon: 'user-group',
        gradient: 'from-cyan-500 to-cyan-600',
    },
    {
        label: 'Total Courses',
        value: props.stats?.total_courses ?? 0,
        icon: 'book-open',
        gradient: 'from-primary-500 to-primary-600',
    },
]);
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Welcome back, {{ user?.name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Here's what's happening with your learning journey.
                </p>
            </div>
        </template>

        <div class="space-y-8">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="card in statsCards"
                    :key="card.label"
                    class="glass-card"
                >
                    <div class="p-6">
                        <div
                            class="mb-4 inline-flex rounded-xl bg-gradient-to-br p-3 text-white shadow-lg"
                            :class="card.gradient"
                        >
                            <svg v-if="card.icon === 'book-open'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <svg v-else-if="card.icon === 'academic-cap'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                            <svg v-else-if="card.icon === 'check-circle'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <svg v-else-if="card.icon === 'clipboard-list'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            <svg v-else-if="card.icon === 'users'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <svg v-else-if="card.icon === 'user-group'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ card.value }}</p>
                        <p class="mt-1 text-sm font-medium text-gray-500 dark:text-gray-400">{{ card.label }}</p>
                    </div>
                </div>
            </div>

            <div v-if="isAdmin && stats?.total_users !== undefined" class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div
                    v-for="card in adminStats"
                    :key="card.label"
                    class="glass-card"
                >
                    <div class="p-6">
                        <div
                            class="mb-4 inline-flex rounded-xl bg-gradient-to-br p-3 text-white shadow-lg"
                            :class="card.gradient"
                        >
                            <svg v-if="card.icon === 'users'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <svg v-else-if="card.icon === 'user-group'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg v-else-if="card.icon === 'book-open'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ card.value }}</p>
                        <p class="mt-1 text-sm font-medium text-gray-500 dark:text-gray-400">{{ card.label }}</p>
                    </div>
                    <div class="absolute -bottom-6 -right-6 h-24 w-24 rounded-full opacity-5">
                        <div class="h-full w-full rounded-full bg-gradient-to-br" :class="card.gradient"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                <div class="glass-card">
                    <div class="flex items-center justify-between border-b border-gray-100/50 px-6 py-5 dark:border-gray-700/50">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">My Courses</h3>
                        <Link :href="route('courses.index')" class="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">
                            View All
                        </Link>
                    </div>
                    <div class="p-6">
                        <div v-if="recentCourses?.length" class="space-y-4">
                            <div
                                v-for="course in recentCourses"
                                :key="course.id"
                                class="group flex items-center gap-4 rounded-lg border border-gray-100 p-4 transition-all hover:border-primary-100 hover:shadow-sm dark:border-gray-700 dark:hover:border-primary-800"
                            >
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-primary-100 to-primary-50 text-lg font-bold text-primary-700 dark:from-primary-900 dark:to-primary-800 dark:text-primary-300">
                                    {{ course.title?.charAt(0) || '?' }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <Link
                                        :href="route('courses.show', course.id)"
                                        class="font-medium text-gray-900 hover:text-primary-600 dark:text-gray-100 dark:hover:text-primary-400"
                                    >
                                        {{ course.title }}
                                    </Link>
                                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                                        <span
                                            class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium"
                                            :class="course.status === 'published'
                                                ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300'
                                                : course.status === 'draft'
                                                    ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300'
                                                    : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'"
                                        >
                                            {{ course.status || 'N/A' }}
                                        </span>
                                    </p>
                                </div>
                                <svg class="h-5 w-5 shrink-0 text-gray-300 transition-transform group-hover:translate-x-0.5 group-hover:text-primary-500 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                        <div v-else class="flex flex-col items-center py-8 text-center">
                            <svg class="mb-3 h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">No courses yet</p>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Enroll in a course to get started.</p>
                            <Link :href="route('courses.index')" class="btn-primary mt-4 inline-flex items-center rounded-lg bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                Browse Courses
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="glass-card">
                    <div class="flex items-center justify-between border-b border-gray-100/50 px-6 py-5 dark:border-gray-700/50">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Recent Activity</h3>
                    </div>
                    <div class="p-6">
                        <div v-if="recentEnrollments?.length" class="space-y-4">
                            <div
                                v-for="enrollment in recentEnrollments"
                                :key="enrollment.id"
                                class="flex items-start gap-4 rounded-lg border border-gray-100 p-4 dark:border-gray-700"
                            >
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 dark:bg-emerald-900">
                                    <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <Link
                                        :href="route('courses.show', enrollment.course_id)"
                                        class="font-medium text-gray-900 hover:text-primary-600 dark:text-gray-100 dark:hover:text-primary-400"
                                    >
                                        {{ enrollment.course?.title || 'Unknown Course' }}
                                    </Link>
                                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                        Enrolled {{ enrollment.created_at }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div v-else class="flex flex-col items-center py-8 text-center">
                            <svg class="mb-3 h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">No recent activity</p>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Your learning activity will appear here.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
