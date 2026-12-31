<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Badge from '@/Components/Badge.vue';
import { useTranslations } from '@/lib/i18n';

type StatusCounter = {
    id: number;
    name: string;
    color: string;
    cards_count: number;
};

type ProjectSummary = {
    id: number;
    name: string;
    description: string;
    url: string;
    boards_count: number;
    boards: Array<{ id: number; name: string; url: string }>;
    statuses: StatusCounter[];
    cards_count: number;
};

type RecentCard = {
    id: number;
    title: string;
    type: 'task' | 'note';
    status_id: number;
    status_name: string;
    status_color: string;
    board_id: number;
    board_name: string;
    project_id: number | null;
    project_name: string;
    assignee_name: string;
    due_date: string | null;
    url: string;
};

type ActivityRow = {
    id: number;
    card_id: number;
    card_title: string;
    from_status_name: string | null;
    to_status_name: string;
    user_name: string;
    changed_at: string | null;
    url: string;
};

const props = defineProps<{
    projects: ProjectSummary[];
    recent_cards: RecentCard[];
    activity: ActivityRow[];
    can_create_project: boolean;
    projects_index_url: string;
}>();

const { __ } = useTranslations();

const sidebarProjects = computed(() =>
    props.projects.map((project) => ({
        id: project.id,
        name: project.name,
        url: project.url,
    })),
);

const formatDate = (value: string | null): string => {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleString('ru-RU');
};
</script>

<template>
    <Head :title="__('dashboard.title')" />
    <AppLayout :title="__('dashboard.title')" :projects="sidebarProjects">
        <div class="flex flex-col gap-4">
            <section v-if="projects.length === 0" class="rounded border border-neutral-200 bg-white p-6 text-center">
                <h2 class="text-sm font-semibold text-neutral-900">{{ __('dashboard.empty') }}</h2>
                <p class="mt-1 text-xs text-neutral-500">{{ __('dashboard.empty_hint') }}</p>
                <Link
                    :href="projects_index_url"
                    class="mt-3 inline-flex rounded border border-neutral-900 bg-neutral-900 px-3 py-1.5 text-[13px] text-white hover:bg-neutral-800"
                >
                    {{ can_create_project ? __('dashboard.create_project') : __('dashboard.open_projects') }}
                </Link>
            </section>

            <template v-else>
                <section class="flex flex-col gap-3">
                    <h2 class="text-sm font-semibold">{{ __('dashboard.projects') }}</h2>

                    <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                        <div
                            v-for="project in projects"
                            :key="project.id"
                            class="flex flex-col gap-2 rounded border border-neutral-200 bg-white p-4"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <Link :href="project.url" class="text-sm font-semibold text-blue-700 hover:underline">
                                    {{ project.name }}
                                </Link>
                                <span class="text-xs text-neutral-400">
                                    {{ __('dashboard.boards_count', { count: project.boards_count }) }}
                                </span>
                            </div>
                            <p class="text-xs text-neutral-600">
                                {{ project.description || '—' }}
                            </p>
                            <div class="text-xs text-neutral-500">
                                {{ __('dashboard.cards_count', { count: project.cards_count }) }}
                            </div>

                            <div v-if="project.statuses.length > 0" class="flex flex-col gap-1">
                                <span class="text-[11px] font-medium text-neutral-500">
                                    {{ __('dashboard.status_counters') }}
                                </span>
                                <div class="flex flex-wrap gap-1.5">
                                    <span
                                        v-for="status in project.statuses"
                                        :key="status.id"
                                        class="inline-flex items-center gap-1 rounded border border-neutral-200 px-1.5 py-0.5 text-[11px]"
                                    >
                                        <span
                                            class="h-2 w-2 rounded-full"
                                            :style="{ backgroundColor: status.color }"
                                        />
                                        {{ status.name }}
                                        <span class="font-medium">{{ status.cards_count }}</span>
                                    </span>
                                </div>
                            </div>

                            <div class="mt-auto flex flex-wrap gap-2 pt-1 text-xs">
                                <Link :href="project.url" class="text-blue-700 hover:underline">
                                    {{ __('dashboard.open') }}
                                </Link>
                                <Link
                                    v-for="board in project.boards"
                                    :key="board.id"
                                    :href="board.url"
                                    class="text-neutral-500 hover:underline"
                                >
                                    {{ board.name }}
                                </Link>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="rounded border border-neutral-200 bg-white p-4">
                    <h2 class="mb-3 text-sm font-semibold">{{ __('dashboard.recent_cards') }}</h2>

                    <p v-if="recent_cards.length === 0" class="text-xs text-neutral-500">
                        {{ __('dashboard.recent_empty') }}
                    </p>

                    <ul v-else class="flex flex-col divide-y divide-neutral-100">
                        <li
                            v-for="card in recent_cards"
                            :key="card.id"
                            class="flex flex-wrap items-center gap-2 py-2 text-[13px]"
                        >
                            <Badge :variant="card.type === 'task' ? 'task' : 'note'">
                                {{ card.type === 'task' ? __('cards.type_task') : __('cards.type_note') }}
                            </Badge>
                            <Link :href="card.url" class="font-medium text-blue-700 hover:underline">
                                {{ card.title }}
                            </Link>
                            <span class="inline-flex items-center gap-1 text-xs text-neutral-500">
                                <span
                                    class="h-2 w-2 rounded-full"
                                    :style="{ backgroundColor: card.status_color }"
                                />
                                {{ card.status_name }}
                            </span>
                            <span class="text-xs text-neutral-400">
                                {{ card.project_name }} → {{ card.board_name }}
                            </span>
                            <span class="ml-auto text-xs text-neutral-500">
                                {{ __('dashboard.assigned') }}:
                                {{ card.assignee_name || __('dashboard.no_assignee') }}
                            </span>
                            <span v-if="card.due_date" class="text-xs text-neutral-500">
                                {{ __('dashboard.due') }}: {{ formatDate(card.due_date) }}
                            </span>
                        </li>
                    </ul>
                </section>

                <section class="rounded border border-neutral-200 bg-white p-4">
                    <h2 class="mb-3 text-sm font-semibold">{{ __('dashboard.activity') }}</h2>

                    <p v-if="activity.length === 0" class="text-xs text-neutral-500">
                        {{ __('dashboard.activity_empty') }}
                    </p>

                    <ul v-else class="flex flex-col divide-y divide-neutral-100 text-xs text-neutral-600">
                        <li v-for="item in activity" :key="item.id" class="flex flex-wrap items-center gap-2 py-1.5">
                            <Link :href="item.url" class="font-medium text-blue-700 hover:underline">
                                {{ item.card_title }}
                            </Link>
                            <span>
                                {{ item.from_status_name || '—' }} → {{ item.to_status_name }}
                            </span>
                            <span class="ml-auto text-neutral-400">
                                {{ item.user_name }} · {{ formatDate(item.changed_at) }}
                            </span>
                        </li>
                    </ul>
                </section>
            </template>
        </div>
    </AppLayout>
</template>
