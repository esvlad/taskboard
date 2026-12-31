<script setup lang="ts">
/**
 * Базовый список комментариев с формой, ответами и редактированием.
 *
 * Props:
 * - commentableType: 'card' | 'board' | 'project'
 * - commentableId: number
 * - comments: массив комментариев с полями id, body, user_id, user_name,
 *   reply_to_id, is_edited, created_at
 */
import { computed, ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import Button from '@/Components/Button.vue';
import Textarea from '@/Components/Textarea.vue';
import { useTranslations } from '@/lib/i18n';

type CommentItem = {
    id: number;
    body: string;
    user_id: number;
    user_name: string;
    reply_to_id: number | null;
    is_edited: boolean;
    created_at: string | null;
};

const props = defineProps<{
    commentableType: 'card' | 'board' | 'project';
    commentableId: number;
    comments: CommentItem[];
}>();

const { __ } = useTranslations();

const replyTo = ref<CommentItem | null>(null);
const editId = ref<number | null>(null);

const newComment = useForm({
    commentable_type: props.commentableType,
    commentable_id: props.commentableId,
    body: '',
    reply_to_id: null as number | null,
});

const editForm = useForm({
    body: '',
});

const roots = computed(() =>
    props.comments.filter((comment) => comment.reply_to_id === null),
);

const repliesFor = (id: number): CommentItem[] =>
    props.comments.filter((comment) => comment.reply_to_id === id);

const formatDate = (value: string | null): string => {
    if (!value) {
        return '';
    }

    return new Date(value).toLocaleString('ru-RU');
};

const startReply = (comment: CommentItem): void => {
    replyTo.value = comment;
    newComment.reply_to_id = comment.id;
};

const cancelReply = (): void => {
    replyTo.value = null;
    newComment.reply_to_id = null;
};

const submitComment = (): void => {
    newComment.post('/comments', {
        preserveScroll: true,
        onSuccess: () => {
            newComment.reset('body', 'reply_to_id');
            replyTo.value = null;
        },
    });
};

const startEdit = (comment: CommentItem): void => {
    editId.value = comment.id;
    editForm.body = comment.body;
    editForm.clearErrors();
};

const cancelEdit = (): void => {
    editId.value = null;
    editForm.reset();
};

const submitEdit = (comment: CommentItem): void => {
    editForm.put(`/comments/${comment.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editId.value = null;
            editForm.reset();
        },
    });
};

const removeComment = (comment: CommentItem): void => {
    if (!window.confirm(__('comments.delete_confirm'))) {
        return;
    }

    router.delete(`/comments/${comment.id}`, { preserveScroll: true });
};
</script>

<template>
    <div class="flex flex-col gap-3 text-[13px]">
        <h3 class="text-sm font-semibold">{{ __('comments.title') }}</h3>

        <p v-if="comments.length === 0" class="text-xs text-neutral-500">
            {{ __('comments.empty') }}
        </p>

        <div class="flex flex-col gap-3">
            <div v-for="comment in roots" :key="comment.id" class="flex flex-col gap-2">
                <div class="rounded border border-neutral-200 bg-white p-2.5">
                    <div class="mb-1 flex items-center justify-between gap-2 text-xs text-neutral-500">
                        <span class="font-medium text-neutral-800">{{ comment.user_name }}</span>
                        <span>
                            {{ formatDate(comment.created_at) }}
                            <span v-if="comment.is_edited"> · {{ __('comments.edited') }}</span>
                        </span>
                    </div>

                    <template v-if="editId === comment.id">
                        <Textarea
                            v-model="editForm.body"
                            :error="editForm.errors.body"
                            :rows="2"
                        />
                        <div class="mt-2 flex gap-2">
                            <Button size="sm" :disabled="editForm.processing" @click="submitEdit(comment)">
                                {{ __('comments.save') }}
                            </Button>
                            <Button size="sm" variant="secondary" @click="cancelEdit">
                                {{ __('comments.cancel') }}
                            </Button>
                        </div>
                    </template>
                    <template v-else>
                        <p class="whitespace-pre-line text-neutral-900">{{ comment.body }}</p>
                        <div class="mt-2 flex gap-3 text-xs">
                            <button type="button" class="text-blue-700 hover:underline" @click="startReply(comment)">
                                {{ __('comments.reply') }}
                            </button>
                            <button type="button" class="text-neutral-600 hover:underline" @click="startEdit(comment)">
                                {{ __('comments.edit') }}
                            </button>
                            <button type="button" class="text-red-600 hover:underline" @click="removeComment(comment)">
                                {{ __('comments.delete') }}
                            </button>
                        </div>
                    </template>
                </div>

                <div
                    v-for="reply in repliesFor(comment.id)"
                    :key="reply.id"
                    class="ml-6 rounded border border-neutral-200 bg-neutral-50 p-2.5"
                >
                    <div class="mb-1 flex items-center justify-between gap-2 text-xs text-neutral-500">
                        <span class="font-medium text-neutral-800">{{ reply.user_name }}</span>
                        <span>
                            {{ formatDate(reply.created_at) }}
                            <span v-if="reply.is_edited"> · {{ __('comments.edited') }}</span>
                        </span>
                    </div>

                    <template v-if="editId === reply.id">
                        <Textarea
                            v-model="editForm.body"
                            :error="editForm.errors.body"
                            :rows="2"
                        />
                        <div class="mt-2 flex gap-2">
                            <Button size="sm" :disabled="editForm.processing" @click="submitEdit(reply)">
                                {{ __('comments.save') }}
                            </Button>
                            <Button size="sm" variant="secondary" @click="cancelEdit">
                                {{ __('comments.cancel') }}
                            </Button>
                        </div>
                    </template>
                    <template v-else>
                        <p class="whitespace-pre-line text-neutral-900">{{ reply.body }}</p>
                        <div class="mt-2 flex gap-3 text-xs">
                            <button type="button" class="text-blue-700 hover:underline" @click="startReply(reply)">
                                {{ __('comments.reply') }}
                            </button>
                            <button type="button" class="text-neutral-600 hover:underline" @click="startEdit(reply)">
                                {{ __('comments.edit') }}
                            </button>
                            <button type="button" class="text-red-600 hover:underline" @click="removeComment(reply)">
                                {{ __('comments.delete') }}
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <form class="flex flex-col gap-2 rounded border border-neutral-200 bg-white p-2.5" @submit.prevent="submitComment">
            <p v-if="replyTo" class="text-xs text-neutral-500">
                {{ __('comments.reply_to', { name: replyTo.user_name }) }}
                <button type="button" class="ml-2 text-blue-700 hover:underline" @click="cancelReply">
                    {{ __('comments.cancel_reply') }}
                </button>
            </p>
            <Textarea
                v-model="newComment.body"
                :placeholder="__('comments.placeholder')"
                :error="newComment.errors.body"
                :rows="3"
            />
            <div class="flex justify-end">
                <Button type="submit" size="sm" :disabled="newComment.processing">
                    {{ __('comments.submit') }}
                </Button>
            </div>
        </form>
    </div>
</template>
