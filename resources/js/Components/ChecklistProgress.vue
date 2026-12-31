<script setup lang="ts">
import { computed } from 'vue';
import ProgressBar from '@/Components/ProgressBar.vue';
import { useTranslations } from '@/lib/i18n';

const props = defineProps<{
    done: number;
    total: number;
}>();

const { __ } = useTranslations();

const percent = computed(() =>
    props.total > 0 ? Math.round((props.done / props.total) * 100) : 0,
);
</script>

<template>
    <div class="flex flex-col gap-1">
        <ProgressBar :value="percent" show-label />
        <span class="text-[11px] text-neutral-500">
            {{ __('checklists.progress', { done, total }) }}
        </span>
    </div>
</template>
