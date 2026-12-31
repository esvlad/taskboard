<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Attachments from '@/Components/Attachments.vue';
import Button from '@/Components/Button.vue';
import Comments from '@/Components/Comments.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Textarea from '@/Components/Textarea.vue';
import { useTranslations } from '@/lib/i18n';

type BoardData = {
    id: number;
    name: string;
    description: string;
    settings: {
        employees_can_manage_cards: boolean;
    };
};

type StatusShort = {
    id: number;
    name: string;
    color: string;
    position: number;
    is_initial: boolean;
    is_final: boolean;
    hidden_for: string[];
};

type CommentHistoryRow = {
    id: number;
    old_body: string;
    new_body: string;
    changed_at: string | null;
};

type CommentRow = {
    id: number;
    body: string;
    user_id: number;
    user_name: string;
    reply_to_id: number | null;
    is_edited: boolean;
    created_at: string | null;
    updated_at?: string | null;
    histories?: CommentHistoryRow[];
};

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
    project: { id: number; name: string };
    board: BoardData;
    statuses: StatusShort[];
    can_edit: boolean;
    can_delete: boolean;
    can_view_files: boolean;
    can_manage_statuses: boolean;
    can_comment: boolean;
    can_attach: boolean;
    comments: CommentRow[];
    files: FileRow[];
    folders: FolderRow[];
}>();

const { __ } = useTranslations();

const activeTab = ref<'statuses' | 'cards' | 'files' | 'comments'>('statuses');
const showEdit = ref(false);

const editForm = useForm({
    name: props.board.name,
    description: props.board.description,
    settings: {
        employees_can_manage_cards: props.board.settings.employees_can_manage_cards,
    },
});

const openEdit = (): void => {
    editForm.name = props.board.name;
    editForm.description = props.board.description;
    editForm.settings.employees_can_manage_cards = props.board.settings.employees_can_manage_cards;
    editForm.clearErrors();
    showEdit.value = true;
};

const submitEdit = (): void => {
    editForm.put(`/projects/${props.project.id}/boards/${props.board.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            showEdit.value = false;
        },
    });
};

const deleteBoard = (): void => {
    if (!window.confirm(__('boards.delete_confirm'))) {
        return;
    }

    router.delete(`/projects/${props.project.id}/boards/${props.board.id}`);
};

</script>

<template>
    <Head :title="board.name" />
    <AppLayout
        :title="board.name"
        :breadcrumbs="[
            { label: __('projects.title'), href: '/projects' },
            { label: project.name, href: `/projects/${project.id}` },
            { label: board.name },
        ]"
    >
        <div class="flex flex-col gap-4">
            <div class="rounded border border-neutral-200 bg-white p-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold">{{ board.name }}</h2>
                        <p class="mt-1 whitespace-pre-line text-neutral-700">
                            {{ board.description || __('projects.description_empty') }}
                        </p>
                        <p class="mt-2 text-xs text-neutral-500">{{ project.name }}</p>
                    </div>
                    <div class="flex gap-2">
                        <Button v-if="can_edit" size="sm" variant="secondary" @click="openEdit">
                            {{ __('boards.edit') }}
                        </Button>
                        <Button v-if="can_delete" size="sm" variant="danger" @click="deleteBoard">
                            {{ __('boards.delete') }}
                        </Button>
                    </div>
                </div>
                <div class="mt-2 flex items-center gap-3">
                    <Link :href="`/projects/${project.id}`" class="text-xs text-blue-700 hover:underline">
                        {{ __('boards.back_to_project') }}
                    </Link>
                    <Link
                        :href="`/boards/${board.id}/settings`"
                        class="text-xs text-blue-700 hover:underline"
                    >
                        {{ __('boards.settings') }}
                    </Link>
                </div>
            </div>

            <div class="flex gap-1 border-b border-neutral-200">
                <button
                    type="button"
                    class="border-b-2 px-3 py-2 text-[13px]"
                    :class="activeTab === 'statuses' ? 'border-neutral-900 font-medium text-neutral-900' : 'border-transparent text-neutral-500'"
                    @click="activeTab = 'statuses'"
                >
                    {{ __('boards.tab_statuses') }}
                </button>
                <button
                    type="button"
                    class="border-b-2 px-3 py-2 text-[13px]"
                    :class="activeTab === 'cards' ? 'border-neutral-900 font-medium text-neutral-900' : 'border-transparent text-neutral-500'"
                    @click="activeTab = 'cards'"
                >
                    {{ __('boards.tab_cards') }}
                </button>
                <button
                    v-if="can_view_files"
                    type="button"
                    class="border-b-2 px-3 py-2 text-[13px]"
                    :class="activeTab === 'files' ? 'border-neutral-900 font-medium text-neutral-900' : 'border-transparent text-neutral-500'"
                    @click="activeTab = 'files'"
                >
                    {{ __('boards.tab_files') }}
                </button>
                <button
                    type="button"
                    class="border-b-2 px-3 py-2 text-[13px]"
                    :class="activeTab === 'comments' ? 'border-neutral-900 font-medium text-neutral-900' : 'border-transparent text-neutral-500'"
                    @click="activeTab = 'comments'"
                >
                    {{ __('comments.title') }}
                </button>
            </div>

            <div v-if="activeTab === 'statuses'" class="rounded border border-neutral-200 bg-white p-4">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold">{{ __('statuses.title') }}</h3>
                    <Link
                        v-if="can_manage_statuses"
                        :href="`/boards/${board.id}/statuses`"
                        class="text-xs text-blue-700 hover:underline"
                    >
                        {{ __('statuses.management') }}
                    </Link>
                </div>

                <p v-if="statuses.length === 0" class="text-xs text-neutral-500">
                    {{ __('statuses.empty') }}
                </p>

                <ul v-else class="flex flex-col gap-1.5">
                    <li
                        v-for="status in statuses"
                        :key="status.id"
                        class="flex items-center gap-2 rounded border border-neutral-100 px-2 py-1.5"
                    >
                        <span class="h-3 w-1 shrink-0 rounded" :style="{ backgroundColor: status.color }" />
                        <span class="text-[13px]">{{ status.name }}</span>
                        <span v-if="status.is_initial" class="ml-auto text-[11px] text-blue-700">
                            {{ __('statuses.initial') }}
                        </span>
                        <span v-if="status.is_final" class="ml-auto text-[11px] text-green-700">
                            {{ __('statuses.final') }}
                        </span>
                    </li>
                </ul>
            </div>

            <div v-if="activeTab === 'cards'" class="rounded border border-neutral-200 bg-white p-4">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold">{{ __('cards.title') }}</h3>
                    <Link
                        :href="`/boards/${board.id}/cards`"
                        class="text-xs text-blue-700 hover:underline"
                    >
                        {{ __('boards.tab_cards') }}
                    </Link>
                </div>
                <p class="text-xs text-neutral-500">{{ __('boards.cards_stub') }}</p>
            </div>

            <div v-if="activeTab === 'files'" class="flex flex-col gap-3 rounded border border-neutral-200 bg-white p-4">
                <Attachments
                    fileable-type="board"
                    :fileable-id="board.id"
                    :files="files"
                    :folders="folders"
                    :can-upload="can_attach"
                    :can-view="can_view_files"
                />
                <Link
                    v-if="can_view_files"
                    :href="`/projects/${project.id}/boards/${board.id}/files`"
                    class="text-xs text-blue-700 hover:underline"
                >
                    {{ __('boards.files_title') }}
                </Link>
            </div>

            <div v-if="activeTab === 'comments'" class="rounded border border-neutral-200 bg-white p-4">
                <Comments
                    commentable-type="board"
                    :commentable-id="board.id"
                    :comments="comments"
                    :can-comment="can_comment"
                />
            </div>
        </div>

        <Modal :show="showEdit" :title="__('boards.edit')" @close="showEdit = false">
            <form class="flex flex-col gap-3" @submit.prevent="submitEdit">
                <Input
                    v-model="editForm.name"
                    :label="__('boards.name')"
                    :error="editForm.errors.name"
                    required
                />
                <Textarea
                    v-model="editForm.description"
                    :label="__('boards.description')"
                    :error="editForm.errors.description"
                    :rows="3"
                />
                <div>
                    <p class="mb-1 text-xs font-medium text-neutral-700">{{ __('boards.settings') }}</p>
                    <label class="flex items-center gap-2 text-[13px]">
                        <input
                            v-model="editForm.settings.employees_can_manage_cards"
                            type="checkbox"
                            class="h-3.5 w-3.5"
                        />
                        {{ __('boards.employees_can_manage_cards') }}
                    </label>
                </div>
            </form>
            <template #footer>
                <Button variant="secondary" @click="showEdit = false">{{ __('boards.cancel') }}</Button>
                <Button :disabled="editForm.processing" @click="submitEdit">{{ __('boards.save') }}</Button>
            </template>
        </Modal>
    </AppLayout>
</template>
