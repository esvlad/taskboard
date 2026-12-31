<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';
import Select from '@/Components/Select.vue';
import { useTranslations } from '@/lib/i18n';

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

type TaskCard = {
    id: number;
    assignee_id: number | null;
    assignee_name: string;
    due_date: string | null;
    started_at: string | null;
    closed_at: string | null;
    spent_seconds: number;
    status_history: HistoryItem[];
};

type AssigneeOption = {
    id: number;
    login: string;
    full_name: string;
    role_label: string;
};

const props = defineProps<{
    boardId: number;
    cardId: number;
    card: TaskCard;
    assignees: AssigneeOption[];
    canManage: boolean;
    canAssign: boolean;
}>();

const { __ } = useTranslations();

const assigneeId = ref<string | number>('');
const dueDate = ref('');
const errorText = ref('');
const nowMs = ref(Date.now());
let timerId: number | null = null;

const syncFromCard = (): void => {
    assigneeId.value = props.card.assignee_id ?? '';
    dueDate.value = props.card.due_date ? props.card.due_date.slice(0, 10) : '';
};

syncFromCard();

watch(
    () => [props.card.id, props.card.assignee_id, props.card.due_date],
    () => syncFromCard(),
);

onMounted(() => {
    timerId = window.setInterval(() => {
        nowMs.value = Date.now();
    }, 1000);
});

onUnmounted(() => {
    if (timerId !== null) {
        window.clearInterval(timerId);
    }
});

const isRunning = computed(
    () => props.card.started_at !== null && props.card.closed_at === null,
);

const isClosed = computed(() => props.card.closed_at !== null);

const totalSeconds = computed(() => {
    const base = Number(props.card.spent_seconds ?? 0);

    if (!isRunning.value || !props.card.started_at) {
        return base;
    }

    const startMs = new Date(props.card.started_at).getTime();
    const extra = Math.max(0, Math.floor((nowMs.value - startMs) / 1000));

    return base + extra;
});

const formatDuration = (seconds: number): string => {
    const safe = Math.max(0, Math.floor(seconds));
    const h = Math.floor(safe / 3600);
    const m = Math.floor((safe % 3600) / 60);
    const s = safe % 60;

    return [h, m, s].map((value) => String(value).padStart(2, '0')).join(':');
};

const formatDate = (value: string | null): string => {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleString('ru-RU');
};

const assigneeOptions = computed(() => [
    { value: '', label: __('tasks.not_assigned') },
    ...props.assignees.map((user) => ({
        value: user.id,
        label: `${user.full_name || user.login} (${user.login}) — ${user.role_label}`,
    })),
]);

const saveFields = (): void => {
    errorText.value = '';

    const payload: Record<string, unknown> = {
        due_date: dueDate.value || null,
    };

    if (props.canAssign) {
        payload.assignee_id = assigneeId.value === '' ? null : Number(assigneeId.value);
    }

    router.patch(`/boards/${props.boardId}/cards/${props.cardId}/task`, payload, {
        preserveScroll: true,
        onError: (errors) => {
            errorText.value = Object.values(errors).flat()[0] ?? __('tasks.save_error');
        },
    });
};

const startTask = (): void => {
    router.post(`/boards/${props.boardId}/cards/${props.cardId}/task/start`, {}, { preserveScroll: true });
};

const stopTask = (): void => {
    router.post(`/boards/${props.boardId}/cards/${props.cardId}/task/stop`, {}, { preserveScroll: true });
};

const closeTask = (): void => {
    router.post(`/boards/${props.boardId}/cards/${props.cardId}/task/close`, {}, { preserveScroll: true });
};
</script>

<template>
    <section class="mt-4 flex flex-col gap-3 border-t border-neutral-200 pt-3">
        <h4 class="text-sm font-semibold">{{ __('tasks.title') }}</h4>

        <p v-if="errorText" class="text-xs text-red-600">{{ errorText }}</p>

        <div class="grid gap-3 sm:grid-cols-2">
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium text-neutral-700">{{ __('tasks.assignee') }}</label>
                <Select
                    v-model="assigneeId"
                    :options="assigneeOptions"
                    :disabled="!canAssign || !canManage"
                />
                <span v-if="!canAssign" class="text-[11px] text-neutral-500">
                    {{ card.assignee_name || __('tasks.not_assigned') }}
                </span>
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium text-neutral-700">{{ __('tasks.due_date') }}</label>
                <input
                    v-model="dueDate"
                    type="date"
                    class="rounded border border-neutral-300 px-2 py-1.5 text-[13px] outline-none focus:ring-2 focus:ring-neutral-300 disabled:bg-neutral-100"
                    :disabled="!canManage"
                />
            </div>
        </div>

        <div class="flex items-center gap-3">
            <Button size="sm" :disabled="!canManage" @click="saveFields">
                {{ __('tasks.save') }}
            </Button>
        </div>

        <div class="flex flex-wrap items-center gap-3 rounded border border-neutral-100 bg-neutral-50 p-2 text-xs">
            <span class="font-medium text-neutral-700">{{ __('tasks.spent') }}:</span>
            <span class="font-mono">{{ formatDuration(totalSeconds) }}</span>
            <span v-if="isRunning" class="text-green-700">{{ __('tasks.running') }}</span>
            <span v-if="isClosed" class="text-neutral-500">{{ __('tasks.closed') }}</span>

            <span class="flex gap-2">
                <Button
                    v-if="!isRunning && !isClosed"
                    size="sm"
                    :disabled="!canManage"
                    @click="startTask"
                >
                    {{ __('tasks.start') }}
                </Button>
                <Button
                    v-if="isRunning"
                    size="sm"
                    variant="secondary"
                    :disabled="!canManage"
                    @click="stopTask"
                >
                    {{ __('tasks.stop') }}
                </Button>
                <Button
                    v-if="!isClosed"
                    size="sm"
                    variant="secondary"
                    :disabled="!canManage"
                    @click="closeTask"
                >
                    {{ __('tasks.close') }}
                </Button>
            </span>
        </div>

        <div class="grid gap-1 text-xs text-neutral-600 sm:grid-cols-2">
            <div>{{ __('tasks.started_at') }}: {{ formatDate(card.started_at) }}</div>
            <div>{{ __('tasks.closed_at') }}: {{ formatDate(card.closed_at) }}</div>
        </div>

        <div class="flex flex-col gap-1 border-t border-neutral-100 pt-2">
            <h5 class="text-xs font-semibold text-neutral-700">{{ __('tasks.timeline') }}</h5>
            <p v-if="card.status_history.length === 0" class="text-xs text-neutral-500">
                {{ __('tasks.timeline_empty') }}
            </p>
            <ul v-else class="flex flex-col gap-1 text-xs text-neutral-600">
                <li
                    v-for="history in card.status_history"
                    :key="history.id"
                    class="flex items-center gap-2"
                >
                    <span class="font-medium">
                        {{ history.from_status_name ?? __('tasks.created_card') }}
                    </span>
                    <span>→</span>
                    <span class="font-medium">{{ history.to_status_name }}</span>
                    <span class="ml-auto whitespace-nowrap text-neutral-400">
                        {{ history.user_name }} · {{ formatDate(history.changed_at) }}
                    </span>
                </li>
            </ul>
        </div>
    </section>
</template>
