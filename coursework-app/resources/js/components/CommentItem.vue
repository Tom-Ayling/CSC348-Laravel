<script setup lang="ts">
import AuthorLink from '@/components/AuthorLink.vue';
import CommentForm from '@/components/CommentForm.vue';
import { Button } from '@/components/ui/button';
import { destroy } from '@/routes/comments';
import type { RecipeComment } from '@/types/recipes';
import { Pencil, Reply, Trash } from '@lucide/vue';
import axios from 'axios';
import { computed, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        comment: RecipeComment;
        recipeSlug: string;
        canComment: boolean;
        depth?: number;
    }>(),
    { depth: 1 },
);

const emit = defineEmits<{
    removed: [id: number];
}>();

// max comment depth
const MAX_DEPTH = 3;

const current = ref({ ...props.comment });
const replies = ref([...props.comment.replies]);
const editing = ref(false);
const replying = ref(false);

const canReply = computed(() => props.canComment && !current.value.deleted && props.depth < MAX_DEPTH);

function onEdited(updated: RecipeComment) {
    current.value = updated;
    editing.value = false;
}

function onReplied(reply: RecipeComment) {
    replies.value.push(reply);
    replying.value = false;
}

function removeReply(id: number) {
    replies.value = replies.value.filter((reply) => reply.id !== id);
}

async function deleteComment() {
    if (confirm('Delete this comment?')) {
        try {
            const response = await axios.delete<{ data: RecipeComment }>(destroy.url(current.value.id));

            // Matches a reload: a deleted comment is only kept as a placeholder if it has replies
            if (replies.value.length) {
                current.value = response.data.data;
            } else {
                emit('removed', current.value.id);
            }
        } catch {
            alert('The comment could not be deleted. Please try again.');
        }
    }
}
</script>

<template>
    <article :id="`comment-${comment.id}`" class="scroll-mt-20">
        <p v-if="current.deleted" class="text-sm text-muted-foreground italic">
            [comment deleted]
        </p>
        <template v-else>
            <p class="flex flex-wrap items-baseline gap-x-2 text-sm">
                <AuthorLink :user="current.user" />
                <time :datetime="current.created_at" class="text-muted-foreground">
                    {{ current.created_at }}
                </time>
            </p>
            <CommentForm v-if="editing" class="mt-2" :recipe-slug="recipeSlug" :comment="current" @saved="onEdited"
                @cancel="editing = false" />
            <p v-else class="mt-1 whitespace-pre-line">{{ current.comment_text }}</p>
        </template>

        <!-- action buttons -->
        <div v-if="!editing && (canReply || current.can.update || current.can.delete)"
            class="mt-1 flex flex-wrap gap-1">
            <Button v-if="canReply" variant="ghost" size="sm" :aria-expanded="replying" @click="replying = !replying">
                <Reply /> Reply
            </Button>
            <Button v-if="current.can.update" variant="ghost" size="sm" @click="editing = true">
                <Pencil /> Edit
            </Button>
            <Button v-if="current.can.delete" variant="ghost" size="sm" class="text-destructive" @click="deleteComment">
                <Trash /> Delete
            </Button>
        </div>

        <CommentForm v-if="replying" class="mt-2" :recipe-slug="recipeSlug" :parent-id="current.id" @saved="onReplied"
            @cancel="replying = false" />

        <ul v-if="replies.length" class="mt-3 space-y-4 border-l-2 pl-4">
            <li v-for="reply in replies" :key="reply.id">
                <CommentItem :comment="reply" :recipe-slug="recipeSlug" :can-comment="canComment" :depth="depth + 1"
                    @removed="removeReply" />
            </li>
        </ul>
    </article>
</template>
