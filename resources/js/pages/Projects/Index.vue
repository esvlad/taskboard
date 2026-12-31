<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import Modal from '@/Components/Modal.vue';
import Textarea from '@/Components/Textarea.vue';
import { useTranslations } from '@/lib/i18n';

type ProjectRow = {
    id: number;
    name: string;
    description: string;
    created_by_name: string;
    can_edit: boolean;
};

defineProps<{
    projects: ProjectRow[];
    can_create: boolean;
}>();

const { __ } = useTranslations();

const showCreate = ref(false);
const createForm = useForm({
    name: '',
    description: '',
});

const openCreate = (): void => {
    createForm.clearErrors();
    showCreate.value = true;
};

const submitCreate = (): void => {
    createForm.post('/projects', {
        preserveScroll: true,
        onSuccess: () => {
            showCreate.value = false;
            createForm.reset();
        },
    });
};
</script>

<template>
    <Head :title="__('projects.title')" />
    <AppLayout :title="__('projects.title')">
        <div class="flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold">{{ __('projects.title') }}</h2>
                <Button v-if="can_create" size="sm" @click="openCreate">
                    {{ __('projects.create') }}
                </Button>
            </div>

            <p v-if="projects.length === 0" class="rounded border border-neutral-200 bg-white p-4 text-neutral-500">
                {{ __('projects.empty') }}
            </p>

            <div v-else class="overflow-x-auto rounded border border-neutral-200 bg-white">
                <table class="w-full text-left text-[13px]">
                    <thead class="border-b border-neutral-200 bg-neutral-50 text-xs text-neutral-500">
                        <tr>
                            <th class="px-3 py-2 font-medium">{{ __('projects.name') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('projects.description') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('projects.created_by') }}</th>
                            <th class="px-3 py-2 font-medium">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="project in projects"
                            :key="project.id"
                            class="border-b border-neutral-100 last:border-b-0"
                        >
                            <td class="px-3 py-2 font-medium">{{ project.name }}</td>
                            <td class="max-w-md truncate px-3 py-2 text-neutral-600">
                                {{ project.description || '—' }}
                            </td>
                            <td class="px-3 py-2 text-neutral-600">{{ project.created_by_name || '—' }}</td>
                            <td class="px-3 py-2">
                                <Link
                                    :href="`/projects/${project.id}`"
                                    class="text-blue-700 hover:underline"
                                >
                                    {{ __('projects.open') }}
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Modal :show="showCreate" :title="__('projects.create_title')" @close="showCreate = false">
            <form class="flex flex-col gap-3" @submit.prevent="submitCreate">
                <Input
                    v-model="createForm.name"
                    :label="__('projects.name')"
                    :error="createForm.errors.name"
                    required
                />
                <Textarea
                    v-model="createForm.description"
                    :label="__('projects.description')"
                    :error="createForm.errors.description"
                    :rows="4"
                />
            </form>
            <template #footer>
                <Button variant="secondary" @click="showCreate = false">
                    {{ __('projects.cancel') }}
                </Button>
                <Button type="submit" :disabled="createForm.processing" @click="submitCreate">
                    {{ __('projects.save') }}
                </Button>
            </template>
        </Modal>
    </AppLayout>
</template>
