<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useTranslations } from '@/lib/i18n';

withDefaults(
    defineProps<{
        projects?: Array<{ id: number; name: string }>;
    }>(),
    { projects: () => [] },
);

const { __ } = useTranslations();
</script>

<template>
    <Head :title="__('common.dashboard_title')" />
    <AppLayout :title="__('common.dashboard_title')" :projects="projects">
        <div class="rounded border border-neutral-200 bg-white p-4">
            <h2 class="mb-1 text-sm font-semibold text-neutral-900">
                {{ __('common.dashboard_title') }}
            </h2>
            <p class="text-neutral-500">{{ __('common.dashboard_subtitle') }}</p>
            <p class="mt-4 text-neutral-400">{{ __('common.dashboard_stub') }}</p>
        </div>
    </AppLayout>
</template>
