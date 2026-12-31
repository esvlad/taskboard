<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Attachments from '@/Components/Attachments.vue';
import Badge from '@/Components/Badge.vue';
import Button from '@/Components/Button.vue';
import ChecklistSection from '@/Components/ChecklistSection.vue';
import Comments from '@/Components/Comments.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Select from '@/Components/Select.vue';
import TaskFields from '@/Components/TaskFields.vue';
import Textarea from '@/Components/Textarea.vue';
import { useTranslations } from '@/lib/i18n';

type ChecklistItemData = {
    id: number;
    text: string;
    is_done: boolean;
    created_at: string | null;
    completed_at: string | null;
};

type ChecklistData = {
    id: number;
    name: string;
    created_at: string | null;
    closed_at: string | null;
    progress: number;
    items: ChecklistItemData[];
};

type HistoryItem = {
    id: number;
    from_status_id: number | null;
    from_status_name: string | null;
    to_status_id: number;
    to_status_name: string;
    user_id: number;
    user_name: string;
    changed_at: string | null;
};

type AssigneeOption = {
    id: number;
    login: string;
    full_name: string;
    role_label: string;
};

type CommentHistoryData = {
    id: number;
    old_body: string;
    new_body: string;
    changed_at: string | null;
};

type CommentData = {
    id: number;
    body: string;
    user_id: number;
    user_name: string;
    reply_to_id: number | null;
    is_edited: boolean;
    created_at: string | null;
    updated_at?: string | null;
    histories?: CommentHistoryData[];
};

type CardFileData = {
    id: number;
    name: string;
    original_name: string;
    folder_id: number | null;
    created_at: string | null;
    uploaded_by_name: string;
};

type CardRow = {
    id: number;
    type: 'task' | 'note';
    title: string;
    description: string;
    status_id: number;
    position: number;
    assignee_id: number | null;
    assignee_name: string;
    due_date: string | null;
    started_at: string | null;
    closed_at: string | null;
    spent_seconds: number;
    status_history: HistoryItem[];
    checklists?: ChecklistData[];
    comments?: CommentData[];
    files?: CardFileData[];
    can_comment: boolean;
    can_attach: boolean;
    can_view_files: boolean;
};

type StatusColumn = {
    id: number;
    name: string;
    color: string;
    position: number;
    is_initial: boolean;
    is_final: boolean;
    cards: CardRow[];
};

const props = defineProps<{
    board: {
        id: number;
        name: string;
        project_id: number;
        settings: { employees_can_manage_cards: boolean };
    };
    statuses: StatusColumn[];
    assignees: AssigneeOption[];
    can_assign: boolean;
    can_manage: boolean;
}>();

const { __ } = useTranslations();

const showCreate = ref(false);
const editCardId = ref<number | null>(null);
const dragged = ref<{ card: CardRow; fromStatusId: number } | null>(null);

const editCard = computed<CardRow | null>(() => {
    if (editCardId.value === null) {
        return null;
    }

    for (const status of props.statuses) {
        const found = status.cards.find((card) => card.id === editCardId.value);

        if (found) {
            return found;
        }
    }

    return null;
});

const createForm = useForm<{
    type: 'task' | 'note';
    title: string;
    description: string;
    status_id: string | number;
}>({
    type: 'task',
    title: '',
    description: '',
    status_id: '',
});

const editForm = useForm<{
    type: 'task' | 'note';
    title: string;
    description: string;
}>({
    type: 'task',
    title: '',
    description: '',
});

const statusOptions = computed(() =>
    props.statuses.map((status) => ({ value: status.id, label: status.name })),
);

const typeOptions = computed(() => [
    { value: 'task', label: __('cards.type_task') },
    { value: 'note', label: __('cards.type_note') },
]);

const openCreate = (statusId?: number): void => {
    createForm.clearErrors();
    createForm.type = 'task';
    createForm.title = '';
    createForm.description = '';
    createForm.status_id = statusId ?? props.statuses[0]?.id ?? '';
    showCreate.value = true;
};

const submitCreate = (): void => {
    createForm.post(`/boards/${props.board.id}/cards`, {
        preserveScroll: true,
        onSuccess: () => {
            showCreate.value = false;
            createForm.reset();
        },
    });
};

const openEdit = (card: CardRow): void => {
    editCardId.value = card.id;
    editForm.type = card.type;
    editForm.title = card.title;
    editForm.description = card.description;
    editForm.clearErrors();
};

const submitEdit = (): void => {
    if (editCardId.value === null) {
        return;
    }

    editForm.put(`/boards/${props.board.id}/cards/${editCardId.value}`, {
        preserveScroll: true,
        onSuccess: () => {
            editCardId.value = null;
        },
    });
};

const deleteCard = (card: CardRow): void => {
    if (!window.confirm(__('cards.delete_confirm'))) {
        return;
    }

    router.delete(`/boards/${props.board.id}/cards/${card.id}`, { preserveScroll: true });
};

const onDragStart = (card: CardRow, fromStatusId: number): void => {
    if (!props.can_manage) {
        return;
    }

    dragged.value = { card, fromStatusId };
};

const onCardDrop = (targetStatus: StatusColumn, targetIndex: number): void => {
    if (!props.can_manage || !dragged.value) {
        return;
    }

    const { card, fromStatusId } = dragged.value;
    dragged.value = null;

    if (fromStatusId === targetStatus.id) {
        const currentOrder = targetStatus.cards.map((item) => item.id);
        const order = currentOrder.filter((id) => id !== card.id);
        order.splice(Math.min(targetIndex, order.length), 0, card.id);

        if (order.join(',') === currentOrder.join(',')) {
            return;
        }

        router.post(
            `/boards/${props.board.id}/cards/reorder`,
            { status_id: targetStatus.id, order },
            { preserveScroll: true },
        );

        return;
    }

    router.post(
        `/boards/${props.board.id}/cards/${card.id}/move`,
        { status_id: targetStatus.id, position: targetIndex },
        { preserveScroll: true },
    );
};

const onColumnDrop = (targetStatus: StatusColumn): void => {
    if (!props.can_manage || !dragged.value) {
        return;
    }

    const { card, fromStatusId } = dragged.value;
    dragged.value = null;

    if (fromStatusId === targetStatus.id) {
        const currentOrder = targetStatus.cards.map((item) => item.id);
        const order = currentOrder.filter((id) => id !== card.id);
        order.push(card.id);

        if (order.join(',') === currentOrder.join(',')) {
            return;
        }

        router.post(
            `/boards/${props.board.id}/cards/reorder`,
            { status_id: targetStatus.id, order },
            { preserveScroll: true },
        );

        return;
    }

    router.post(
        `/boards/${props.board.id}/cards/${card.id}/move`,
        { status_id: targetStatus.id, position: targetStatus.cards.length },
        { preserveScroll: true },
    );
};
</script>

<template>
    <Head :title="__('cards.title')" />
    <AppLayout :title="board.name">
        <div class="flex h-full flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold">{{ board.name }}</h2>
                    <p class="text-xs text-neutral-500">{{ __('cards.title') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <Button v-if="can_manage" size="sm" @click="openCreate()">
                        {{ __('cards.create') }}
                    </Button>
                    <Link
                        :href="`/projects/${board.project_id}/boards/${board.id}`"
                        class="text-xs text-blue-700 hover:underline"
                    >
                        {{ __('cards.back_to_board') }}
                    </Link>
                    <Link
                        :href="`/projects/${board.project_id}`"
                        class="text-xs text-blue-700 hover:underline"
                    >
                        {{ __('cards.back_to_project') }}
                    </Link>
                </div>
            </div>

            <p v-if="can_manage" class="text-xs text-neutral-500">{{ __('cards.drag_hint') }}</p>

            <div class="flex flex-1 gap-3 overflow-x-auto pb-2">
                <div
                    v-for="status in statuses"
                    :key="status.id"
                    class="flex w-64 shrink-0 flex-col rounded border border-neutral-200 bg-neutral-100"
                    @dragover.prevent
                    @drop="onColumnDrop(status)"
                >
                    <div class="flex items-center gap-2 border-b border-neutral-200 bg-white px-2.5 py-2">
                        <span class="h-3 w-1 rounded" :style="{ backgroundColor: status.color }" />
                        <span class="text-[13px] font-medium">{{ status.name }}</span>
                        <span class="ml-auto text-xs text-neutral-400">{{ status.cards.length }}</span>
                        <button
                            v-if="can_manage"
                            type="button"
                            class="text-xs text-blue-700 hover:underline"
                            @click="openCreate(status.id)"
                        >
                            +
                        </button>
                    </div>

                    <div class="flex min-h-20 flex-col gap-2 p-2">
                        <p
                            v-if="status.cards.length === 0"
                            class="text-xs text-neutral-400"
                        >
                            {{ __('cards.empty') }}
                        </p>

                        <div
                            v-for="(card, index) in status.cards"
                            :key="card.id"
                            class="rounded border border-neutral-200 bg-white p-2 shadow-xs"
                            :draggable="can_manage"
                            @dragstart="onDragStart(card, status.id)"
                            @dragover.prevent
                            @drop.stop="onCardDrop(status, index)"
                        >
                            <div class="mb-1 flex items-center justify-between gap-2">
                                <Badge :variant="card.type === 'task' ? 'task' : 'note'">
                                    {{ card.type === 'task' ? __('cards.type_task') : __('cards.type_note') }}
                                </Badge>
                                <span v-if="can_manage" class="flex gap-2 text-[11px]">
                                    <button
                                        type="button"
                                        class="text-neutral-500 hover:underline"
                                        @click="openEdit(card)"
                                    >
                                        {{ __('cards.edit') }}
                                    </button>
                                    <button
                                        type="button"
                                        class="text-red-600 hover:underline"
                                        @click="deleteCard(card)"
                                    >
                                        {{ __('cards.delete') }}
                                    </button>
                                </span>
                            </div>
                            <p class="text-[13px] font-medium text-neutral-900">{{ card.title }}</p>
                            <p v-if="card.description" class="mt-1 line-clamp-2 text-xs text-neutral-500">
                                {{ card.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Modal :show="showCreate" :title="__('cards.create_title')" @close="showCreate = false">
            <form class="flex flex-col gap-3" @submit.prevent="submitCreate">
                <Select
                    v-model="createForm.type"
                    :label="__('cards.type')"
                    :options="typeOptions"
                    :error="createForm.errors.type"
                />
                <Input
                    v-model="createForm.title"
                    :label="__('cards.name')"
                    :error="createForm.errors.title"
                    required
                />
                <Textarea
                    v-model="createForm.description"
                    :label="__('cards.description')"
                    :error="createForm.errors.description"
                    :rows="3"
                />
                <Select
                    v-model="createForm.status_id"
                    :label="__('cards.status')"
                    :options="statusOptions"
                    :error="createForm.errors.status_id"
                />
            </form>
            <template #footer>
                <Button variant="secondary" @click="showCreate = false">{{ __('cards.cancel') }}</Button>
                <Button :disabled="createForm.processing" @click="submitCreate">{{ __('cards.save') }}</Button>
            </template>
        </Modal>

        <Modal :show="editCard !== null" :title="__('cards.edit')" @close="editCardId = null">
            <form class="flex flex-col gap-3" @submit.prevent="submitEdit">
                <Select
                    v-model="editForm.type"
                    :label="__('cards.type')"
                    :options="typeOptions"
                    :error="editForm.errors.type"
                />
                <Input
                    v-model="editForm.title"
                    :label="__('cards.name')"
                    :error="editForm.errors.title"
                    required
                />
                <Textarea
                    v-model="editForm.description"
                    :label="__('cards.description')"
                    :error="editForm.errors.description"
                    :rows="3"
                />
            </form>

            <TaskFields
                v-if="editCard && editCard.type === 'task'"
                :board-id="board.id"
                :card-id="editCard.id"
                :card="editCard"
                :assignees="assignees"
                :can-manage="can_manage"
                :can-assign="can_assign"
            />

            <ChecklistSection
                v-if="editCard"
                :board-id="board.id"
                :card-id="editCard.id"
                :checklists="editCard.checklists ?? []"
                :can-manage="can_manage"
            />

            <div v-if="editCard" class="mt-4 border-t border-neutral-200 pt-3">
                <Attachments
                    fileable-type="card"
                    :fileable-id="editCard.id"
                    :files="editCard.files ?? []"
                    :folders="[]"
                    :can-upload="editCard.can_attach"
                    :can-view="editCard.can_view_files"
                />
            </div>

            <div v-if="editCard" class="mt-4 border-t border-neutral-200 pt-3">
                <Comments
                    commentable-type="card"
                    :commentable-id="editCard.id"
                    :comments="editCard.comments ?? []"
                    :can-comment="editCard.can_comment"
                />
            </div>

            <template #footer>
                <Button variant="secondary" @click="editCardId = null">{{ __('cards.cancel') }}</Button>
                <Button :disabled="editForm.processing" @click="submitEdit">{{ __('cards.save') }}</Button>
            </template>
        </Modal>
    </AppLayout>
</template>
