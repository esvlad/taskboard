<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import { useTranslations } from '@/lib/i18n';

const props = defineProps<{
    board: { id: number; name: string; project_id: number };
    settings: { employees_can_manage_cards: boolean };
    can_edit: boolean;
}>();

const { __ } = useTranslations();

const form = useForm({
    employees_can_manage_cards: props.settings.employees_can_manage_cards,
});

const submit = (): void => {
    form.put(`/boards/${props.board.id}/settings`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="__('boards.settings')" />
    <AppLayout :title="__('boards.settings')">
        <div class="flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold">{{ board.name }}</h2>
                    <p class="text-xs text-neutral-500">{{ __('boards.settings') }}</p>
                </div>
                <Link
                    :href="`/projects/${board.project_id}/boards/${board.id}`"
                    class="text-xs text-blue-700 hover:underline"
                >
                    {{ __('boards.back_to_board') }}
                </Link>
            </div>

            <section class="rounded border border-neutral-200 bg-white p-4">
                <label class="flex items-start gap-2 text-[13px]">
                    <input
                        v-model="form.employees_can_manage_cards"
                        type="checkbox"
                        class="mt-0.5 h-3.5 w-3.5"
                        :disabled="!can_edit || form.processing"
                    />
                    <span>
                        {{ __('boards.employees_can_manage_cards') }}
                        <span v-if="!can_edit" class="block text-[11px] text-neutral-500">
                            {{ __('boards.settings_read_only') }}
                        </span>
                    </span>
                </label>

                <p v-if="form.errors.employees_can_manage_cards" class="mt-2 text-xs text-red-600">
                    {{ form.errors.employees_can_manage_cards }}
                </p>

                <div v-if="can_edit" class="mt-3 flex items-center gap-3">
                    <Button :disabled="form.processing" @click="submit">
                        {{ __('boards.save') }}
                    </Button>
                    <span v-if="form.recentlySuccessful" class="text-xs text-green-700">
                        {{ __('boards.settings_saved') }}
                    </span>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
