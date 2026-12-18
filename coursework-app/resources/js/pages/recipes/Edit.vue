<script setup lang="ts">
import RecipeForm from '@/components/RecipeForm.vue';
import { edit, index, show } from '@/routes/recipes';
import type { EditableRecipe, TagOption, IngredientOption, UnitOption } from '@/types/recipes';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: (props: { recipe: EditableRecipe }) => ({
        breadcrumbs: [
            { title: 'Recipes', href: index() },
            { title: props.recipe.title, href: show(props.recipe.url_slug) },
            { title: 'Edit', href: edit(props.recipe.url_slug) },
        ],
    }),
});

defineProps<{
    tags: TagOption[];
    ingredientOptions: IngredientOption[];
    units: UnitOption[];
    recipe: EditableRecipe;
}>();
</script>

<template>

    <Head title="Edit recipe" />
    <div class="flex flex-col gap-6 p-4">
        <h1 class="text-2xl font-semibold">Edit {{ recipe.title }}</h1>
        <RecipeForm :tags="tags" :ingredient-options="ingredientOptions" :units="units" :recipe="recipe" />
    </div>
</template>
