<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';
import ChecklistCard from '@/Components/ChecklistCard.vue';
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
    checklists: ChecklistData[];
    canManage: boolean;
}>();

const { __ } = useTranslations();

const createForm = useForm({ name: '' });

const submitCreate = (): void => {
    createForm.post(`/boards/${props.boardId}/cards/${props.cardId}/checklists`, {
        preserveScroll: true,
        onSuccess: () => createForm.reset('name'),
    });
};
</script>

<template>
    <section class="mt-4 flex flex-col gap-2 border-t border-neutral-200 pt-3">
        <h4 class="text-sm font-semibold">{{ __('checklists.title') }}</h4>

        <p v-if="checklists.length === 0" class="text-xs text-neutral-500">
            {{ __('checklists.empty') }}
        </p>

        <ChecklistCard
            v-for="checklist in checklists"
            :key="checklist.id"
            :board-id="boardId"
            :card-id="cardId"
            :checklist="checklist"
            :can-manage="canManage"
        />

        <form v-if="canManage" class="flex items-end gap-2" @submit.prevent="submitCreate">
            <div class="min-w-0 flex-1">
                <Input
                    v-model="createForm.name"
                    :label="__('checklists.name')"
                    :error="createForm.errors.name"
                />
            </div>
            <Button type="submit" size="sm" :disabled="createForm.processing || !createForm.name">
                {{ __('checklists.create') }}
            </Button>
        </form>
    </section>
</template>
