<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const user = computed(() => usePage().props.auth.user);
const isAuthenticated = computed(() => !!user.value);
const isStudent = computed(() => user.value?.role === 'student');

const form = useForm({});

function submit() {
    form.post(route('become-instructor'));
}
</script>

<template>
    <Head title="Become an Instructor" />

    <AuthenticatedLayout v-if="isAuthenticated">
        <div class="mx-auto max-w-3xl text-center">
            <div class="glass-card p-12">
                <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-primary-100 to-primary-50 dark:from-primary-900 dark:to-primary-800">
                    <svg class="h-10 w-10 text-primary-600 dark:text-primary-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Become an Instructor</h1>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">
                    Share your knowledge with the world. Create courses, build your audience, and earn revenue.
                </p>

                <div v-if="isStudent" class="mt-8">
                    <form @submit.prevent="submit">
                        <button
                            type="submit"
                            class="btn-primary inline-flex items-center rounded-lg bg-primary-600 px-8 py-3 text-lg font-semibold text-white shadow-lg transition-all hover:bg-primary-500 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
                            :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                            :disabled="form.processing"
                        >
                            <svg class="-ml-1 mr-2 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            {{ form.processing ? 'Processing...' : 'Upgrade to Instructor' }}
                        </button>
                    </form>
                    <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">You can always switch back to a student account later.</p>
                </div>

                <div v-else class="mt-6">
                    <Link :href="route('dashboard')" class="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">
                        You are already an instructor. Go to Dashboard &rarr;
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>

    <div v-else class="min-h-screen bg-white dark:bg-gray-900">
        <div class="relative overflow-hidden bg-gradient-to-br from-primary-600 via-primary-700 to-primary-900">
            <nav class="relative z-10 border-b border-white/10">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <Link href="/" class="flex items-center space-x-2">
                            <svg class="h-8 w-8 text-white" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="32" height="32" rx="8" fill="currentColor" opacity="0.2"/>
                                <path d="M16 6L6 12v8l10 6 10-6v-8L16 6z" stroke="currentColor" stroke-width="2" fill="none"/>
                                <path d="M16 18a4 4 0 100-8 4 4 0 000 8z" stroke="currentColor" stroke-width="2" fill="none"/>
                            </svg>
                            <span class="text-xl font-extrabold tracking-tight text-white">EduLearn</span>
                        </Link>
                        <div class="flex items-center gap-4">
                            <Link href="/login" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Log in</Link>
                            <Link href="/register" class="rounded-lg bg-white/20 px-4 py-2 text-sm font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/30">Get Started</Link>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="relative z-10 mx-auto max-w-4xl px-4 py-24 text-center sm:px-6 lg:px-8">
                <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Share Your Knowledge<br/>
                    <span class="text-primary-200">Inspire the World</span>
                </h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg text-primary-100">
                    Join thousands of instructors who are teaching students worldwide. Create courses, build your brand, and earn income doing what you love.
                </p>
                <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <Link href="/register" class="rounded-lg bg-white px-8 py-3 text-lg font-semibold text-primary-700 shadow-lg transition-all hover:bg-primary-50 hover:shadow-xl">Start Teaching Today</Link>
                    <Link href="/courses" class="rounded-lg border border-white/30 px-8 py-3 text-lg font-semibold text-white transition-colors hover:bg-white/10">Browse Courses</Link>
                </div>
            </div>

            <div class="absolute -left-20 -top-20 h-72 w-72 rounded-full bg-primary-400/20 blur-3xl"></div>
            <div class="absolute -bottom-16 -right-16 h-96 w-96 rounded-full bg-primary-300/10 blur-3xl"></div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Why Become an Instructor?</h2>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Everything you need to create and sell courses online.</p>
            </div>

            <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="group rounded-2xl border border-gray-200 p-8 transition-all hover:border-primary-200 hover:shadow-lg dark:border-gray-700 dark:hover:border-primary-800">
                    <div class="mb-4 inline-flex rounded-xl bg-gradient-to-br from-primary-100 to-primary-50 p-3 text-primary-600 dark:from-primary-900 dark:to-primary-800 dark:text-primary-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Create Courses</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Design and publish your own courses with our easy-to-use course builder.</p>
                </div>
                <div class="group rounded-2xl border border-gray-200 p-8 transition-all hover:border-primary-200 hover:shadow-lg dark:border-gray-700 dark:hover:border-primary-800">
                    <div class="mb-4 inline-flex rounded-xl bg-gradient-to-br from-primary-100 to-primary-50 p-3 text-primary-600 dark:from-primary-900 dark:to-primary-800 dark:text-primary-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Grow Your Audience</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Reach thousands of students worldwide and build your teaching community.</p>
                </div>
                <div class="group rounded-2xl border border-gray-200 p-8 transition-all hover:border-primary-200 hover:shadow-lg dark:border-gray-700 dark:hover:border-primary-800">
                    <div class="mb-4 inline-flex rounded-xl bg-gradient-to-br from-primary-100 to-primary-50 p-3 text-primary-600 dark:from-primary-900 dark:to-primary-800 dark:text-primary-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Earn Revenue</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Monetize your expertise with flexible pricing and earn from your courses.</p>
                </div>
                <div class="group rounded-2xl border border-gray-200 p-8 transition-all hover:border-primary-200 hover:shadow-lg dark:border-gray-700 dark:hover:border-primary-800">
                    <div class="mb-4 inline-flex rounded-xl bg-gradient-to-br from-primary-100 to-primary-50 p-3 text-primary-600 dark:from-primary-900 dark:to-primary-800 dark:text-primary-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Quality Tools</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Access analytics, quizzes, assignments, and certificates for your students.</p>
                </div>
            </div>

            <div class="mt-24 text-center">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Ready to Get Started?</h2>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-400">Join our community of instructors and start making an impact today.</p>
                <Link href="/register" class="btn-primary mt-8 inline-flex items-center rounded-lg bg-primary-600 px-8 py-3 text-lg font-semibold text-white shadow-lg transition-all hover:bg-primary-500 hover:shadow-xl">Create Your Account</Link>
            </div>
        </div>

        <footer class="border-t border-gray-200 dark:border-gray-700">
            <div class="mx-auto max-w-7xl px-4 py-8 text-center sm:px-6 lg:px-8">
                <p class="text-sm text-gray-500 dark:text-gray-400">&copy; {{ new Date().getFullYear() }} EduLearn. All rights reserved.</p>
            </div>
        </footer>
    </div>
</template>
