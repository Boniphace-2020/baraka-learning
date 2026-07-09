<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    courses: { type: Object, required: true },
    categories: { type: Array, default: () => [] },
});

const auth = computed(() => usePage().props.auth);
const user = computed(() => auth.value?.user || null);

const search = ref('');
const selectedCategory = ref('');

const filteredCourses = computed(() => {
    let data = props.courses.data || [];
    if (search.value) {
        const q = search.value.toLowerCase();
        data = data.filter(c => c.title.toLowerCase().includes(q) || (c.instructor?.name || '').toLowerCase().includes(q));
    }
    if (selectedCategory.value) {
        data = data.filter(c => c.category_id == selectedCategory.value);
    }
    return data;
});

const pageInfo = computed(() => ({
    prev: props.courses.prev_page_url,
    next: props.courses.next_page_url,
    current: props.courses.current_page,
    last: props.courses.last_page,
}));

function formatPrice(price) {
    return '$' + parseFloat(price).toFixed(2);
}
</script>

<template>
    <Head title="Browse Courses" />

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
                    <Link :href="route('become-instructor')" class="text-sm font-medium text-white/70 hover:text-white transition-colors">Teach</Link>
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
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Browse Courses
                    </h1>
                    <p class="section-subtitle mx-auto mt-4 max-w-2xl !text-primary-200">
                        Discover expert-led courses to advance your skills and career.
                    </p>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:px-8">
            <div class="-mt-8 mb-10 flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-xl ring-1 ring-gray-100 dark:bg-gray-800 dark:ring-gray-700 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search courses or instructors..."
                        class="w-full rounded-xl border-0 bg-gray-50 py-3.5 pl-11 pr-4 text-sm text-gray-900 placeholder-gray-400 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-500 dark:bg-gray-700 dark:text-gray-100 dark:ring-gray-600 dark:placeholder-gray-500"
                    />
                </div>
                <select
                    v-model="selectedCategory"
                    class="w-full rounded-xl border-0 bg-gray-50 py-3.5 pl-4 pr-10 text-sm text-gray-900 ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-500 dark:bg-gray-700 dark:text-gray-100 dark:ring-gray-600 sm:w-56"
                >
                    <option value="">All Categories</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                </select>
            </div>

            <div v-if="filteredCourses.length === 0" class="py-20 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <p class="mt-4 text-lg font-medium text-gray-500 dark:text-gray-400">No courses found</p>
                <p class="mt-1 text-sm text-gray-400 dark:text-gray-500">Try adjusting your search or filter.</p>
            </div>

            <div v-else class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="course in filteredCourses"
                    :key="course.id"
                    class="glass-card card-hover group flex flex-col"
                >
                    <Link :href="route('courses.show', course.id)" class="block">
                        <div class="relative flex h-48 items-center justify-center bg-gradient-to-br from-primary-500 to-primary-700">
                            <span class="select-none text-6xl font-bold text-white/20">{{ course.title.charAt(0) }}</span>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    </Link>
                    <div class="flex flex-1 flex-col p-5">
                        <div class="mb-3 flex items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-primary-50 px-2.5 py-0.5 text-xs font-medium text-primary-700 dark:bg-primary-900/50 dark:text-primary-300">
                                {{ course.category?.name || 'Uncategorized' }}
                            </span>
                            <span
                                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                :class="course.status === 'published' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-900/50 dark:text-amber-300'"
                            >
                                {{ course.status }}
                            </span>
                        </div>
                        <Link :href="route('courses.show', course.id)" class="group-hover:text-primary-600">
                            <h3 class="text-lg font-semibold leading-snug text-gray-900 transition-colors dark:text-gray-100">
                                {{ course.title }}
                            </h3>
                        </Link>
                        <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">
                            {{ course.instructor?.name || 'Unknown Instructor' }}
                        </p>
                        <div class="mt-auto flex items-center justify-between pt-4">
                            <span class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                {{ formatPrice(course.price) }}
                            </span>
                            <Link
                                :href="route('courses.show', course.id)"
                                class="btn-outline !px-4 !py-2 text-xs"
                            >
                                View Course
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <nav v-if="pageInfo.last > 1" class="mt-12 flex items-center justify-between border-t border-gray-200 pt-6 dark:border-gray-700">
                <Link
                    v-if="pageInfo.prev"
                    :href="pageInfo.prev"
                    class="btn-secondary !px-5 !py-2.5 text-sm"
                >
                    <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Previous
                </Link>
                <span v-else class="invisible btn-secondary !px-5 !py-2.5 text-sm">Previous</span>
                <span class="text-sm font-medium text-gray-600 dark:text-gray-400">
                    Page {{ pageInfo.current }} of {{ pageInfo.last }}
                </span>
                <Link
                    v-if="pageInfo.next"
                    :href="pageInfo.next"
                    class="btn-secondary !px-5 !py-2.5 text-sm"
                >
                    Next
                    <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </Link>
                <span v-else class="invisible btn-secondary !px-5 !py-2.5 text-sm">Next</span>
            </nav>
        </div>
    </div>
</template>
