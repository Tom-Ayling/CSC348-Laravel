<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AuthorLink from '@/components/AuthorLink.vue';
import { index } from '@/routes/recipes';
import type { Paginated, RecipeSummary } from '@/types/recipes';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Recipes', href: index() }] },
});

defineProps<{ recipes: Paginated<RecipeSummary> }>();
</script>

<template>

    <Head title="Recipes" />
    <ul class="space-y-1 p-6">
        <li v-for="recipe in recipes.data" :key="recipe.id">{{ recipe.title }} by
            <AuthorLink :user="recipe.user" />
        </li>
    </ul>
</template>
