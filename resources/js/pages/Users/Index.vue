<script setup lang="ts">
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import Dot from '@/Components/Dot.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Select from '@/Components/Select.vue';
import { useTranslations } from '@/lib/i18n';

type UserRow = {
    id: number;
    login: string;
    last_name: string;
    first_name: string;
    patronymic: string;
    full_name: string;
    contact: string;
    role: string;
    role_label: string;
    status: string;
    status_label: string;
    registered_at: string | null;
    last_login_at: string | null;
    last_seen_at: string | null;
    is_online: boolean;
    can_update: boolean;
};

const props = defineProps<{
    users: UserRow[];
    roles: string[];
    can_create: boolean;
}>();

const { __ } = useTranslations();

const showCreate = ref(false);

const createForm = useForm({
    login: '',
    password: '',
    role: props.roles.includes('employee') ? 'employee' : (props.roles[0] ?? ''),
});

const openCreate = (): void => {
    createForm.clearErrors();
    showCreate.value = true;
};

const submitCreate = (): void => {
    createForm.post('/users', {
        preserveScroll: true,
        onSuccess: () => {
            showCreate.value = false;
            createForm.reset();
        },
    });
};

const toggleStatus = (user: UserRow): void => {
    router.patch(
        `/users/${user.id}/status`,
        { status: user.status === 'active' ? 'blocked' : 'active' },
        { preserveScroll: true },
    );
};

const roleLabel = (role: string): string => __(`common.role_${role}`);

const formatDate = (value: string | null): string => {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleString('ru-RU');
};
</script>

<template>
    <Head :title="__('users.title')" />
    <AppLayout :title="__('users.title')">
        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold">{{ __('users.title') }}</h2>
                <Button v-if="can_create" size="sm" @click="openCreate">
                    {{ __('users.create') }}
                </Button>
            </div>

            <div class="overflow-x-auto rounded border border-neutral-200 bg-white">
                <table class="w-full text-left text-[13px]">
                    <thead class="border-b border-neutral-200 bg-neutral-50 text-xs text-neutral-500">
                        <tr>
                            <th class="px-3 py-2 font-medium">{{ __('users.full_name') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('users.login') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('users.contact') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('users.role') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('users.status') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('users.registered_at') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('users.last_login_at') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('users.online') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('users.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="users.length === 0">
                            <td colspan="9" class="px-3 py-4 text-center text-neutral-500">
                                {{ __('users.empty') }}
                            </td>
                        </tr>
                        <tr
                            v-for="user in users"
                            :key="user.id"
                            class="border-b border-neutral-100 last:border-b-0"
                        >
                            <td class="px-3 py-2">{{ user.full_name || '—' }}</td>
                            <td class="px-3 py-2 font-mono text-xs">{{ user.login }}</td>
                            <td class="px-3 py-2">{{ user.contact || '—' }}</td>
                            <td class="px-3 py-2">{{ user.role_label }}</td>
                            <td class="px-3 py-2">{{ user.status_label }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ formatDate(user.registered_at) }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                {{ user.last_login_at ? formatDate(user.last_login_at) : __('users.never') }}
                            </td>
                            <td class="px-3 py-2">
                                <span class="inline-flex items-center gap-1.5">
                                    <Dot
                                        :online="user.is_online"
                                        :title="user.is_online ? __('users.online') : __('users.offline')"
                                    />
                                    <span class="text-xs text-neutral-500">
                                        {{ user.is_online ? __('users.online') : __('users.offline') }}
                                    </span>
                                </span>
                            </td>
                            <td class="px-3 py-2">
                                <Button
                                    v-if="user.can_update"
                                    variant="secondary"
                                    size="sm"
                                    @click="toggleStatus(user)"
                                >
                                    {{ user.status === 'active' ? __('users.block') : __('users.activate') }}
                                </Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Modal :show="showCreate" :title="__('users.create_title')" @close="showCreate = false">
            <form class="flex flex-col gap-3" @submit.prevent="submitCreate">
                <Input
                    v-model="createForm.login"
                    :label="__('users.login')"
                    :error="createForm.errors.login"
                    required
                />
                <Input
                    v-model="createForm.password"
                    :label="__('users.password')"
                    type="password"
                    :error="createForm.errors.password"
                    required
                />
                <Select
                    v-model="createForm.role"
                    :label="__('users.role')"
                    :options="roles.map((role) => ({ value: role, label: roleLabel(role) }))"
                    :placeholder="__('users.role_placeholder')"
                    :error="createForm.errors.role"
                />
            </form>
            <template #footer>
                <Button variant="secondary" @click="showCreate = false">
                    {{ __('common.cancel') }}
                </Button>
                <Button type="submit" :disabled="createForm.processing" @click="submitCreate">
                    {{ __('common.create') }}
                </Button>
            </template>
        </Modal>
    </AppLayout>
</template>
