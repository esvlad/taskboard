<script setup lang="ts">
/**
 * Всплывающее уведомление.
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
            class="fixed right-4 bottom-4 z-50 flex max-w-sm items-start gap-3 rounded-lg border px-3 py-2 text-[13px] shadow-lg"
            :class="{
                'border-green-300 bg-green-50 text-green-900': type === 'success',
                'border-red-300 bg-red-50 text-red-900': type === 'error',
                'border-neutral-300 bg-white text-neutral-800': type === 'info',
            }"
            role="status"
        >
            <span class="flex-1">{{ message }}</span>
            <button
                type="button"
                class="text-neutral-500 hover:text-neutral-900"
                aria-label="Закрыть"
                @click="emit('close')"
            >
                ✕
            </button>
        </div>
    </Teleport>
</template>
