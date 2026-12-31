<script setup lang="ts">
/**
 * Компонент вложений: дерево папок, список файлов и загрузка через FileService.
 *
 * Props:
 * - fileableType: 'project' | 'board' | 'card'
 * - fileableId: number
 * - files: массив файлов (id, name, original_name, folder_id, created_at, uploaded_by_name)
 * - folders: плоское дерево папок (id, name, depth)
 * - canUpload: boolean — показывать форму загрузки
 * - canView: boolean — показывать раздел целиком (для наблюдателя false)
 */
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';
import { useTranslations } from '@/lib/i18n';

type FileRow = {
    id: number;
    name: string;
    original_name: string;
    folder_id: number | null;
    created_at: string | null;
    uploaded_by_name: string;
};

type FolderRow = {
    id: number;
    name: string;
    depth: number;
};

const props = defineProps<{
    fileableType: 'project' | 'board' | 'card';
    fileableId: number;
    files: FileRow[];
    folders: FolderRow[];
    canUpload: boolean;
    canView: boolean;
}>();

const { __ } = useTranslations();

const fileInput = ref<HTMLInputElement | null>(null);

const uploadForm = useForm<{
    fileable_type: string;
    fileable_id: number;
    file: File | null;
}>({
    fileable_type: props.fileableType,
    fileable_id: props.fileableId,
    file: null,
});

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
    uploadForm.post('/files', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            uploadForm.reset('file');

            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
};
</script>

<template>
    <section v-if="canView" class="flex flex-col gap-3 text-[13px]">
        <h3 class="text-sm font-semibold">{{ __('files.attachments_title') }}</h3>

        <div v-if="folders.length > 0">
            <p class="mb-1 text-xs font-medium text-neutral-700">{{ __('files.folders') }}</p>
            <ul class="flex flex-col gap-0.5 text-xs text-neutral-600">
                <li
                    v-for="folder in folders"
                    :key="folder.id"
                    :style="{ paddingLeft: `${folder.depth * 16}px` }"
                >
                    {{ folder.name }}
                </li>
            </ul>
        </div>

        <p v-if="files.length === 0" class="text-xs text-neutral-500">
            {{ __('files.attachments_empty') }}
        </p>

        <ul v-else class="flex flex-col divide-y divide-neutral-100 rounded border border-neutral-200 bg-white">
            <li
                v-for="file in files"
                :key="file.id"
                class="flex flex-wrap items-center justify-between gap-2 px-2.5 py-1.5"
            >
                <span class="min-w-0 truncate">{{ file.name }}</span>
                <span class="text-xs text-neutral-500">
                    {{ file.uploaded_by_name || '—' }} · {{ formatDate(file.created_at) }}
                </span>
            </li>
        </ul>

        <form
            v-if="canUpload"
            class="flex flex-wrap items-end gap-2 rounded border border-neutral-200 bg-white p-2.5"
            @submit.prevent="submitUpload"
        >
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium text-neutral-700">{{ __('files.file_name') }}</label>
                <input
                    ref="fileInput"
                    type="file"
                    class="text-[13px]"
                    @change="onFileChange"
                />
                <p v-if="uploadForm.errors.file" class="text-xs text-red-600">{{ uploadForm.errors.file }}</p>
            </div>
            <Button type="submit" size="sm" :disabled="uploadForm.processing || !uploadForm.file">
                {{ __('files.upload_submit') }}
            </Button>
        </form>
    </section>
</template>
