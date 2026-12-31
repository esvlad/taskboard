<script setup lang="ts">
import { computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';
import ChecklistProgress from '@/Components/ChecklistProgress.vue';
import Input from '@/Components/Input.vue';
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

const props = defineProps<{
    boardId: number;
    cardId: number;
    checklist: ChecklistData;
    canManage: boolean;
}>();

const { __ } = useTranslations();

const newItem = useForm({ text: '' });

const doneCount = computed(() => props.checklist.items.filter((item) => item.is_done).length);
const totalCount = computed(() => props.checklist.items.length);

const baseUrl = computed(
    () => `/boards/${props.boardId}/cards/${props.cardId}/checklists/${props.checklist.id}`,
);

const formatDate = (value: string | null): string => {
    if (!value) {
        return '';
    }

    return new Date(value).toLocaleString('ru-RU');
};

const submitItem = (): void => {
    newItem.post(`${baseUrl.value}/items`, {
        preserveScroll: true,
        onSuccess: () => newItem.reset('text'),
    });
};

const toggleItem = (item: ChecklistItemData): void => {
    if (!props.canManage) {
        return;
    }

    router.put(
        `${baseUrl.value}/items/${item.id}`,
        { text: item.text, is_done: !item.is_done },
        { preserveScroll: true },
    );
};

const deleteItem = (item: ChecklistItemData): void => {
    router.delete(`${baseUrl.value}/items/${item.id}`, { preserveScroll: true });
};

const deleteChecklist = (): void => {
    if (!window.confirm(__('checklists.delete_confirm'))) {
        return;
    }

    router.delete(baseUrl.value, { preserveScroll: true });
};
</script>

<template>
    <div class="flex flex-col gap-2 rounded border border-neutral-200 p-2">
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <p class="text-[13px] font-medium">{{ checklist.name }}</p>
                <p class="text-[11px] text-neutral-500">
                    {{ formatDate(checklist.created_at) }}
                    <span v-if="checklist.closed_at" class="ml-2 text-green-700">
                        {{ __('checklists.closed_label') }}: {{ formatDate(checklist.closed_at) }}
                    </span>
                </p>
            </div>
            <Button v-if="canManage" size="sm" variant="secondary" @click="deleteChecklist">
                {{ __('checklists.delete') }}
            </Button>
        </div>

        <ChecklistProgress :done="doneCount" :total="totalCount" />

        <p v-if="checklist.items.length === 0" class="text-xs text-neutral-500">
            {{ __('checklists.items_empty') }}
        </p>

        <ul v-else class="flex flex-col gap-1">
            <li
                v-for="item in checklist.items"
                :key="item.id"
                class="flex items-center gap-2 text-[13px]"
            >
                <input
                    type="checkbox"
                    class="h-3.5 w-3.5"
                    :checked="item.is_done"
                    :disabled="!canManage"
                    @change="toggleItem(item)"
                />
                <span
                    class="min-w-0 flex-1 break-words"
                    :class="item.is_done ? 'text-neutral-400 line-through' : 'text-neutral-900'"
                >
                    {{ item.text }}
                </span>
                <span v-if="item.completed_at" class="text-[11px] text-neutral-400">
                    {{ formatDate(item.completed_at) }}
                </span>
                <button
                    v-if="canManage"
                    type="button"
                    class="text-[11px] text-red-600 hover:underline"
                    @click="deleteItem(item)"
                >
                    {{ __('checklists.delete') }}
                </button>
            </li>
        </ul>

        <form v-if="canManage" class="flex items-end gap-2" @submit.prevent="submitItem">
            <div class="min-w-0 flex-1">
                <Input
                    v-model="newItem.text"
                    :placeholder="__('checklists.item_placeholder')"
                    :error="newItem.errors.text"
                />
            </div>
            <Button type="submit" size="sm" :disabled="newItem.processing || !newItem.text">
                {{ __('checklists.add_item') }}
            </Button>
        </form>
    </div>
</template>
