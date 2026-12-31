<script setup lang="ts">
/**
 * Многострочное поле ввода.
 *
 * Props:
 * - modelValue: string
 * - label?: string
 * - error?: string
 * - placeholder?: string
 * - rows?: number (по умолчанию 3)
 * - id?: string
 *
 * Emits:
 * - update:modelValue(value: string)
 */
import { useId } from 'vue';

const model = defineModel<string>({ default: '' });

withDefaults(
    defineProps<{
        label?: string;
        error?: string;
        placeholder?: string;
        rows?: number;
        id?: string;
    }>(),
    { rows: 3 },
);

const generatedId = useId();
</script>

<template>
    <div class="flex flex-col gap-1">
        <label v-if="label" :for="id ?? generatedId" class="text-xs font-medium text-neutral-700">
            {{ label }}
        </label>
        <textarea
            :id="id ?? generatedId"
            v-model="model"
            :rows="rows"
            :placeholder="placeholder"
            class="w-full resize-y rounded border px-2.5 py-1.5 text-[13px] text-neutral-900 outline-none placeholder:text-neutral-400 focus:ring-2 focus:ring-neutral-300"
            :class="error ? 'border-red-500' : 'border-neutral-300'"
        />
        <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
    </div>
</template>
