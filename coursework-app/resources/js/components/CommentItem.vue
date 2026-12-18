<script setup lang="ts">
import AuthorLink from '@/components/AuthorLink.vue';
import type { RecipeComment } from '@/types/recipes';

defineProps<{
    comment: RecipeComment;
}>();
</script>
