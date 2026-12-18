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

            <dl class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <div v-if="recipe.prep_minutes !== null">
                    <dt class="inline text-muted-foreground">Prep:</dt>
                    <dd class="ml-1 inline font-medium">{{ recipe.prep_minutes }} min</dd>
                </div>
                <div>
                    <dt class="inline text-muted-foreground">Cook:</dt>
                    <dd class="ml-1 inline font-medium">
                        {{ recipe.cook_minutes === null ? 'No cooking' : `${recipe.cook_minutes} min` }}
                    </dd>
                </div>
                <div>
                    <dt class="inline text-muted-foreground">Serves:</dt>
                    <dd class="ml-1 inline font-medium">{{ recipe.servings }}</dd>
                </div>
            </dl>
            <ul v-if="recipe.tags.length" class="mt-4 flex flex-wrap gap-2" aria-label="Tags">
                <li v-for="tag in recipe.tags" :key="tag.id"
                    class="rounded-full bg-secondary px-2.5 py-0.5 text-xs text-secondary-foreground">
                    {{ tag.name }}
                </li>
            </ul>
        </header>
        <img v-if="recipe.image_url" :src="recipe.image_url" :alt="recipe.title"
            class="mb-8 aspect-video w-full rounded-xl object-cover" />

    </article>
</template>
