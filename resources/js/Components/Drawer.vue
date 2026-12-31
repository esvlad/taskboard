<script setup lang="ts">
/**
 * Выдвижной блок справа (ширина 40% экрана).
 *
 * Props:
 * - show: boolean — отображать блок
 * - title?: string — заголовок
 *
 * Emits:
 * - close()
 *
 * Слоты: default (содержимое), footer (кнопки действий в линию).
 */
import { onBeforeUnmount, onMounted } from 'vue';

const props = withDefaults(
    defineProps<{
        show?: boolean;
        title?: string;
    }>(),
    {
        show: false,
        title: '',
    },
);

const emit = defineEmits<{
    close: [];
}>();

const onKeydown = (event: KeyboardEvent): void => {
    if (event.key === 'Escape' && props.show) {
        emit('close');
    }
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
    <Teleport to="body">
        <Transition name="drawer">
            <div v-if="show" class="fixed inset-0 z-40">
                <div class="absolute inset-0 bg-black/40" @click="emit('close')" />
                <aside
                    class="absolute top-0 right-0 flex h-full w-[40vw] min-w-[360px] max-w-full flex-col border-l border-neutral-200 bg-white shadow-2xl"
                >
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
                    <div
                        v-if="$slots.footer"
                        class="flex items-center justify-end gap-2 border-t border-neutral-200 px-4 py-3"
                    >
                        <slot name="footer" />
                    </div>
                </aside>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.drawer-enter-active,
.drawer-leave-active {
    transition: opacity 0.2s ease;
}

.drawer-enter-active aside,
.drawer-leave-active aside {
    transition: transform 0.25s ease;
}

.drawer-enter-from,
.drawer-leave-to {
    opacity: 0;
}

.drawer-enter-from aside,
.drawer-leave-to aside {
    transform: translateX(100%);
}
</style>
