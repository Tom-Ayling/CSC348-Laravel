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
</script>

<template>
    <article
        class="relative flex h-full flex-col overflow-hidden rounded-xl border bg-card shadow-sm transition-shadow hover:shadow-md">
        <div class="flex flex-1 flex-col gap-2 p-4">
        </div>
    </article>
</template>
