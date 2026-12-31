<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import { useTranslations } from '@/lib/i18n';

type ProfileUser = {
    id: number;
    login: string;
    last_name: string;
    first_name: string;
    patronymic: string;
    contact: string;
    role: string;
    role_label: string;
    status: string;
    status_label: string;
    registered_at: string | null;
    last_login_at: string | null;
};

const props = defineProps<{
    user: ProfileUser;
}>();

const { __ } = useTranslations();

const formatDate = (value: string | null): string => {
    if (!value) {
        return '—';
    }

    return new Date(value).toLocaleString('ru-RU');
};

const profileForm = useForm({
    last_name: props.user.last_name,
    first_name: props.user.first_name,
    patronymic: props.user.patronymic,
    contact: props.user.contact,
});

const loginForm = useForm({
    login: props.user.login,
    current_password: '',
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updateProfile = (): void => {
    profileForm.put('/profile', { preserveScroll: true });
};

const updateLogin = (): void => {
    loginForm.put('/profile/login', {
        preserveScroll: true,
        onSuccess: () => loginForm.reset('current_password'),
    });
};

const updatePassword = (): void => {
    passwordForm.put('/profile/password', {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
};
</script>

<template>
    <Head :title="__('profile.title')" />
    <AppLayout :title="__('profile.title')">
        <div class="mx-auto flex max-w-3xl flex-col gap-4">
            <section class="rounded border border-neutral-200 bg-white p-4">
                <h2 class="mb-3 text-sm font-semibold">{{ __('profile.personal_data') }}</h2>

                <form class="flex flex-col gap-3" @submit.prevent="updateProfile">
                    <div class="grid gap-3 sm:grid-cols-3">
                        <Input
                            v-model="profileForm.last_name"
                            :label="__('profile.last_name')"
                            :error="profileForm.errors.last_name"
                            required
                        />
                        <Input
                            v-model="profileForm.first_name"
                            :label="__('profile.first_name')"
                            :error="profileForm.errors.first_name"
                            required
                        />
                        <Input
                            v-model="profileForm.patronymic"
                            :label="__('profile.patronymic')"
                            :error="profileForm.errors.patronymic"
                        />
                    </div>
                    <Input
                        v-model="profileForm.contact"
                        :label="__('profile.contact')"
                        :placeholder="__('profile.contact_hint')"
                        :error="profileForm.errors.contact"
                    />
                    <div class="flex items-center gap-3">
                        <Button type="submit" :disabled="profileForm.processing">
                            {{ __('profile.save_profile') }}
                        </Button>
                        <span v-if="profileForm.recentlySuccessful" class="text-xs text-green-700">
                            {{ __('profile.profile_saved') }}
                        </span>
                    </div>
                </form>
            </section>

            <section class="rounded border border-neutral-200 bg-white p-4">
                <h2 class="mb-3 text-sm font-semibold">{{ __('profile.account_data') }}</h2>
                <dl class="grid grid-cols-1 gap-x-6 gap-y-2 text-[13px] sm:grid-cols-2">
                    <div class="flex justify-between gap-2 border-b border-neutral-100 pb-1.5">
                        <dt class="text-neutral-500">{{ __('profile.role') }}</dt>
                        <dd class="text-neutral-900">{{ user.role_label }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 border-b border-neutral-100 pb-1.5">
                        <dt class="text-neutral-500">{{ __('profile.status') }}</dt>
                        <dd class="text-neutral-900">{{ user.status_label }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 border-b border-neutral-100 pb-1.5">
                        <dt class="text-neutral-500">{{ __('profile.registered_at') }}</dt>
                        <dd class="text-neutral-900">{{ formatDate(user.registered_at) }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 border-b border-neutral-100 pb-1.5">
                        <dt class="text-neutral-500">{{ __('profile.last_login_at') }}</dt>
                        <dd class="text-neutral-900">
                            {{ user.last_login_at ? formatDate(user.last_login_at) : __('profile.never') }}
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="rounded border border-neutral-200 bg-white p-4">
                <h2 class="mb-3 text-sm font-semibold">{{ __('profile.change_login') }}</h2>
                <form class="flex flex-col gap-3" @submit.prevent="updateLogin">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <Input
                            v-model="loginForm.login"
                            :label="__('profile.login')"
                            :error="loginForm.errors.login"
                            required
                        />
                        <Input
                            v-model="loginForm.current_password"
                            :label="__('profile.current_password')"
                            type="password"
                            :error="loginForm.errors.current_password"
                            autocomplete="current-password"
                        />
                    </div>
                    <div class="flex items-center gap-3">
                        <Button type="submit" :disabled="loginForm.processing">
                            {{ __('profile.save_login') }}
                        </Button>
                        <span v-if="loginForm.recentlySuccessful" class="text-xs text-green-700">
                            {{ __('profile.login_saved') }}
                        </span>
                    </div>
                </form>
            </section>

            <section class="rounded border border-neutral-200 bg-white p-4">
                <h2 class="mb-3 text-sm font-semibold">{{ __('profile.change_password') }}</h2>
                <form class="flex flex-col gap-3" @submit.prevent="updatePassword">
                    <Input
                        v-model="passwordForm.current_password"
                        :label="__('profile.current_password')"
                        type="password"
                        :error="passwordForm.errors.current_password"
                        autocomplete="current-password"
                        required
                    />
                    <div class="grid gap-3 sm:grid-cols-2">
                        <Input
                            v-model="passwordForm.password"
                            :label="__('profile.new_password')"
                            type="password"
                            :error="passwordForm.errors.password"
                            autocomplete="new-password"
                            required
                        />
                        <Input
                            v-model="passwordForm.password_confirmation"
                            :label="__('profile.password_confirmation')"
                            type="password"
                            :error="passwordForm.errors.password_confirmation"
                            autocomplete="new-password"
                            required
                        />
                    </div>
                    <div class="flex items-center gap-3">
                        <Button type="submit" :disabled="passwordForm.processing">
                            {{ __('profile.save_password') }}
                        </Button>
                        <span v-if="passwordForm.recentlySuccessful" class="text-xs text-green-700">
                            {{ __('profile.password_saved') }}
                        </span>
                    </div>
                </form>
            </section>
        </div>
    </AppLayout>
</template>
