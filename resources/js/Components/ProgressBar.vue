<script setup lang="ts">
/**
 * Полоса прогресса (0–100%).
 *
 * Props:
 * - value: number — процент выполнения (0–100)
 * - showLabel?: boolean — показывать подпись с процентом
 */
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        value?: number;
        showLabel?: boolean;
    }>(),
    { value: 0, showLabel: false },
);

const percent = computed(() => Math.min(100, Math.max(0, Math.round(props.value))));
</script>

<template>
    <div class="flex items-center gap-2">
        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-neutral-200">
            <div
                class="h-full rounded-full bg-blue-600 transition-all"
                :style="{ width: `${percent}%` }"
            />
        </div>
        <span v-if="showLabel" class="text-[11px] text-neutral-500">{{ percent }}%</span>
    </div>
</template>
