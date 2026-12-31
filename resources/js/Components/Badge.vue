<script setup lang="ts">
/**
 * Небольшой бейдж (например, тип карточки).
 *
 * Props:
 * - variant: 'default' | 'task' | 'note' | 'success' | 'warning' | 'danger'
 *
 * Слот: default — текст бейджа.
 */
withDefaults(
    defineProps<{
        variant?: 'default' | 'task' | 'note' | 'success' | 'warning' | 'danger';
    }>(),
    { variant: 'default' },
);
</script>

<template>
    <span
        class="inline-flex items-center rounded px-1.5 py-0.5 text-[11px] font-medium whitespace-nowrap"
        :class="{
            'bg-neutral-100 text-neutral-700': variant === 'default',
            'bg-blue-100 text-blue-800': variant === 'task',
            'bg-amber-100 text-amber-800': variant === 'note',
            'bg-green-100 text-green-800': variant === 'success',
            'bg-yellow-100 text-yellow-800': variant === 'warning',
            'bg-red-100 text-red-800': variant === 'danger',
        }"
    >
        <slot />
    </span>
</template>
