<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Select from '@/Components/Select.vue';
import Textarea from '@/Components/Textarea.vue';
import { useTranslations } from '@/lib/i18n';

type PermissionRow = {
    role: string;
    role_label: string;
    can_upload: boolean;
};

type FolderRow = {
    id: number;
    name: string;
    parent_id: number | null;
    depth: number;
    permissions: PermissionRow[];
    can_upload: boolean;
    can_manage: boolean;
};

type FileRow = {
    id: number;
    name: string;
    original_name: string;
    folder_id: number | null;
    folder_name: string;
    uploaded_by_name: string;
    created_at: string | null;
    can_request_deletion: boolean;
    can_delete: boolean;
};

type DeletionRequestRow = {
    id: number;
    file_id: number;
    file_name: string;
    user_name: string;
    reason: string;
    status: string;
    status_label: string;
    decided_by_name: string | null;
    decided_at: string | null;
    can_decide: boolean;
};

type RoleOption = {
    value: string;
    label: string;
};

const props = defineProps<{
    project: { id: number; name: string };
    folders: FolderRow[];
    files: FileRow[];
    roles: RoleOption[];
    deletion_requests: DeletionRequestRow[];
    can_manage_folders: boolean;
    can_manage_requests: boolean;
    can_view_archive: boolean;
}>();

const { __ } = useTranslations();

const rootFolder = computed(() => props.folders.find((folder) => folder.parent_id === null) ?? null);

const createFolderForm = useForm({
    name: '',
    parent_id: rootFolder.value?.id ?? '',
});

const renameTarget = ref<FolderRow | null>(null);
const renameForm = useForm({ name: '' });

const permissionsTarget = ref<FolderRow | null>(null);
const permissionsForm = useForm<{ permissions: Record<string, boolean> }>({
    permissions: {},
});

const uploadForm = useForm<{ folder_id: string | number; file: File | null }>({
    folder_id: '',
    file: null,
});

const requestTarget = ref<FileRow | null>(null);
const requestForm = useForm({ reason: '' });

const uploadableFolders = computed(() => props.folders.filter((folder) => folder.can_upload));

if (uploadableFolders.value.length > 0) {
    uploadForm.folder_id = uploadableFolders.value[0].id;
}

const folderOptions = computed(() =>
    props.folders.map((folder) => ({
        value: folder.id,
        label: `${'— '.repeat(folder.depth)}${folder.name}`,
    })),
);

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

const createFolder = (): void => {
    createFolderForm.post(`/projects/${props.project.id}/files/folders`, {
        preserveScroll: true,
        onSuccess: () => createFolderForm.reset('name'),
    });
};

const openRename = (folder: FolderRow): void => {
    renameTarget.value = folder;
    renameForm.name = folder.name;
    renameForm.clearErrors();
};

const submitRename = (): void => {
    if (!renameTarget.value) {
        return;
    }

    renameForm.put(`/projects/${props.project.id}/files/folders/${renameTarget.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            renameTarget.value = null;
        },
    });
};

const openPermissions = (folder: FolderRow): void => {
    permissionsTarget.value = folder;
    const map: Record<string, boolean> = {};
    for (const permission of folder.permissions) {
        map[permission.role] = permission.can_upload;
    }
    permissionsForm.permissions = map;
    permissionsForm.clearErrors();
};

const submitPermissions = (): void => {
    if (!permissionsTarget.value) {
        return;
    }

    permissionsForm.put(
        `/projects/${props.project.id}/files/folders/${permissionsTarget.value.id}/permissions`,
        {
            preserveScroll: true,
            onSuccess: () => {
                permissionsTarget.value = null;
            },
        },
    );
};

const onFileChange = (event: Event): void => {
    const target = event.target as HTMLInputElement;
    uploadForm.file = target.files?.[0] ?? null;
};

const submitUpload = (): void => {
    uploadForm.post(`/projects/${props.project.id}/files/upload`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => uploadForm.reset('file'),
    });
};

const openRequest = (file: FileRow): void => {
    requestTarget.value = file;
    requestForm.reason = '';
    requestForm.clearErrors();
};

const submitRequest = (): void => {
    if (!requestTarget.value) {
        return;
    }

    requestForm.post(`/projects/${props.project.id}/files/${requestTarget.value.id}/deletion-request`, {
        preserveScroll: true,
        onSuccess: () => {
            requestTarget.value = null;
            requestForm.reset();
        },
    });
};

const decideRequest = (item: DeletionRequestRow, status: 'approved' | 'rejected'): void => {
    router.patch(
        `/projects/${props.project.id}/files/deletion-requests/${item.id}`,
        { status },
        { preserveScroll: true },
    );
};

const deleteFile = (file: FileRow): void => {
    if (!window.confirm(__('comments.delete_confirm'))) {
        return;
    }

    router.delete(`/projects/${props.project.id}/files/${file.id}`, { preserveScroll: true });
};
</script>

<template>
    <Head :title="__('files.title')" />
    <AppLayout :title="__('files.title')">
        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold">{{ project.name }}</h2>
                    <p class="text-xs text-neutral-500">{{ __('files.title') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <Link
                        v-if="can_view_archive"
                        :href="`/projects/${project.id}/files/archive`"
                        class="text-xs text-blue-700 hover:underline"
                    >
                        {{ __('files.archive_tab') }}
                    </Link>
                    <Link :href="`/projects/${project.id}`" class="text-xs text-blue-700 hover:underline">
                        {{ __('files.back_to_project') }}
                    </Link>
                </div>
            </div>

            <section class="rounded border border-neutral-200 bg-white p-4">
                <h3 class="mb-3 text-sm font-semibold">{{ __('files.folders') }}</h3>

                <ul class="flex flex-col divide-y divide-neutral-100">
                    <li
                        v-for="folder in folders"
                        :key="folder.id"
                        class="flex flex-wrap items-center justify-between gap-2 py-2"
                    >
                        <span :style="{ paddingLeft: `${folder.depth * 16}px` }" class="text-[13px]">
                            {{ folder.name }}
                        </span>
                        <span v-if="can_manage_folders" class="flex gap-2">
                            <Button size="sm" variant="secondary" @click="openRename(folder)">
                                {{ __('files.folder_rename') }}
                            </Button>
                            <Button size="sm" variant="secondary" @click="openPermissions(folder)">
                                {{ __('files.permissions') }}
                            </Button>
                        </span>
                    </li>
                </ul>

                <form
                    v-if="can_manage_folders"
                    class="mt-4 flex flex-wrap items-end gap-2 border-t border-neutral-100 pt-3"
                    @submit.prevent="createFolder"
                >
                    <div class="min-w-52 flex-1">
                        <Input
                            v-model="createFolderForm.name"
                            :label="__('files.folder_name')"
                            :error="createFolderForm.errors.name"
                            required
                        />
                    </div>
                    <div class="min-w-52">
                        <Select
                            v-model="createFolderForm.parent_id"
                            :label="__('files.folder_parent')"
                            :options="folderOptions"
                            :error="createFolderForm.errors.parent_id"
                        />
                    </div>
                    <Button type="submit" size="sm" :disabled="createFolderForm.processing">
                        {{ __('files.folder_create') }}
                    </Button>
                </form>
            </section>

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
                        <input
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
                                <td class="px-2 py-2">
                                    <span class="flex flex-wrap gap-2">
                                        <Button
                                            v-if="file.can_request_deletion"
                                            size="sm"
                                            variant="secondary"
                                            @click="openRequest(file)"
                                        >
                                            {{ __('files.request_deletion') }}
                                        </Button>
                                        <Button
                                            v-if="file.can_delete"
                                            size="sm"
                                            variant="danger"
                                            @click="deleteFile(file)"
                                        >
                                            {{ __('files.delete_file') }}
                                        </Button>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section v-if="can_manage_requests" class="rounded border border-neutral-200 bg-white p-4">
                <h3 class="mb-3 text-sm font-semibold">{{ __('files.deletion_requests') }}</h3>

                <p v-if="deletion_requests.length === 0" class="text-xs text-neutral-500">
                    {{ __('files.deletion_requests_empty') }}
                </p>

                <div v-else class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-neutral-200 text-xs text-neutral-500">
                            <tr>
                                <th class="px-2 py-2 font-medium">{{ __('files.deletion_file') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.deletion_user') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.deletion_reason_col') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.deletion_status') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.deletion_decided') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('files.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="item in deletion_requests"
                                :key="item.id"
                                class="border-b border-neutral-100 last:border-b-0"
                            >
                                <td class="px-2 py-2">{{ item.file_name }}</td>
                                <td class="px-2 py-2 text-neutral-600">{{ item.user_name }}</td>
                                <td class="px-2 py-2 text-neutral-600">{{ item.reason }}</td>
                                <td class="px-2 py-2">{{ item.status_label }}</td>
                                <td class="px-2 py-2 text-xs text-neutral-600">
                                    <span v-if="item.decided_at">
                                        {{ item.decided_by_name }} · {{ formatDate(item.decided_at) }}
                                    </span>
                                    <span v-else>—</span>
                                </td>
                                <td class="px-2 py-2">
                                    <span v-if="item.can_decide" class="flex gap-2">
                                        <Button size="sm" @click="decideRequest(item, 'approved')">
                                            {{ __('files.deletion_approve') }}
                                        </Button>
                                        <Button size="sm" variant="secondary" @click="decideRequest(item, 'rejected')">
                                            {{ __('files.deletion_reject') }}
                                        </Button>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <Modal
            :show="renameTarget !== null"
            :title="__('files.folder_rename')"
            @close="renameTarget = null"
        >
            <Input
                v-model="renameForm.name"
                :label="__('files.folder_name')"
                :error="renameForm.errors.name"
                required
            />
            <template #footer>
                <Button variant="secondary" @click="renameTarget = null">{{ __('files.cancel') }}</Button>
                <Button :disabled="renameForm.processing" @click="submitRename">{{ __('files.save') }}</Button>
            </template>
        </Modal>

        <Modal
            :show="permissionsTarget !== null"
            :title="__('files.permissions')"
            @close="permissionsTarget = null"
        >
            <p class="mb-3 text-xs text-neutral-500">{{ __('files.permissions_hint') }}</p>
            <div class="flex flex-col gap-2">
                <label
                    v-for="permission in permissionsTarget?.permissions ?? []"
                    :key="permission.role"
                    class="flex items-center gap-2 text-[13px]"
                >
                    <input
                        v-model="permissionsForm.permissions[permission.role]"
                        type="checkbox"
                        class="h-3.5 w-3.5"
                    />
                    {{ permission.role_label }}
                </label>
            </div>
            <template #footer>
                <Button variant="secondary" @click="permissionsTarget = null">{{ __('files.cancel') }}</Button>
                <Button :disabled="permissionsForm.processing" @click="submitPermissions">
                    {{ __('files.save') }}
                </Button>
            </template>
        </Modal>

        <Modal
            :show="requestTarget !== null"
            :title="__('files.request_deletion')"
            @close="requestTarget = null"
        >
            <Textarea
                v-model="requestForm.reason"
                :label="__('files.deletion_reason')"
                :placeholder="__('files.deletion_reason_placeholder')"
                :error="requestForm.errors.reason"
                :rows="3"
                required
            />
            <template #footer>
                <Button variant="secondary" @click="requestTarget = null">{{ __('files.cancel') }}</Button>
                <Button :disabled="requestForm.processing" @click="submitRequest">
                    {{ __('files.deletion_request_submit') }}
                </Button>
            </template>
        </Modal>
    </AppLayout>
</template>
