<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChefHat, Clock, Heart, MessageSquare } from '@lucide/vue';
import { computed } from 'vue';
import AuthorLink from '@/components/AuthorLink.vue';
import { show } from '@/routes/recipes';
import type { RecipeSummary } from '@/types/recipes';

const props = defineProps<{
    recipe: RecipeSummary;
}>();

const totalMinutes = computed(
    () => (props.recipe.prep_minutes ?? 0) + (props.recipe.cook_minutes ?? 0),
);
</script>

<template>
    <article
        class="relative flex h-full flex-col overflow-hidden rounded-xl border bg-card shadow-sm transition-shadow hover:shadow-md">

        <img v-if="recipe.image_url" :src="recipe.image_url" :alt="`Image of ${recipe.title}`" loading="lazy"
            class="aspect-video w-full object-cover" />
        <div v-else class="flex aspect-video items-center justify-center bg-muted text-muted-foreground">
            <ChefHat class="size-10" aria-hidden="true"
                :alt="`Chefs hat icon as a placeholder image for ${recipe.title}`" />
        </div>

        <span v-if="recipe.featured_at"
            class="absolute top-5 left-5 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900">
            Featured
        </span>

        <div class="flex flex-1 flex-col gap-2 p-4">
            <h2 class="leading-snug font-semibold">
                <Link :href="show(recipe.url_slug)" class="underline-offset-4 hover:underline">
                    {{ recipe.title }}
                </Link>
            </h2>
            <p class="text-sm text-muted-foreground">
                by
                <AuthorLink :user="recipe.user" />
            </p>
            <ul v-if="recipe.tags.length" class="flex flex-wrap gap-1.5" aria-label="Tags">
                <!-- display the first 3 tags as full pills, if more than 3 display +X pill -->
                <li v-for="tag in recipe.tags.slice(0, 3)" :key="tag.id"
                    class="rounded-full bg-secondary px-2 py-0.5 text-xs text-secondary-foreground">
                    {{ tag.name }}
                </li>

                <li v-if="recipe.tags.length > 3"
                    class="rounded-full bg-secondary px-2 py-0.5 text-xs text-secondary-foreground">
                    +{{ recipe.tags.length - 3 }}
                </li>
            </ul>
            <div class="mt-auto flex flex-wrap gap-4 pt-2 text-sm text-muted-foreground">
                <span v-if="totalMinutes" class="flex items-center gap-1">
                    <Clock class="size-4" aria-hidden="true" />
                    {{ totalMinutes }} min
                </span>
                <span class="flex items-center gap-1">
                    <MessageSquare class="size-4" aria-hidden="true" />
                    {{ recipe.comments_count }}
                    <span class="sr-only">comments</span>
                </span>
                <span class="flex items-center gap-1">
                    <Heart class="size-4" aria-hidden="true" />
                    {{ recipe.favourited_by_count }}
                    <span class="sr-only">favourites</span>
                </span>
            </div>

        </div>
    </article>
</template>
