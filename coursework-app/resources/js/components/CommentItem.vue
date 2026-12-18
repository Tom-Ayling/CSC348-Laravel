<script setup lang="ts">
import AuthorLink from '@/components/AuthorLink.vue';
import type { RecipeComment } from '@/types/recipes';

defineProps<{
    comment: RecipeComment;
}>();
</script>

<template>
    <article :id="`comment-${comment.id}`" class="scroll-mt-20">
        <p v-if="comment.deleted" class="text-sm text-muted-foreground italic">
            [comment deleted]
        </p>
        <template v-else>
            <p class="flex flex-wrap items-baseline gap-x-2 text-sm">
                <AuthorLink :user="comment.user" />
                <time :datetime="comment.created_at" class="text-muted-foreground">
                    {{ comment.created_at }}
                </time>
            </p>
            <p class="mt-1 whitespace-pre-line">{{ comment.comment_text }}</p>
        </template>
        <ul v-if="comment.replies.length" class="mt-3 space-y-4 border-l-2 pl-4">
            <li v-for="reply in comment.replies" :key="reply.id">
                <CommentItem :comment="reply" />
            </li>
        </ul>

    </article>
</template>
