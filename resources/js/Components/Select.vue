<script setup lang="ts">
/**
 * Выпадающий список.
 *
 * Props:
 * - modelValue: string | number
 * - options: Array<{ value: string | number; label: string }>
 * - label?: string
 * - error?: string
 * - placeholder?: string
 * - id?: string
 * - disabled?: boolean
 *
 * Emits:
 * - update:modelValue(value: string | number)
 */
import { useId } from 'vue';

export type SelectOption = {
    value: string | number;
    label: string;
};

const model = defineModel<string | number>({ default: '' });

defineProps<{
    options: SelectOption[];
    label?: string;
    error?: string;
    placeholder?: string;
    id?: string;
    disabled?: boolean;
}>();

const generatedId = useId();
</script>

<template>
    <div class="flex flex-col gap-1">
        <label v-if="label" :for="id ?? generatedId" class="text-xs font-medium text-neutral-700">
            {{ label }}
        </label>
        <select
            :id="id ?? generatedId"
            v-model="model"
            :disabled="disabled"
            class="w-full rounded border bg-white px-2 py-1.5 text-[13px] text-neutral-900 outline-none focus:ring-2 focus:ring-neutral-300 disabled:bg-neutral-100"
            :class="error ? 'border-red-500' : 'border-neutral-300'"
        >
            <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
            <option v-for="option in options" :key="option.value" :value="option.value">
                {{ option.label }}
            </option>
        </select>
        <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
    </div>
</template>
