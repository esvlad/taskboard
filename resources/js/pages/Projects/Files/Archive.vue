<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import { useTranslations } from '@/lib/i18n';

type ArchiveFileRow = {
    id: number;
    name: string;
    original_name: string;
    folder_id: number | null;
    folder_name: string;
    uploaded_by_name: string;
    created_at: string | null;
    deleted_at: string | null;
};

const props = defineProps<{
    project: { id: number; name: string };
    files: ArchiveFileRow[];
}>();

const { __ } = useTranslations();

const formatDate = (value: string | null): string => {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleString('ru-RU');
};

const restore = (file: ArchiveFileRow): void => {
    router.patch(
        `/projects/${props.project.id}/files/archive/${file.id}/restore`,
        {},
        { preserveScroll: true },
    );
};
</script>

<template>
    <Head :title="__('files.archive_title')" />
    <AppLayout :title="__('files.archive_title')">
        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold">{{ project.name }}</h2>
                    <p class="text-xs text-neutral-500">{{ __('files.archive_title') }}</p>
                </div>
                <Link :href="`/projects/${project.id}/files`" class="text-xs text-blue-700 hover:underline">
                    {{ __('files.archive_back') }}
                </Link>
            </div>

            <section class="rounded border border-neutral-200 bg-white p-4">
                <p v-if="files.length === 0" class="text-xs text-neutral-500">
                    {{ __('files.archive_empty') }}
                </p>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-neutral-200 text-xs text-neutral-500">
                            <tr>
                                <th class="px-2 py-2 font-medium">{{ __('files.file_name') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.file_folder') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.file_uploader') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.file_created_at') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.archive_deleted_at') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="file in files"
                                :key="file.id"
                                class="border-b border-neutral-100 last:border-b-0"
                            >
                                <td class="px-2 py-2">{{ file.name }}</td>
                                <td class="px-2 py-2 text-neutral-600">{{ file.folder_name }}</td>
                                <td class="px-2 py-2 text-neutral-600">{{ file.uploaded_by_name || '—' }}</td>
                                <td class="px-2 py-2 whitespace-nowrap text-neutral-600">{{ formatDate(file.created_at) }}</td>
                                <td class="px-2 py-2 whitespace-nowrap text-neutral-600">{{ formatDate(file.deleted_at) }}</td>
                                <td class="px-2 py-2">
                                    <Button size="sm" @click="restore(file)">
                                        {{ __('files.archive_restore') }}
                                    </Button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
