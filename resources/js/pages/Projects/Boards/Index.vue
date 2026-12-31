<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Textarea from '@/Components/Textarea.vue';
import { useTranslations } from '@/lib/i18n';

type BoardRow = {
    id: number;
    name: string;
    description: string;
    can_edit: boolean;
    can_delete: boolean;
};

const props = defineProps<{
    project: { id: number; name: string };
    boards: BoardRow[];
    can_create: boolean;
}>();

const { __ } = useTranslations();

const showCreate = ref(false);
const createForm = useForm({
    name: '',
    description: '',
});

const openCreate = (): void => {
    createForm.clearErrors();
    showCreate.value = true;
};

const submitCreate = (): void => {
    createForm.post(`/projects/${props.project.id}/boards`, {
        preserveScroll: true,
        onSuccess: () => {
            showCreate.value = false;
            createForm.reset();
        },
    });
};
</script>

<template>
    <Head :title="__('boards.title')" />
    <AppLayout :title="__('boards.title')">
        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold">{{ project.name }}</h2>
                    <p class="text-xs text-neutral-500">{{ __('boards.title') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <Button v-if="can_create" size="sm" @click="openCreate">
                        {{ __('boards.create') }}
                    </Button>
                    <Link :href="`/projects/${project.id}`" class="text-xs text-blue-700 hover:underline">
                        {{ __('boards.back_to_project') }}
                    </Link>
                </div>
            </div>

            <p v-if="boards.length === 0" class="rounded border border-neutral-200 bg-white p-4 text-neutral-500">
                {{ __('boards.empty') }}
            </p>

            <div v-else class="overflow-x-auto rounded border border-neutral-200 bg-white">
                <table class="w-full text-left text-[13px]">
                    <thead class="border-b border-neutral-200 bg-neutral-50 text-xs text-neutral-500">
                        <tr>
                            <th class="px-3 py-2 font-medium">{{ __('boards.name') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('boards.description') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="board in boards"
                            :key="board.id"
                            class="border-b border-neutral-100 last:border-b-0"
                        >
                            <td class="px-3 py-2 font-medium">{{ board.name }}</td>
                            <td class="max-w-md truncate px-3 py-2 text-neutral-600">
                                {{ board.description || '—' }}
                            </td>
                            <td class="px-3 py-2">
                                <Link
                                    :href="`/projects/${project.id}/boards/${board.id}`"
                                    class="text-blue-700 hover:underline"
                                >
                                    {{ __('boards.open') }}
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Modal :show="showCreate" :title="__('boards.create_title')" @close="showCreate = false">
            <form class="flex flex-col gap-3" @submit.prevent="submitCreate">
                <Input
                    v-model="createForm.name"
                    :label="__('boards.name')"
                    :error="createForm.errors.name"
                    required
                />
                <Textarea
                    v-model="createForm.description"
                    :label="__('boards.description')"
                    :error="createForm.errors.description"
                    :rows="3"
                />
            </form>
            <template #footer>
                <Button variant="secondary" @click="showCreate = false">
                    {{ __('boards.cancel') }}
                </Button>
                <Button :disabled="createForm.processing" @click="submitCreate">
                    {{ __('boards.save') }}
                </Button>
            </template>
        </Modal>
    </AppLayout>
</template>
