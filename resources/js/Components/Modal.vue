<script setup lang="ts">
/**
 * Модальное окно.
 *
 * Props:
 * - show: boolean — отображать окно
 * - title?: string — заголовок
 *
 * Emits:
 * - close()
 *
 * Слоты: default (содержимое), footer (кнопки действий).
 */
withDefaults(
    defineProps<{
        show?: boolean;
        title?: string;
    }>(),
    { show: false, title: '' },
);

const emit = defineEmits<{
    close: [];
}>();
</script>

<template>
    <Teleport to="body">
        <div
            v-if="show"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
            @click.self="emit('close')"
        >
            <div class="flex max-h-[90vh] w-full max-w-2xl flex-col rounded-lg bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-neutral-200 px-4 py-3">
                    <h2 class="text-sm font-semibold text-neutral-900">{{ title }}</h2>
                    <button
                        type="button"
                        class="text-neutral-500 hover:text-neutral-900"
                        aria-label="Закрыть"
                        @click="emit('close')"
                    >
                        ✕
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto p-4 text-[13px]">
                    <slot />
                </div>
                <div v-if="$slots.footer" class="flex justify-end gap-2 border-t border-neutral-200 px-4 py-3">
                    <slot name="footer" />
                </div>
            </div>
        </div>
    </Teleport>
</template>
