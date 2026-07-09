<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    stats: Object,
    recentUsers: Array,
    recentCourses: Array,
    recentEnrollments: Array,
});

const statCards = [
    { label: 'Total Users', value: props.stats?.total_users ?? 0, icon: 'users', gradient: 'from-blue-500 to-blue-600' },
    { label: 'Instructors', value: props.stats?.total_instructors ?? 0, icon: 'academic-cap', gradient: 'from-emerald-500 to-emerald-600' },
    { label: 'Students', value: props.stats?.total_students ?? 0, icon: 'user-group', gradient: 'from-violet-500 to-violet-600' },
    { label: 'Courses', value: props.stats?.total_courses ?? 0, icon: 'book-open', gradient: 'from-amber-500 to-amber-600' },
    { label: 'Enrollments', value: props.stats?.total_enrollments ?? 0, icon: 'clipboard-list', gradient: 'from-rose-500 to-rose-600' },
    { label: 'Published', value: props.stats?.published_courses ?? 0, icon: 'check-circle', gradient: 'from-cyan-500 to-cyan-600' },
];
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Admin Dashboard</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Overview of the platform.</p>
            </div>
        </template>

        <div class="space-y-8">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
                <div v-for="card in statCards" :key="card.label" class="glass-card">
                    <div class="p-5">
                        <div class="mb-3 inline-flex rounded-xl bg-gradient-to-br p-3 text-white shadow-lg" :class="card.gradient">
                            <svg v-if="card.icon === 'users'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <svg v-else-if="card.icon === 'academic-cap'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                            <svg v-else-if="card.icon === 'user-group'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg v-else-if="card.icon === 'book-open'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <svg v-else-if="card.icon === 'clipboard-list'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            <svg v-else-if="card.icon === 'check-circle'" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ card.value }}</p>
                        <p class="mt-1 text-sm font-medium text-gray-500 dark:text-gray-400">{{ card.label }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <div class="glass-card lg:col-span-2">
                    <div class="flex items-center justify-between border-b border-gray-100/50 px-6 py-5 dark:border-gray-700/50">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Recent Courses</h3>
                        <Link :href="route('admin.courses')" class="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">View All</Link>
                    </div>
                    <div class="p-6">
                        <div v-if="recentCourses?.length" class="space-y-4">
                            <div v-for="course in recentCourses" :key="course.id" class="flex items-center gap-4 rounded-lg border border-gray-100 p-4 dark:border-gray-700">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-primary-100 to-primary-50 text-base font-bold text-primary-700 dark:from-primary-900 dark:to-primary-800 dark:text-primary-300">
                                    {{ course.title?.charAt(0) || '?' }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium text-gray-900 dark:text-gray-100">{{ course.title }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">by {{ course.instructor?.name || 'Unknown' }} &middot; {{ course.category?.name || 'Uncategorized' }}</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="course.status === 'published' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : course.status === 'draft' ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'">
                                    {{ course.status }}
                                </span>
                            </div>
                        </div>
                        <p v-else class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">No courses yet.</p>
                    </div>
                </div>

                <div class="glass-card">
                    <div class="flex items-center justify-between border-b border-gray-100/50 px-6 py-5 dark:border-gray-700/50">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Recent Users</h3>
                        <Link :href="route('admin.users')" class="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">View All</Link>
                    </div>
                    <div class="p-6">
                        <div v-if="recentUsers?.length" class="space-y-4">
                            <div v-for="user in recentUsers" :key="user.id" class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-semibold text-primary-700 dark:bg-primary-900 dark:text-primary-300">
                                    {{ user.name?.charAt(0)?.toUpperCase() || '?' }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">{{ user.name }}</p>
                                    <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ user.email }}</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-medium capitalize"
                                    :class="user.role === 'admin' ? 'bg-purple-100 text-purple-700 dark:bg-purple-900 dark:text-purple-300' : user.role === 'instructor' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'">
                                    {{ user.role }}
                                </span>
                            </div>
                        </div>
                        <p v-else class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">No users yet.</p>
                    </div>
                </div>
            </div>

            <div class="glass-card">
                <div class="flex items-center justify-between border-b border-gray-100/50 px-6 py-5 dark:border-gray-700/50">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Recent Enrollments</h3>
                </div>
                <div class="p-6">
                    <div v-if="recentEnrollments?.length" class="space-y-4">
                        <div v-for="enrollment in recentEnrollments" :key="enrollment.id" class="flex items-center gap-4 rounded-lg border border-gray-100 p-4 dark:border-gray-700">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 dark:bg-emerald-900">
                                <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ enrollment.user?.name }} enrolled in {{ enrollment.course?.title || 'Unknown Course' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ enrollment.created_at }}</p>
                            </div>
                        </div>
                    </div>
                    <p v-else class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">No enrollments yet.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
