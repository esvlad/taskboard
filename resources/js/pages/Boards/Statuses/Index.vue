<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import ColorPicker from '@/Components/ColorPicker.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Select from '@/Components/Select.vue';
import { useTranslations } from '@/lib/i18n';

type StatusItem = {
    id: number;
    name: string;
    color: string;
    position: number;
    is_initial: boolean;
    is_final: boolean;
    hidden_for: string[];
    cards_count: number;
    can_edit: boolean;
    can_delete: boolean;
};

type RoleOption = {
    value: string;
    label: string;
};

const props = defineProps<{
    board: { id: number; name: string; project_id: number };
    statuses: StatusItem[];
    roles: RoleOption[];
    can_manage: boolean;
}>();

const { __ } = useTranslations();

const items = ref<StatusItem[]>([]);
const errorText = ref('');
const dragIndex = ref<number | null>(null);

const statusToDelete = ref<StatusItem | null>(null);
const replacementId = ref<string | number>('');

const createForm = useForm<{ name: string; color: string; hidden_for: string[] }>({
    name: '',
    color: '#2563eb',
    hidden_for: [],
});

const deleteForm = useForm<{ replacement_status_id: number | null }>({
    replacement_status_id: null,
});

const orderForm = useForm<{ order: number[] }>({
    order: [],
});

const syncItems = (): void => {
    items.value = props.statuses.map((status) => ({
        ...status,
        hidden_for: [...status.hidden_for],
    }));
};

syncItems();

watch(
    () => props.statuses,
    () => syncItems(),
    { deep: true },
);

const submitCreate = (): void => {
    createForm.post(`/boards/${props.board.id}/statuses`, {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
};

const saveStatus = (item: StatusItem): void => {
    errorText.value = '';

    if (!item.can_edit) {
        return;
    }

    router.put(
        `/boards/${props.board.id}/statuses/${item.id}`,
        {
            name: item.name,
            color: item.color,
            hidden_for: item.hidden_for,
            position: item.position,
        },
        {
            preserveScroll: true,
            onError: (errors) => {
                errorText.value = Object.values(errors).flat()[0] ?? __('statuses.save_error');
            },
        },
    );
};

const onDragStart = (index: number): void => {
    if (!props.can_manage) {
        return;
    }

    dragIndex.value = index;
};

const onDrop = (index: number): void => {
    if (!props.can_manage || dragIndex.value === null || dragIndex.value === index) {
        return;
    }

    const moved = items.value.splice(dragIndex.value, 1)[0];
    items.value.splice(index, 0, moved);
    dragIndex.value = null;

    orderForm.order = items.value.map((item) => item.id);
    orderForm.post(`/boards/${props.board.id}/statuses/reorder`, { preserveScroll: true });
};

const openDelete = (item: StatusItem): void => {
    statusToDelete.value = item;
    replacementId.value = '';
    deleteForm.clearErrors();
    deleteForm.replacement_status_id = null;
};

const submitDelete = (): void => {
    if (!statusToDelete.value) {
        return;
    }

    const replacement = statusToDelete.value.cards_count > 0 && replacementId.value !== ''
        ? Number(replacementId.value)
        : null;

    deleteForm.replacement_status_id = replacement;

    deleteForm.delete(`/boards/${props.board.id}/statuses/${statusToDelete.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            statusToDelete.value = null;
            deleteForm.reset();
        },
    });
};

const replacementOptions = (): Array<{ value: number; label: string }> =>
    items.value
        .filter((item) => item.id !== statusToDelete.value?.id)
        .map((item) => ({ value: item.id, label: item.name }));
</script>

<template>
    <Head :title="__('statuses.title')" />
    <AppLayout :title="__('statuses.title')">
        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold">{{ board.name }}</h2>
                    <p class="text-xs text-neutral-500">{{ __('statuses.title') }}</p>
                </div>
                <Link
                    :href="`/projects/${board.project_id}/boards/${board.id}`"
                    class="text-xs text-blue-700 hover:underline"
                >
                    {{ __('statuses.back_to_board') }}
                </Link>
            </div>

            <p v-if="can_manage" class="text-xs text-neutral-500">{{ __('statuses.drag_hint') }}</p>
            <p v-if="errorText" class="text-xs text-red-600">{{ errorText }}</p>

            <ul class="flex flex-col gap-2">
                <li
                    v-for="(item, index) in items"
                    :key="item.id"
                    class="flex flex-col gap-2 rounded border border-neutral-200 bg-white p-3"
                    :draggable="can_manage"
                    @dragstart="onDragStart(index)"
                    @dragover.prevent
                    @drop="onDrop(index)"
                >
                    <div class="flex flex-wrap items-center gap-3">
                        <span
                            class="h-4 w-1.5 shrink-0 rounded"
                            :style="{ backgroundColor: item.color }"
                        />
                        <div class="min-w-48 flex-1">
                            <Input v-model="item.name" :label="__('statuses.name')" />
                        </div>
                        <div class="w-44">
                            <label class="mb-1 block text-xs font-medium text-neutral-700">
                                {{ __('statuses.color') }}
                            </label>
                            <ColorPicker v-model="item.color" />
                        </div>
                        <div class="flex flex-col gap-1 text-xs text-neutral-500">
                            <span v-if="item.is_initial" class="text-blue-700">{{ __('statuses.initial') }}</span>
                            <span v-if="item.is_final" class="text-green-700">{{ __('statuses.final') }}</span>
                            <span>{{ __('statuses.cards_count', { count: item.cards_count }) }}</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            <span class="text-neutral-500">{{ __('statuses.hidden_for') }}:</span>
                            <label
                                v-for="role in roles"
                                :key="role.value"
                                class="flex items-center gap-1.5 text-[13px]"
                            >
                                <input
                                    v-model="item.hidden_for"
                                    type="checkbox"
                                    :value="role.value"
                                    class="h-3.5 w-3.5"
                                    :disabled="!item.can_edit"
                                />
                                {{ role.label }}
                            </label>
                        </div>
                        <div class="ml-auto flex gap-2">
                            <Button
                                v-if="item.can_edit"
                                size="sm"
                                :disabled="orderForm.processing"
                                @click="saveStatus(item)"
                            >
                                {{ __('statuses.save') }}
                            </Button>
                            <Button
                                v-if="item.can_delete && !item.is_initial && !item.is_final"
                                size="sm"
                                variant="danger"
                                @click="openDelete(item)"
                            >
                                {{ __('statuses.delete') }}
                            </Button>
                        </div>
                    </div>
                </li>
            </ul>

            <p v-if="items.length === 0" class="text-xs text-neutral-500">{{ __('statuses.empty') }}</p>

            <section v-if="can_manage" class="rounded border border-neutral-200 bg-white p-4">
                <h3 class="mb-3 text-sm font-semibold">{{ __('statuses.create_title') }}</h3>
                <form class="flex flex-wrap items-end gap-3" @submit.prevent="submitCreate">
                    <div class="min-w-52 flex-1">
                        <Input
                            v-model="createForm.name"
                            :label="__('statuses.name')"
                            :error="createForm.errors.name"
                            required
                        />
                    </div>
                    <div class="w-40">
                        <label class="mb-1 block text-xs font-medium text-neutral-700">
                            {{ __('statuses.color') }}
                        </label>
                        <ColorPicker v-model="createForm.color" />
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="text-neutral-500">{{ __('statuses.hidden_for') }}:</span>
                        <label
                            v-for="role in roles"
                            :key="role.value"
                            class="flex items-center gap-1.5 text-[13px]"
                        >
                            <input v-model="createForm.hidden_for" type="checkbox" :value="role.value" class="h-3.5 w-3.5" />
                            {{ role.label }}
                        </label>
                    </div>
                    <Button type="submit" size="sm" :disabled="createForm.processing">
                        {{ __('statuses.create') }}
                    </Button>
                </form>
            </section>
        </div>

        <Modal :show="statusToDelete !== null" :title="__('statuses.delete_confirm')" @close="statusToDelete = null">
            <p class="mb-2 text-[13px]">{{ statusToDelete?.name }}</p>
            <p v-if="statusToDelete && statusToDelete.cards_count > 0" class="mb-2 text-xs text-amber-700">
                {{ __('statuses.cards_count', { count: statusToDelete.cards_count }) }}
            </p>
            <div v-if="statusToDelete && statusToDelete.cards_count > 0">
                <Select
                    v-model="replacementId"
                    :label="__('statuses.replacement')"
                    :options="replacementOptions()"
                    :placeholder="__('statuses.replacement_placeholder')"
                    :error="deleteForm.errors.replacement_status_id"
                />
            </div>
            <template #footer>
                <Button variant="secondary" @click="statusToDelete = null">{{ __('statuses.cancel') }}</Button>
                <Button
                    variant="danger"
                    :disabled="deleteForm.processing || (statusToDelete?.cards_count ?? 0) > 0 && replacementId === ''"
                    @click="submitDelete"
                >
                    {{ __('statuses.delete') }}
                </Button>
            </template>
        </Modal>
    </AppLayout>
</template>
