<script setup lang="ts">
/**
 * Аватар пользователя с инициалами.
 *
 * Props:
 * - name: string — полное имя (инициалы вычисляются автоматически)
 * - size?: 'sm' | 'md' | 'lg'
 * - online?: boolean — показывать индикатор «в сети»
 */
import { computed } from 'vue';
import Dot from '@/Components/Dot.vue';

const props = withDefaults(
    defineProps<{
        name: string;
        size?: 'sm' | 'md' | 'lg';
        online?: boolean;
    }>(),
    { size: 'md', online: false },
);

const initials = computed(() => {
    const parts = props.name.trim().split(/\s+/).filter(Boolean);

    return parts
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase() ?? '')
        .join('');
});

const sizeClasses = computed(() =>
    props.size === 'sm'
        ? 'h-6 w-6 text-[10px]'
        : props.size === 'lg'
          ? 'h-10 w-10 text-sm'
          : 'h-8 w-8 text-xs',
);
</script>

<template>
    <span class="relative inline-flex shrink-0">
        <span
            class="inline-flex items-center justify-center rounded-full bg-neutral-600 font-medium text-white"
            :class="sizeClasses"
        >
            {{ initials || '?' }}
        </span>
        <Dot v-if="online" class="absolute right-0 bottom-0" :online="true" />
    </span>
</template>
