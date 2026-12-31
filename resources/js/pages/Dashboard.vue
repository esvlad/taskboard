<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Badge from '@/Components/Badge.vue';
import Button from '@/Components/Button.vue';
import Drawer from '@/Components/Drawer.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Select from '@/Components/Select.vue';
import Textarea from '@/Components/Textarea.vue';
import Toast from '@/Components/Toast.vue';
import { useTranslations } from '@/lib/i18n';

type StatusCounter = {
    id: number;
    name: string;
    color: string;
    cards_count: number;
};

type BoardLink = {
    id: number;
    name: string;
    url: string;
};

type ProjectSummary = {
    id: number;
    name: string;
    description: string;
    url: string;
    boards_count: number;
    boards: BoardLink[];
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

type UserRow = {
    id: number;
    login: string;
    email: string;
    last_name: string;
    first_name: string;
    patronymic: string;
    full_name: string;
    role: string;
    role_label: string;
    status: string;
    status_label: string;
    is_deleted: boolean;
    registered_at: string | null;
    last_login_at: string | null;
    can_update: boolean;
    can_delete: boolean;
};

type RoleOption = {
    value: string;
    label: string;
};

const props = defineProps<{
    projects: ProjectSummary[];
    recent_cards: RecentCard[];
    activity: ActivityRow[];
    can_create_project: boolean;
    projects_index_url: string;
    users: UserRow[];
    user_roles: RoleOption[];
    roles: string[];
    can_manage_users: boolean;
}>();

const { __ } = useTranslations();
const page = usePage();
const flash = computed(
    () =>
        (page.props as { flash?: { success?: string | null; error?: string | null } }).flash ?? {},
);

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

const truncateDescription = (value: string | null): string => {
    if (!value) {
        return '—';
    }

    if (value.length <= 300) {
        return value;
    }

    return `${value.slice(0, 299).trimEnd()}…`;
};

const toDateInput = (value: string | null): string => {
    if (!value) {
        return '';
    }

    const date = new Date(value);
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
};

/* Уведомления */

type ToastType = 'success' | 'error' | 'info';

const toast = ref<{ show: boolean; message: string; type: ToastType }>({
    show: false,
    message: '',
    type: 'success',
});

let toastTimer: ReturnType<typeof setTimeout> | null = null;

const showToast = (message: string, type: ToastType = 'success'): void => {
    toast.value = { show: true, message, type };

    if (toastTimer) {
        clearTimeout(toastTimer);
    }

    toastTimer = setTimeout(() => {
        toast.value.show = false;
    }, 4000);
};

watch(
    () => flash.value.success,
    (message) => {
        if (message) {
            showToast(message, 'success');
        }
    },
    { immediate: true },
);

watch(
    () => flash.value.error,
    (message) => {
        if (message) {
            showToast(message, 'error');
        }
    },
    { immediate: true },
);

/* Создание проекта */

const showProjectDrawer = ref(false);

const projectForm = useForm<{
    name: string;
    description: string;
    files: File[];
}>({
    name: '',
    description: '',
    files: [],
});

const projectFilesError = computed(() => {
    const errors = projectForm.errors as Record<string, string | undefined>;

    return errors.files ?? errors['files.0'] ?? '';
});

const openProjectCreate = (): void => {
    projectForm.clearErrors();
    projectForm.name = '';
    projectForm.description = '';
    projectForm.files = [];
    showProjectDrawer.value = true;
};

const closeProjectDrawer = (): void => {
    showProjectDrawer.value = false;
    projectForm.clearErrors();
};

const onProjectFilesChange = (event: Event): void => {
    const target = event.target as HTMLInputElement;
    projectForm.files = Array.from(target.files ?? []);
};

const submitProject = (): void => {
    projectForm.post('/projects', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            showProjectDrawer.value = false;
            projectForm.reset();
        },
    });
};

/* Пользователи */

const searchQuery = ref('');
const showDeleted = ref(false);
const registeredDate = ref('');

const filteredUsers = computed<UserRow[]>(() => {
    let list = props.users;

    if (!showDeleted.value) {
        list = list.filter((user) => !user.is_deleted);
    }

    const query = searchQuery.value.trim().toLowerCase();

    if (query.length > 2) {
        list = list.filter((user) =>
            [user.full_name, user.login, user.email].some((value) =>
                (value ?? '').toLowerCase().includes(query),
            ),
        );
    }

    if (registeredDate.value !== '') {
        list = list.filter((user) => toDateInput(user.registered_at) === registeredDate.value);
    }

    return list;
});

const clearSearch = (): void => {
    searchQuery.value = '';
};

type UserDrawerMode = 'create' | 'edit' | null;

const userDrawerMode = ref<UserDrawerMode>(null);
const editingUserId = ref<number | null>(null);

const userRoleOptions = computed(() =>
    props.user_roles.map((role) => ({ value: role.value, label: role.label })),
);

const userForm = useForm<{
    login: string;
    email: string;
    password: string;
    role: string;
}>({
    login: '',
    email: '',
    password: '',
    role: props.user_roles.some((role) => role.value === 'employee')
        ? 'employee'
        : (props.user_roles[0]?.value ?? ''),
});

const openUserCreate = (): void => {
    userForm.clearErrors();
    userForm.login = '';
    userForm.email = '';
    userForm.password = '';
    userForm.role = props.user_roles.some((role) => role.value === 'employee')
        ? 'employee'
        : (props.user_roles[0]?.value ?? '');
    editingUserId.value = null;
    userDrawerMode.value = 'create';
};

const openUserEdit = (user: UserRow): void => {
    if (!user.can_update) {
        return;
    }

    userForm.clearErrors();
    userForm.login = user.login;
    userForm.email = user.email ?? '';
    userForm.password = '';
    userForm.role = user.role;
    editingUserId.value = user.id;
    userDrawerMode.value = 'edit';
};

const closeUserDrawer = (): void => {
    userDrawerMode.value = null;
    editingUserId.value = null;
    userForm.clearErrors();
    userForm.reset();
};

const submitUser = (): void => {
    if (userDrawerMode.value === 'create') {
        userForm.post('/users', {
            preserveScroll: true,
            onSuccess: () => {
                closeUserDrawer();
            },
        });

        return;
    }

    if (userDrawerMode.value === 'edit' && editingUserId.value !== null) {
        userForm.put(`/users/${editingUserId.value}`, {
            preserveScroll: true,
            onSuccess: () => {
                closeUserDrawer();
            },
        });
    }
};

const pendingDelete = ref<UserRow | null>(null);

const askDelete = (user: UserRow): void => {
    pendingDelete.value = user;
};

const confirmDelete = (): void => {
    const user = pendingDelete.value;

    if (!user) {
        return;
    }

    router.delete(`/users/${user.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            pendingDelete.value = null;
        },
    });
};
</script>

<template>
    <Head :title="__('dashboard.title')" />
    <AppLayout :title="__('dashboard.title')" :projects="sidebarProjects">
        <div class="grid grid-cols-1 gap-4" :class="can_manage_users ? 'xl:grid-cols-2' : ''">
            <div class="flex min-w-0 flex-col gap-4">
                <section class="flex flex-col gap-3">
                    <div class="flex flex-col items-start gap-2">
                        <h2 class="text-[18px] font-semibold">{{ __('dashboard.projects') }}</h2>
                        <Button v-if="can_create_project" size="sm" @click="openProjectCreate">
                            {{ __('dashboard.add_project') }}
                        </Button>
                    </div>

                    <div
                        v-if="projects.length === 0"
                        class="rounded border border-neutral-200 bg-white p-6 text-center"
                    >
                        <h3 class="text-sm font-semibold text-neutral-900">
                            {{ __('dashboard.empty') }}
                        </h3>
                        <p class="mt-1 text-xs text-neutral-500">{{ __('dashboard.empty_hint') }}</p>
                        <Link
                            v-if="!can_create_project"
                            :href="projects_index_url"
                            class="mt-3 inline-flex rounded border border-neutral-900 bg-neutral-900 px-3 py-1.5 text-[13px] text-white hover:bg-neutral-800"
                        >
                            {{ __('dashboard.open_projects') }}
                        </Link>
                    </div>

                    <div v-else class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <div v-for="project in projects" :key="project.id" class="relative">
                            <div class="flex h-full flex-col gap-2 rounded border border-neutral-200 bg-white p-4">
                                <Link
                                    :href="project.url"
                                    class="min-w-0 truncate text-sm font-semibold text-blue-700 hover:underline"
                                >
                                    {{ project.name }}
                                </Link>
                                <p class="break-words whitespace-pre-line text-xs text-neutral-600">
                                    {{ truncateDescription(project.description) }}
                                </p>
                                <div class="mt-auto text-xs text-neutral-500">
                                    {{ __('dashboard.boards_count', { count: project.boards_count }) }}
                                    ·
                                    {{ __('dashboard.cards_count', { count: project.cards_count }) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section v-if="recent_cards.length > 0" class="rounded border border-neutral-200 bg-white p-4">
                    <h2 class="mb-3 text-[18px] font-semibold">{{ __('dashboard.recent_cards') }}</h2>

                    <ul class="flex flex-col divide-y divide-neutral-100">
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

                <section v-if="activity.length > 0" class="rounded border border-neutral-200 bg-white p-4">
                    <h2 class="mb-3 text-[18px] font-semibold">{{ __('dashboard.activity') }}</h2>

                    <ul class="flex flex-col divide-y divide-neutral-100 text-xs text-neutral-600">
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
            </div>

            <section
                v-if="can_manage_users"
                class="flex min-w-0 flex-col gap-3 rounded border border-neutral-200 bg-white p-4"
            >
                <div class="flex flex-col items-start gap-2">
                    <h2 class="text-[18px] font-semibold">{{ __('users.title') }}</h2>
                    <Button size="sm" @click="openUserCreate">{{ __('users.add') }}</Button>
                </div>

                <div class="relative">
                    <input
                        v-model="searchQuery"
                        type="text"
                        class="w-full rounded border border-neutral-300 px-2.5 py-1.5 pr-8 text-[13px] outline-none placeholder:text-neutral-400 focus:ring-2 focus:ring-neutral-300"
                        :placeholder="__('users.search_placeholder')"
                    />
                    <button
                        v-if="searchQuery.length > 0"
                        type="button"
                        class="absolute top-1/2 right-2 -translate-y-1/2 text-neutral-500 hover:text-neutral-900"
                        aria-label="Очистить поиск"
                        @click="clearSearch"
                    >
                        ✕
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <label
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded border border-neutral-300 bg-neutral-50 px-2 py-1"
                    >
                        <input v-model="showDeleted" type="checkbox" class="h-3.5 w-3.5" />
                        {{ __('users.show_deleted') }}
                    </label>
                    <label
                        class="inline-flex items-center gap-1.5 rounded border border-neutral-300 bg-neutral-50 px-2 py-1"
                    >
                        <span>{{ __('users.registered_filter') }}</span>
                        <input
                            v-model="registeredDate"
                            type="date"
                            class="rounded border border-neutral-300 bg-white px-1 py-0.5 text-xs"
                        />
                    </label>
                    <button
                        v-if="registeredDate !== ''"
                        type="button"
                        class="text-blue-700 hover:underline"
                        @click="registeredDate = ''"
                    >
                        ✕
                    </button>
                </div>

                <div class="overflow-x-auto rounded border border-neutral-200">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-neutral-200 bg-neutral-50 text-xs text-neutral-500">
                            <tr>
                                <th class="px-2 py-2 font-medium">{{ __('users.id') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('users.login') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('users.email') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('users.registered_at') }}</th>
                                <th class="px-2 py-2 font-medium">{{ __('users.last_login_at') }}</th>
                                <th class="w-8 px-2 py-2 font-medium" />
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="filteredUsers.length === 0">
                                <td colspan="6" class="px-3 py-4 text-center text-neutral-500">
                                    {{ __('users.empty') }}
                                </td>
                            </tr>
                            <tr
                                v-for="user in filteredUsers"
                                :key="user.id"
                                class="border-b border-neutral-100 last:border-b-0"
                                :class="user.is_deleted ? 'bg-neutral-50 text-neutral-400' : ''"
                            >
                                <td class="px-2 py-2">{{ user.id }}</td>
                                <td class="px-2 py-2">
                                    <button
                                        v-if="user.can_update"
                                        type="button"
                                        class="font-mono text-xs text-blue-700 hover:underline"
                                        @click="openUserEdit(user)"
                                    >
                                        {{ user.login }}
                                    </button>
                                    <span v-else class="font-mono text-xs">{{ user.login }}</span>
                                </td>
                                <td class="px-2 py-2">{{ user.email || '—' }}</td>
                                <td class="px-2 py-2 whitespace-nowrap">
                                    {{ formatDate(user.registered_at) }}
                                </td>
                                <td class="px-2 py-2 whitespace-nowrap">
                                    {{ user.last_login_at ? formatDate(user.last_login_at) : __('users.never') }}
                                </td>
                                <td class="px-2 py-2 text-right">
                                    <button
                                        v-if="user.can_delete"
                                        type="button"
                                        class="text-neutral-400 hover:text-red-600"
                                        :title="__('common.delete')"
                                        aria-label="Удалить пользователя"
                                        @click="askDelete(user)"
                                    >
                                        ✕
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <Drawer
            :show="showProjectDrawer"
            :title="__('projects.create_title')"
            @close="closeProjectDrawer"
        >
            <form class="flex flex-col gap-3" @submit.prevent="submitProject">
                <Input
                    v-model="projectForm.name"
                    :label="__('projects.name')"
                    :error="projectForm.errors.name"
                    required
                />
                <Textarea
                    v-model="projectForm.description"
                    :label="__('projects.description')"
                    :error="projectForm.errors.description"
                    :rows="4"
                />
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-medium text-neutral-700">
                        {{ __('files.attachments_title') }}
                    </label>
                    <input type="file" multiple class="text-[13px]" @change="onProjectFilesChange" />
                    <p v-if="projectFilesError" class="text-xs text-red-600">{{ projectFilesError }}</p>
                    <ul
                        v-if="projectForm.files.length > 0"
                        class="flex flex-col gap-0.5 text-xs text-neutral-600"
                    >
                        <li v-for="file in projectForm.files" :key="file.name">{{ file.name }}</li>
                    </ul>
                </div>
            </form>
            <template #footer>
                <Button variant="secondary" @click="closeProjectDrawer">
                    {{ __('common.cancel') }}
                </Button>
                <Button type="submit" :disabled="projectForm.processing" @click="submitProject">
                    {{ __('common.create') }}
                </Button>
            </template>
        </Drawer>

        <Drawer
            :show="userDrawerMode !== null"
            :title="userDrawerMode === 'create' ? __('users.create_title') : __('users.edit_title')"
            @close="closeUserDrawer"
        >
            <form class="flex flex-col gap-3" @submit.prevent="submitUser">
                <Select
                    v-model="userForm.role"
                    :label="__('users.role')"
                    :options="userRoleOptions"
                    :placeholder="__('users.role_placeholder')"
                    :error="userForm.errors.role"
                />
                <Input
                    v-model="userForm.login"
                    :label="__('users.login')"
                    :error="userForm.errors.login"
                    required
                />
                <Input
                    v-model="userForm.email"
                    :label="__('users.email')"
                    type="email"
                    :error="userForm.errors.email"
                />
                <Input
                    v-model="userForm.password"
                    :label="userDrawerMode === 'create' ? __('users.password') : __('users.new_password')"
                    type="password"
                    :placeholder="userDrawerMode === 'create' ? '' : __('users.new_password_placeholder')"
                    :required="userDrawerMode === 'create'"
                    :error="userForm.errors.password"
                />
            </form>
            <template #footer>
                <Button variant="secondary" @click="closeUserDrawer">
                    {{ __('common.cancel') }}
                </Button>
                <Button type="submit" :disabled="userForm.processing" @click="submitUser">
                    {{ __('common.save') }}
                </Button>
            </template>
        </Drawer>

        <Modal
            :show="pendingDelete !== null"
            :title="__('users.delete_confirm_title')"
            @close="pendingDelete = null"
        >
            <p class="text-[13px] text-neutral-700">
                {{ __('users.delete_confirm_text', { login: pendingDelete?.login ?? '' }) }}
            </p>
            <template #footer>
                <Button variant="secondary" @click="pendingDelete = null">
                    {{ __('common.cancel') }}
                </Button>
                <Button variant="danger" :disabled="false" @click="confirmDelete">
                    {{ __('common.delete') }}
                </Button>
            </template>
        </Modal>

        <Toast
            :show="toast.show"
            :message="toast.message"
            :type="toast.type"
            @close="toast.show = false"
        />
    </AppLayout>
</template>
