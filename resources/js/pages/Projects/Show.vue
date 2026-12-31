<script setup lang="ts">
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Select from '@/Components/Select.vue';
import Textarea from '@/Components/Textarea.vue';
import { useTranslations } from '@/lib/i18n';

type Participant = {
    id: number;
    login: string;
    full_name: string;
    role: string;
    role_label: string;
    can_remove: boolean;
};

type AvailableUser = {
    id: number;
    login: string;
    full_name: string;
    role: string;
    role_label: string;
};

type ProjectData = {
    id: number;
    name: string;
    description: string;
    created_by_name: string;
    participants: Participant[];
};

type BoardShort = {
    id: number;
    name: string;
    description: string;
};

const props = defineProps<{
    project: ProjectData;
    available_users: AvailableUser[];
    can_edit: boolean;
    can_manage_participants: boolean;
    can_view_files: boolean;
    boards: BoardShort[];
}>();

const { __ } = useTranslations();

const activeTab = ref<'boards' | 'files' | 'members'>('boards');

const showEdit = ref(false);
const editForm = useForm({
    name: props.project.name,
    description: props.project.description,
});

const addForm = useForm({
    user_id: '',
});

const openEdit = (): void => {
    editForm.name = props.project.name;
    editForm.description = props.project.description;
    editForm.clearErrors();
    showEdit.value = true;
};

const submitEdit = (): void => {
    editForm.put(`/projects/${props.project.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            showEdit.value = false;
        },
    });
};

const addParticipant = (): void => {
    addForm.post(`/projects/${props.project.id}/participants`, {
        preserveScroll: true,
        onSuccess: () => addForm.reset('user_id'),
    });
};

const removeParticipant = (participant: Participant): void => {
    router.delete(`/projects/${props.project.id}/participants/${participant.id}`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="project.name" />
    <AppLayout :title="project.name">
        <div class="flex flex-col gap-4">
            <div class="rounded border border-neutral-200 bg-white p-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold">{{ project.name }}</h2>
                        <p class="mt-1 whitespace-pre-line text-neutral-700">
                            {{ project.description || __('projects.description_empty') }}
                        </p>
                        <p v-if="project.created_by_name" class="mt-2 text-xs text-neutral-500">
                            {{ __('projects.created_by') }}: {{ project.created_by_name }}
                        </p>
                    </div>
                    <Button v-if="can_edit" size="sm" variant="secondary" @click="openEdit">
                        {{ __('projects.edit') }}
                    </Button>
                </div>
            </div>

            <div class="flex gap-1 border-b border-neutral-200">
                <button
                    type="button"
                    class="border-b-2 px-3 py-2 text-[13px]"
                    :class="activeTab === 'boards' ? 'border-neutral-900 font-medium text-neutral-900' : 'border-transparent text-neutral-500'"
                    @click="activeTab = 'boards'"
                >
                    {{ __('projects.tab_boards') }}
                </button>
                <button
                    v-if="can_view_files"
                    type="button"
                    class="border-b-2 border-transparent px-3 py-2 text-[13px] text-neutral-500"
                    @click="router.visit(`/projects/${project.id}/files`)"
                >
                    {{ __('projects.tab_files') }}
                </button>
                <button
                    type="button"
                    class="border-b-2 px-3 py-2 text-[13px]"
                    :class="activeTab === 'members' ? 'border-neutral-900 font-medium text-neutral-900' : 'border-transparent text-neutral-500'"
                    @click="activeTab = 'members'"
                >
                    {{ __('projects.tab_members') }}
                </button>
            </div>

            <div v-if="activeTab === 'boards'" class="rounded border border-neutral-200 bg-white p-4">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-semibold">{{ __('boards.title') }}</h3>
                    <Link
                        :href="`/projects/${project.id}/boards`"
                        class="text-xs text-blue-700 hover:underline"
                    >
                        {{ __('boards.management') }}
                    </Link>
                </div>

                <p v-if="boards.length === 0" class="text-xs text-neutral-500">
                    {{ __('boards.empty') }}
                </p>

                <ul v-else class="flex flex-col divide-y divide-neutral-100">
                    <li
                        v-for="board in boards"
                        :key="board.id"
                        class="flex items-center justify-between gap-3 py-2"
                    >
                        <div class="min-w-0">
                            <Link
                                :href="`/projects/${project.id}/boards/${board.id}`"
                                class="font-medium text-blue-700 hover:underline"
                            >
                                {{ board.name }}
                            </Link>
                            <p v-if="board.description" class="truncate text-xs text-neutral-500">
                                {{ board.description }}
                            </p>
                        </div>
                    </li>
                </ul>
            </div>

            <div v-if="activeTab === 'files'" class="rounded border border-neutral-200 bg-white p-4 text-neutral-500">
                {{ __('projects.files_stub') }}
            </div>

            <div v-if="activeTab === 'members'" class="flex flex-col gap-3">
                <div class="rounded border border-neutral-200 bg-white p-4">
                    <h3 class="mb-3 text-sm font-semibold">{{ __('projects.members_title') }}</h3>

                    <p v-if="project.participants.length === 0" class="text-xs text-neutral-500">
                        {{ __('projects.members_empty') }}
                    </p>

                    <ul v-else class="flex flex-col divide-y divide-neutral-100">
                        <li
                            v-for="participant in project.participants"
                            :key="participant.id"
                            class="flex items-center justify-between gap-3 py-2"
                        >
                            <div class="min-w-0">
                                <span class="font-medium">{{ participant.full_name || participant.login }}</span>
                                <span class="ml-2 text-xs text-neutral-500">{{ participant.login }}</span>
                                <span class="ml-2 text-xs text-neutral-500">· {{ participant.role_label }}</span>
                            </div>
                            <Button
                                v-if="participant.can_remove"
                                size="sm"
                                variant="secondary"
                                @click="removeParticipant(participant)"
                            >
                                {{ __('projects.remove') }}
                            </Button>
                        </li>
                    </ul>
                </div>

                <div
                    v-if="can_manage_participants && available_users.length > 0"
                    class="rounded border border-neutral-200 bg-white p-4"
                >
                    <h3 class="mb-3 text-sm font-semibold">{{ __('projects.add_participant') }}</h3>
                    <form class="flex items-end gap-2" @submit.prevent="addParticipant">
                        <div class="min-w-64 flex-1">
                            <Select
                                v-model="addForm.user_id"
                                :options="available_users.map((user) => ({
                                    value: user.id,
                                    label: `${user.full_name || user.login} (${user.login}) — ${user.role_label}`,
                                }))"
                                :placeholder="__('projects.participant_placeholder')"
                                :error="addForm.errors.user_id"
                            />
                        </div>
                        <Button type="submit" size="sm" :disabled="addForm.processing || !addForm.user_id">
                            {{ __('common.add') }}
                        </Button>
                    </form>
                </div>

                <p
                    v-if="can_manage_participants && available_users.length === 0"
                    class="rounded border border-neutral-200 bg-white p-4 text-xs text-neutral-500"
                >
                    {{ __('projects.no_available_users') }}
                </p>
            </div>
        </div>

        <Modal :show="showEdit" :title="__('projects.edit')" @close="showEdit = false">
            <form class="flex flex-col gap-3" @submit.prevent="submitEdit">
                <Input
                    v-model="editForm.name"
                    :label="__('projects.name')"
                    :error="editForm.errors.name"
                    required
                />
                <Textarea
                    v-model="editForm.description"
                    :label="__('projects.description')"
                    :error="editForm.errors.description"
                    :rows="4"
                />
            </form>
            <template #footer>
                <Button variant="secondary" @click="showEdit = false">
                    {{ __('projects.cancel') }}
                </Button>
                <Button type="submit" :disabled="editForm.processing" @click="submitEdit">
                    {{ __('projects.save') }}
                </Button>
            </template>
        </Modal>
    </AppLayout>
</template>
