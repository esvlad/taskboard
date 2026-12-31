<script setup lang="ts">
/**
 * Основной layout приложения: тёмный компактный сайдбар, светлая рабочая область,
 * верхняя панель с именем пользователя и хлебные крошки.
 *
 * Props:
 * - title?: string — заголовок страницы в верхней панели
 * - projects?: Array<{ id: number; name: string; url?: string }> — список проектов в сайдбаре
 * - breadcrumbs?: Array<{ label: string; href?: string }> — хлебные крошки
 *
 * Слот: default — содержимое страницы.
 */
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Avatar from '@/Components/Avatar.vue';
import Dot from '@/Components/Dot.vue';
import { useTranslations } from '@/lib/i18n';

type SidebarProject = { id: number; name: string; url?: string };
type Breadcrumb = { label: string; href?: string };

const props = withDefaults(
    defineProps<{
        title?: string;
        projects?: SidebarProject[];
        breadcrumbs?: Breadcrumb[];
    }>(),
    {
        title: '',
        projects: () => [],
        breadcrumbs: () => [],
    },
);

const { __ } = useTranslations();
const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
const isOnline = (lastSeenAt: string | null): boolean => {
    if (!lastSeenAt) {
        return false;
    }

    return Date.now() - new Date(lastSeenAt).getTime() < 5 * 60 * 1000;
};

const logout = (): void => {
    router.post('/logout');
};

const sharedProjects = computed<SidebarProject[]>(() => {
    const data = page.props as { sidebarProjects?: SidebarProject[] };

    return data.sidebarProjects ?? [];
});

const sidebarProjects = computed<SidebarProject[]>(() =>
    props.projects.length > 0 ? props.projects : sharedProjects.value,
);

const canManageUsers = computed(() =>
    ['super_admin', 'admin', 'manager'].includes(user.value?.role ?? ''),
);
</script>

<template>
    <div class="flex min-h-screen bg-neutral-50 text-[13px] text-neutral-900">
        <aside class="flex w-56 shrink-0 flex-col bg-neutral-900 text-neutral-300">
            <div class="border-b border-neutral-800 px-4 py-3 text-sm font-semibold text-white">
                {{ __('common.app_name') }}
            </div>

            <nav class="flex flex-col gap-0.5 p-2">
                <Link
                    href="/panel"
                    class="rounded px-2 py-1.5 hover:bg-neutral-800 hover:text-white"
                    :class="page.url === '/panel' || page.url === '/dashboard' ? 'bg-neutral-800 text-white' : ''"
                >
                    {{ __('common.nav_dashboard') }}
                </Link>
                <Link
                    v-if="canManageUsers"
                    href="/users"
                    class="rounded px-2 py-1.5 hover:bg-neutral-800 hover:text-white"
                    :class="page.url.startsWith('/users') ? 'bg-neutral-800 text-white' : ''"
                >
                    {{ __('common.nav_users') }}
                </Link>
            </nav>

            <div class="px-4 pt-3 pb-1 text-[11px] font-medium tracking-wide text-neutral-500 uppercase">
                {{ __('common.nav_projects') }}
            </div>
            <div class="flex-1 overflow-y-auto px-2">
                <p v-if="sidebarProjects.length === 0" class="px-2 py-1 text-xs text-neutral-500">
                    {{ __('common.projects_empty') }}
                </p>
                <ul v-else class="flex flex-col gap-0.5">
                    <li v-for="project in sidebarProjects" :key="project.id">
                        <Link
                            :href="project.url ?? `/projects/${project.id}`"
                            class="block truncate rounded px-2 py-1.5 hover:bg-neutral-800 hover:text-white"
                            :class="page.url.startsWith(project.url ?? `/projects/${project.id}`) ? 'bg-neutral-800 text-white' : ''"
                        >
                            {{ project.name }}
                        </Link>
                    </li>
                </ul>
            </div>

            <div v-if="user" class="border-t border-neutral-800 p-3">
                <div class="mb-2 flex items-center gap-2">
                    <Avatar :name="user.full_name" size="sm" />
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-1.5">
                            <span class="truncate text-xs text-white">{{ user.full_name }}</span>
                            <Dot
                                :online="isOnline(user.last_seen_at)"
                                :title="isOnline(user.last_seen_at) ? __('common.online') : __('common.offline')"
                            />
                        </div>
                        <div class="truncate text-[11px] text-neutral-400">
                            {{ user.login }}
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-0.5">
                    <Link
                        href="/profile"
                        class="rounded px-2 py-1 text-xs hover:bg-neutral-800 hover:text-white"
                        :class="page.url.startsWith('/profile') ? 'bg-neutral-800 text-white' : ''"
                    >
                        {{ __('common.nav_profile') }}
                    </Link>
                    <button
                        type="button"
                        class="rounded px-2 py-1 text-left text-xs hover:bg-neutral-800 hover:text-white"
                        @click="logout"
                    >
                        {{ __('common.logout') }}
                    </button>
                </div>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-12 shrink-0 items-center justify-between border-b border-neutral-200 bg-white px-4">
                <h1 class="truncate text-sm font-semibold text-neutral-900">{{ title }}</h1>
                <div v-if="user" class="flex items-center gap-2 text-xs text-neutral-600">
                    <Avatar :name="user.full_name" size="sm" />
                    <span class="truncate">{{ user.full_name }}</span>
                </div>
            </header>

            <nav
                v-if="breadcrumbs.length > 0"
                class="flex items-center gap-1 border-b border-neutral-200 bg-white px-4 py-1.5 text-xs text-neutral-500"
            >
                <template v-for="(crumb, index) in breadcrumbs" :key="index">
                    <span v-if="index > 0">/</span>
                    <Link
                        v-if="crumb.href"
                        :href="crumb.href"
                        class="hover:text-neutral-900 hover:underline"
                    >
                        {{ crumb.label }}
                    </Link>
                    <span v-else class="text-neutral-700">{{ crumb.label }}</span>
                </template>
            </nav>

            <main class="flex-1 overflow-y-auto p-4">
                <slot />
            </main>
        </div>
    </div>
</template>
