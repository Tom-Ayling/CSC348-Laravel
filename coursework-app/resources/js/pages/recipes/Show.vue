<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import AuthorLink from '@/components/AuthorLink.vue';
import { index, show } from '@/routes/recipes';
import type { Recipe, RecipeIngredient } from '@/types/recipes';

defineOptions({
    layout: (props: { recipe: Recipe }) => ({
        breadcrumbs: [
            { title: 'Recipes', href: index() },
            { title: props.recipe.title, href: show(props.recipe.url_slug) },
        ],
    }),
});

const props = defineProps<{
    recipe: Recipe;
}>();
</script>


<template>

    <Head :title="recipe.title" />

    <article class="mx-auto w-full max-w-5xl p-4 md:p-6">
        <header class="mb-6">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-semibold tracking-tight">{{ recipe.title }}</h1>
                <span v-if="recipe.featured_at"
                    class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900">
                    Featured
                </span>
            </div>
            <p class="mt-1 text-sm text-muted-foreground">
                by
                <AuthorLink :user="recipe.user" />
            </p>
            <p v-if="recipe.description" class="mt-4 max-w-prose">{{ recipe.description }}</p>

        </header>

    </article>
</template>
