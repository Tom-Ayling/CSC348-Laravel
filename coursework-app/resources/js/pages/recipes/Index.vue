<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import RecipeCard from '@/components/RecipeCard.vue';
import { index } from '@/routes/recipes';
import Pagination from '@/components/Pagination.vue';
import type { Paginated, RecipeSummary } from '@/types/recipes';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Recipes', href: index() }] },
});

defineProps<{ recipes: Paginated<RecipeSummary> }>();
</script>

<template>

    <Head title="Recipes" />
    <div class="p-4 md:p-6">
        <h1 class="mb-6 text-2xl font-semibold tracking-tight">Recipes</h1>

        <ul role="list" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <li v-for="recipe in recipes.data" :key="recipe.id">
                <RecipeCard :recipe="recipe" />
            </li>
        </ul>
        <div class="mt-auto">
            <Pagination :links="recipes.links" />
        </div>
    </div>

</template>
