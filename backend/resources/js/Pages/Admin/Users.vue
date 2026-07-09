<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    users: Object,
});

const form = useForm({
    role: '',
});

function updateRole(userId, role) {
    form.role = role;
    form.patch(route('admin.users.update-role', userId), {
        preserveScroll: true,
    });
}

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user?')) {
        form.delete(route('admin.users.destroy', userId), {
            preserveScroll: true,
        });
    }
}
</script>

<template>
    <Head title="Manage Users" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">Manage Users</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">View and manage all platform users.</p>
            </div>
        </template>

        <div class="glass-card">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-700">
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Name</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Email</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Role</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Joined</th>
                            <th class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50/50 dark:hover:bg-gray-800/50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-semibold text-primary-700 dark:bg-primary-900 dark:text-primary-300">
                                        {{ user.name?.charAt(0)?.toUpperCase() || '?' }}
                                    </div>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">{{ user.name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ user.email }}</td>
                            <td class="px-6 py-4">
                                <select
                                    :value="user.role"
                                    @change="updateRole(user.id, ($event.target).value)"
                                    class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"
                                >
                                    <option value="student">Student</option>
                                    <option value="instructor">Instructor</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ user.created_at }}</td>
                            <td class="px-6 py-4">
                                <button
                                    @click="deleteUser(user.id)"
                                    class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/50"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="users.links?.length > 3" class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">
                <div class="flex flex-wrap items-center gap-2">
                    <Link
                        v-for="(link, i) in users.links"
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
