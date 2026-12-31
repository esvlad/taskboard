<script setup lang="ts">
/**
 * Всплывающее уведомление в правом верхнем углу.
 *
 * Props:
 * - show: boolean
 * - message: string
 * - type?: 'success' | 'error' | 'info'
 *
 * Emits:
 * - close()
 */
withDefaults(
    defineProps<{
        show?: boolean;
        message?: string;
        type?: 'success' | 'error' | 'info';
    }>(),
    { show: false, message: '', type: 'info' },
);

const emit = defineEmits<{
    close: [];
}>();
</script>

<template>
    <Teleport to="body">
        <div
            v-if="show"
            class="fixed top-4 right-4 z-[60] flex max-w-md items-start gap-3 rounded-lg border-2 px-4 py-3 text-[16px] shadow-lg"
            :class="{
                'border-green-500 bg-green-100 text-green-900': type === 'success',
                'border-red-500 bg-red-100 text-red-900': type === 'error',
                'border-neutral-400 bg-white text-neutral-800': type === 'info',
            }"
            role="status"
        >
            <span class="flex-1">{{ message }}</span>
            <button
                type="button"
                class="text-neutral-600 hover:text-neutral-900"
                aria-label="Закрыть"
                @click="emit('close')"
            >
                ✕
            </button>
        </div>
    </Teleport>
</template>
