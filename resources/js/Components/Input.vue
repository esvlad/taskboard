<script setup lang="ts">
/**
 * Однострочное поле ввода.
 *
 * Props:
 * - modelValue: string
 * - label?: string
 * - error?: string
 * - type?: string (по умолчанию 'text')
 * - placeholder?: string
 * - id?: string
 * - required?: boolean
 * - autocomplete?: string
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
        type?: string;
        placeholder?: string;
        id?: string;
        required?: boolean;
        autocomplete?: string;
    }>(),
    {
        type: 'text',
        required: false,
    },
);

const generatedId = useId();
</script>

<template>
    <div class="flex flex-col gap-1">
        <label v-if="label" :for="id ?? generatedId" class="text-xs font-medium text-neutral-700">
            {{ label }}
            <span v-if="required" class="text-red-600">*</span>
        </label>
        <input
            :id="id ?? generatedId"
            v-model="model"
            :type="type"
            :placeholder="placeholder"
            :required="required"
            :autocomplete="autocomplete"
            class="w-full rounded border px-2.5 py-1.5 text-[13px] text-neutral-900 outline-none placeholder:text-neutral-400 focus:ring-2 focus:ring-neutral-300 disabled:bg-neutral-100"
            :class="error ? 'border-red-500' : 'border-neutral-300'"
        />
        <p v-if="error" class="text-xs text-red-600">{{ error }}</p>
    </div>
</template>
