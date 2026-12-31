<script setup lang="ts">
/**
 * Кнопка интерфейса.
 *
 * Props:
 * - variant: 'primary' | 'secondary' | 'danger' | 'ghost' (по умолчанию 'primary')
 * - size: 'sm' | 'md' (по умолчанию 'md')
 * - type: 'button' | 'submit' | 'reset' (по умолчанию 'button')
 * - disabled: boolean
 *
 * Emits:
 * - click(event: MouseEvent)
 */
import { computed } from 'vue';
import { cn } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        variant?: 'primary' | 'secondary' | 'danger' | 'ghost';
        size?: 'sm' | 'md';
        type?: 'button' | 'submit' | 'reset';
        disabled?: boolean;
    }>(),
    {
        variant: 'primary',
        size: 'md',
        type: 'button',
        disabled: false,
    },
);

const emit = defineEmits<{
    click: [event: MouseEvent];
}>();

const classes = computed(() =>
    cn(
        'inline-flex items-center justify-center gap-1.5 rounded border font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-neutral-400 disabled:cursor-not-allowed disabled:opacity-50',
        props.size === 'sm' ? 'px-2 py-1 text-xs' : 'px-3 py-1.5 text-[13px]',
        {
            'border-neutral-900 bg-neutral-900 text-white hover:bg-neutral-800':
                props.variant === 'primary',
            'border-neutral-300 bg-white text-neutral-800 hover:bg-neutral-50':
                props.variant === 'secondary',
            'border-red-600 bg-red-600 text-white hover:bg-red-700':
                props.variant === 'danger',
            'border-transparent bg-transparent text-neutral-600 hover:bg-neutral-100':
                props.variant === 'ghost',
        },
    ),
);
</script>

<template>
    <button
        :type="type"
        :disabled="disabled"
        :class="classes"
        @click="emit('click', $event)"
    >
        <slot />
    </button>
</template>
