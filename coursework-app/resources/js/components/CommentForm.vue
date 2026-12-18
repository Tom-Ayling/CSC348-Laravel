<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { update } from '@/routes/comments';
import { store } from '@/routes/recipes/comments';
import type { RecipeComment } from '@/types/recipes';
import axios from 'axios';
import { onMounted, reactive, useId, useTemplateRef } from 'vue';

const props = defineProps<{
    recipeSlug: string;
    parentId?: number; // set when replying
    comment?: RecipeComment; // set when editing
}>();

const emit = defineEmits<{
    saved: [comment: RecipeComment];
    cancel: [];
}>();

const form = reactive({
    comment_text: props.comment?.comment_text ?? '',
    errors: {} as { comment_text?: string },
    processing: false,
});

const textareaClass =
    'border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:border-destructive dark:bg-input/30 w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm';

const fieldId = `comment-${useId()}`;

function errorAttrs() {
    const hasError = Boolean(form.errors.comment_text);

    return {
        'aria-invalid': hasError || undefined,
        'aria-describedby': hasError ? `${fieldId}-error` : undefined,
    };
}

const label = props.comment ? 'Edit your comment' : props.parentId ? 'Your reply' : 'Add a comment';

const textarea = useTemplateRef<HTMLTextAreaElement>('textarea');

// Move focus into reply/edit box
onMounted(() => {
    if (props.comment || props.parentId) {
        textarea.value?.focus();
    }
});

async function submit() {
    form.processing = true;
    form.errors = {};

    try {
        const response = props.comment
            ? await axios.patch<{ data: RecipeComment }>(update.url(props.comment.id), {
                comment_text: form.comment_text,
            })
            : await axios.post<{ data: RecipeComment }>(store.url(props.recipeSlug), {
                comment_text: form.comment_text,
                parent_id: props.parentId ?? null,
            });

        form.comment_text = '';
        emit('saved', response.data.data);
    } catch (error) {
        if (
            axios.isAxiosError<{ message: string; errors?: Record<string, string[]> }>(error) &&
            error.response?.status === 422
        ) {
            form.errors.comment_text = error.response.data.errors?.comment_text?.[0] ?? error.response.data.message;
        } else {
            form.errors.comment_text = 'Something went wrong. Please try again.';
        }
    } finally {
        form.processing = false;
    }
}
</script>

<template>
    <form class="grid gap-2" novalidate @submit.prevent="submit">
        <Label :for="fieldId">{{ label }}</Label>
        <textarea :id="fieldId" ref="textarea" v-model="form.comment_text" rows="3" :class="textareaClass"
            v-bind="errorAttrs()" />
        <InputError :id="`${fieldId}-error`" :message="form.errors.comment_text" />

        <div class="flex items-center gap-4">
            <Button type="submit" size="sm" :disabled="form.processing">
                {{ comment ? 'Save changes' : parentId ? 'Post reply' : 'Post comment' }}
            </Button>
            <button v-if="comment || parentId" type="button" class="text-sm underline-offset-4 hover:underline"
                @click="emit('cancel')">
                Cancel
            </button>
        </div>
    </form>
</template>
