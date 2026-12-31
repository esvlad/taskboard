<script setup lang="ts">
/**
 * Индикатор статуса «онлайн».
 *
 * Props:
 * - online: boolean — пользователь в сети
 * - title?: string — всплывающая подсказка
 */
withDefaults(
    defineProps<{
        online?: boolean;
        title?: string;
    }>(),
    { online: false, title: '' },
);
</script>

<template>
    <span
        class="inline-block h-2.5 w-2.5 rounded-full border border-white"
        :class="online ? 'bg-green-500' : 'bg-neutral-400'"
        :title="title || undefined"
    />
</template>
