<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-gradient-to-br from-primary-600 to-primary-900 px-4 py-12 sm:px-6 lg:px-8">
        <div class="absolute -left-20 -top-20 h-72 w-72 rounded-full bg-primary-400/20 blur-3xl"></div>
        <div class="absolute -bottom-16 -right-16 h-96 w-96 rounded-full bg-primary-300/10 blur-3xl"></div>
        <div class="absolute left-1/3 top-1/4 h-48 w-48 rounded-full bg-primary-500/15 blur-2xl"></div>
        <div class="absolute bottom-1/4 right-1/4 h-40 w-40 rounded-full bg-white/5 blur-2xl"></div>

        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <Link href="/" class="inline-flex items-center gap-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/20 backdrop-blur">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-white">EduLearn</span>
                </Link>
            </div>

            <div class="rounded-2xl border border-white/20 bg-white/90 p-8 shadow-2xl backdrop-blur-xl dark:bg-gray-800/90 dark:border-gray-700/30">
                <slot />
            </div>

            <p class="mt-6 text-center text-xs text-primary-200">
                &copy; {{ new Date().getFullYear() }} EduLearn. All rights reserved.
            </p>
        </div>
    </div>
</template>
