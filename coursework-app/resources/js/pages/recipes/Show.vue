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
