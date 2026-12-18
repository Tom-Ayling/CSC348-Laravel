<script setup lang="ts">
import RecipeForm from '@/components/RecipeForm.vue';
import { create, index } from '@/routes/recipes';
import type { TagOption, IngredientOption, UnitOption } from '@/types/recipes';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Recipes', href: index() },
            { title: 'New recipe', href: create() },
        ],
    },
});

defineProps<{
    tags: TagOption[];
    ingredientOptions: IngredientOption[];
    units: UnitOption[];
    prefillTitle: string;
}>();
</script>

<template>

    <Head title="New recipe" />
    <div class="flex flex-col gap-6 p-4">
        <h1 class="text-2xl font-semibold">New recipe</h1>
        <RecipeForm :tags="tags" :ingredient-options="ingredientOptions" :units="units" :prefill-title="prefillTitle" />
    </div>
</template>
