<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import { useTranslations } from '@/lib/i18n';

const { __ } = useTranslations();

const form = useForm({
    login: '',
    password: '',
    remember: false,
});

const submit = (): void => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head :title="__('auth.login_title')" />
    <div class="flex min-h-screen items-center justify-center bg-neutral-50 p-4 text-[13px] text-neutral-900">
        <div class="w-full max-w-sm rounded-lg border border-neutral-200 bg-white p-6 shadow-sm">
            <h1 class="mb-1 text-base font-semibold">{{ __('auth.login_title') }}</h1>
            <p class="mb-4 text-xs text-neutral-500">{{ __('auth.login_subtitle') }}</p>

            <form class="flex flex-col gap-3" @submit.prevent="submit">
                <Input
                    v-model="form.login"
                    :label="__('auth.login')"
                    :placeholder="__('auth.login_placeholder')"
                    :error="form.errors.login"
                    autocomplete="username"
                    required
                />
                <Input
                    v-model="form.password"
                    :label="__('auth.password')"
                    :placeholder="__('auth.password_placeholder')"
                    type="password"
                    :error="form.errors.password"
                    autocomplete="current-password"
                    required
                />
                <label class="flex items-center gap-2 text-xs text-neutral-600">
                    <input v-model="form.remember" type="checkbox" class="h-3.5 w-3.5" />
                    {{ __('auth.remember_me') }}
                </label>
                <Button type="submit" :disabled="form.processing">
                    {{ __('auth.submit') }}
                </Button>
            </form>
        </div>
    </div>
</template>
