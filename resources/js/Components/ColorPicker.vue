<script setup lang="ts">
/**
 * Выбор цвета (HEX) для статусов и меток.
 *
 * Props:
 * - modelValue: string — HEX-цвет вида #rrggbb
 *
 * Emits:
 * - update:modelValue(value: string)
 */
const model = defineModel<string>({ default: '#6b7280' });

const presets = [
    '#6b7280',
    '#2563eb',
    '#0891b2',
    '#16a34a',
    '#ca8a04',
    '#ea580c',
    '#dc2626',
    '#9333ea',
];
</script>

<template>
    <div class="flex flex-col gap-1.5">
        <div class="flex items-center gap-2">
            <input
                v-model="model"
                type="color"
                class="h-8 w-10 cursor-pointer rounded border border-neutral-300 bg-white p-0.5"
                aria-label="Цвет"
            />
            <input
                v-model="model"
                type="text"
                maxlength="7"
                class="w-24 rounded border border-neutral-300 px-2 py-1.5 font-mono text-[13px] uppercase outline-none focus:ring-2 focus:ring-neutral-300"
                placeholder="#000000"
            />
        </div>
        <div class="flex flex-wrap gap-1">
            <button
                v-for="preset in presets"
                :key="preset"
                type="button"
                class="h-5 w-5 rounded border"
                :class="model.toLowerCase() === preset ? 'border-neutral-900 ring-2 ring-neutral-300' : 'border-neutral-200'"
                :style="{ backgroundColor: preset }"
                :aria-label="preset"
                @click="model = preset"
            />
        </div>
    </div>
</template>
