<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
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

const props = defineProps<{
    project: { id: number; name: string };
    board: BoardData;
    can_edit: boolean;
    can_delete: boolean;
    can_view_files: boolean;
}>();

const { __ } = useTranslations();

const activeTab = ref<'statuses' | 'cards'>('statuses');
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

const openFiles = (): void => {
    router.visit(`/projects/${props.project.id}/boards/${props.board.id}/files`);
};
</script>

<template>
    <Head :title="board.name" />
    <AppLayout :title="board.name">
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
                <div class="mt-2">
                    <Link :href="`/projects/${project.id}`" class="text-xs text-blue-700 hover:underline">
                        {{ __('boards.back_to_project') }}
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
                    class="border-b-2 border-transparent px-3 py-2 text-[13px] text-neutral-500"
                    @click="openFiles"
                >
                    {{ __('boards.tab_files') }}
                </button>
            </div>

            <div v-if="activeTab === 'statuses'" class="rounded border border-neutral-200 bg-white p-4 text-neutral-500">
                {{ __('boards.statuses_stub') }}
            </div>

            <div v-if="activeTab === 'cards'" class="rounded border border-neutral-200 bg-white p-4 text-neutral-500">
                {{ __('boards.cards_stub') }}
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
