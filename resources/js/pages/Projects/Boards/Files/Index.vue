<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import Select from '@/Components/Select.vue';
import { useTranslations } from '@/lib/i18n';

type FolderRow = {
    id: number;
    name: string;
    parent_id: number | null;
    depth: number;
    can_upload: boolean;
};

type FileRow = {
    id: number;
    name: string;
    original_name: string;
    folder_id: number | null;
    folder_name: string;
    uploaded_by_name: string;
    created_at: string | null;
};

const props = defineProps<{
    project: { id: number; name: string };
    board: { id: number; name: string };
    folders: FolderRow[];
    files: FileRow[];
}>();

const { __ } = useTranslations();

const uploadableFolders = computed(() => props.folders.filter((folder) => folder.can_upload));

const uploadForm = useForm<{ folder_id: string | number; file: File | null }>({
    folder_id: '',
    file: null,
});

if (uploadableFolders.value.length > 0) {
    uploadForm.folder_id = uploadableFolders.value[0].id;
}

const uploadFolderOptions = computed(() =>
    uploadableFolders.value.map((folder) => ({
        value: folder.id,
        label: `${'— '.repeat(folder.depth)}${folder.name}`,
    })),
);

const formatDate = (value: string | null): string => {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleString('ru-RU');
};

const onFileChange = (event: Event): void => {
    const target = event.target as HTMLInputElement;
    uploadForm.file = target.files?.[0] ?? null;
};

const submitUpload = (): void => {
    uploadForm.post(`/projects/${props.project.id}/boards/${props.board.id}/files/upload`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => uploadForm.reset('file'),
    });
};
</script>

<template>
    <Head :title="__('boards.files_title')" />
    <AppLayout :title="__('boards.files_title')">
        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold">{{ board.name }}</h2>
                    <p class="text-xs text-neutral-500">{{ __('boards.files_title') }} · {{ project.name }}</p>
                </div>
                <Link
                    :href="`/projects/${project.id}/boards/${board.id}`"
                    class="text-xs text-blue-700 hover:underline"
                >
                    {{ __('boards.back_to_board') }}
                </Link>
            </div>

            <section v-if="uploadableFolders.length > 0" class="rounded border border-neutral-200 bg-white p-4">
                <h3 class="mb-3 text-sm font-semibold">{{ __('files.upload') }}</h3>
                <form class="flex flex-wrap items-end gap-2" @submit.prevent="submitUpload">
                    <div class="min-w-52">
                        <Select
                            v-model="uploadForm.folder_id"
                            :label="__('files.upload_folder')"
                            :options="uploadFolderOptions"
                            :error="uploadForm.errors.folder_id"
                        />
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-medium text-neutral-700">{{ __('files.file_name') }}</label>
                        <input type="file" class="text-[13px]" @change="onFileChange" />
                        <p v-if="uploadForm.errors.file" class="text-xs text-red-600">{{ uploadForm.errors.file }}</p>
                    </div>
                    <Button type="submit" size="sm" :disabled="uploadForm.processing || !uploadForm.file">
                        {{ __('files.upload_submit') }}
                    </Button>
                </form>
            </section>

            <section class="rounded border border-neutral-200 bg-white p-4">
                <h3 class="mb-3 text-sm font-semibold">{{ __('files.files') }}</h3>

                <p v-if="files.length === 0" class="text-xs text-neutral-500">
                    {{ __('files.files_empty') }}
                </p>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-neutral-200 text-xs text-neutral-500">
                            <tr>
                                <th class="px-2 py-2 font-medium">{{ __('files.file_name') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.file_folder') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.file_uploader') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.file_created_at') }}</th>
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
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
