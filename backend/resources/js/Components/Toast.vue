<script setup>
import { onMounted } from 'vue';

const props = defineProps({
    message: { type: String, required: true },
    type: { type: String, default: 'success' },
});

const emit = defineEmits(['close']);

onMounted(() => {
    setTimeout(() => emit('close'), 4000);
});
</script>

<template>
    <div
        class="pointer-events-auto flex items-center gap-3 rounded-2xl border px-5 py-4 shadow-2xl backdrop-blur-xl transition-all duration-500 animate-slide-in"
        :class="type === 'success'
            ? 'border-green-200/50 bg-green-50/90 text-green-800 dark:border-green-800/30 dark:bg-green-900/80 dark:text-green-200'
            : 'border-red-200/50 bg-red-50/90 text-red-800 dark:border-red-800/30 dark:bg-red-900/80 dark:text-red-200'"
    >
        <div
            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full"
            :class="type === 'success' ? 'bg-green-100 dark:bg-green-800' : 'bg-red-100 dark:bg-red-800'"
        >
            <svg v-if="type === 'success'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>
        <p class="text-sm font-medium">{{ message }}</p>
        <button @click="emit('close')" class="ml-auto shrink-0 opacity-60 hover:opacity-100 transition-opacity">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</template>

<style scoped>
@keyframes slide-in {
    from { opacity: 0; transform: translateX(100%) scale(0.95); }
    to { opacity: 1; transform: translateX(0) scale(1); }
}
.animate-slide-in {
    animation: slide-in 0.3s ease-out;
}
</style>
