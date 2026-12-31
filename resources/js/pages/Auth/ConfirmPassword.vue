<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import { useTranslations } from '@/lib/i18n';

const { __ } = useTranslations();

const form = useForm({
    password: '',
});

const submit = (): void => {
    form.post('/user/confirm-password');
};
</script>

<template>
    <Head :title="__('auth.confirm_password_title')" />
    <div class="flex min-h-screen items-center justify-center bg-neutral-50 p-4 text-[13px] text-neutral-900">
        <div class="w-full max-w-sm rounded-lg border border-neutral-200 bg-white p-6 shadow-sm">
            <h1 class="mb-1 text-base font-semibold">{{ __('auth.confirm_password_title') }}</h1>
            <p class="mb-4 text-xs text-neutral-500">{{ __('auth.confirm_password_subtitle') }}</p>

            <form class="flex flex-col gap-3" @submit.prevent="submit">
                <Input
                    v-model="form.password"
                    :label="__('auth.password')"
                    :placeholder="__('auth.password_placeholder')"
                    type="password"
                    :error="form.errors.password"
                    autocomplete="current-password"
                    required
                />
                <Button type="submit" :disabled="form.processing">
                    {{ __('auth.confirm_password_submit') }}
                </Button>
            </form>
        </div>
    </div>
</template>
