<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    courses: Object,
});

const form = useForm({});

function deleteCourse(courseId) {
    if (confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
        form.delete(route('admin.courses.destroy', courseId), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="Manage Courses" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Manage Courses</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">View and manage all courses on the platform.</p>
            </div>
        </template>

        <div class="glass-card">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Title</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Instructor</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Category</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Lessons</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Enrollments</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Status</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <tr v-for="course in courses.data" :key="course.id" class="hover:bg-gray-50/50 dark:hover:bg-gray-800/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-primary-100 to-primary-50 text-sm font-bold text-primary-700 dark:from-primary-900 dark:to-primary-800 dark:text-primary-300">
                                        {{ course.title?.charAt(0) || '?' }}
                                    </div>
                                    <div class="min-w-0">
                                        <Link :href="route('courses.show', course.id)" class="font-medium text-gray-900 hover:text-primary-600 dark:text-gray-100 dark:hover:text-primary-400">
                                            {{ course.title }}
                                        </Link>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">${{ course.price }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ course.instructor?.name || 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ course.category?.name || 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ course.lessons_count ?? 0 }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ course.enrollments_count ?? 0 }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="course.status === 'published' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : course.status === 'draft' ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300'">
                                    {{ course.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Link :href="route('courses.show', course.id)" class="rounded-lg px-3 py-1.5 text-xs font-medium text-primary-600 transition-colors hover:bg-primary-50 dark:text-primary-400 dark:hover:bg-primary-900/50">View</Link>
                                    <button @click="deleteCourse(course.id)" class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/50">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="courses.links?.length > 3" class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">
                <div class="flex flex-wrap items-center gap-2">
                    <Link
                        v-for="(link, i) in courses.links"
                        :key="i"
                        :href="link.url || '#'"
                        :class="['rounded-lg px-3 py-1.5 text-sm font-medium transition-colors', link.active ? 'bg-primary-600 text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700']"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
