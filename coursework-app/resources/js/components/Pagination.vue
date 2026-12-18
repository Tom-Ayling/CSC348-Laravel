<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { PaginationLink } from '@/types/recipes';

const props = defineProps<{
    links: PaginationLink[];
    only?: string[];
}>();

function label(link: PaginationLink, index: number): string {
    if (index === 0) {
        return 'Previous';
    }

    if (index === props.links.length - 1) {
        return 'Next';
    }

    return link.label;
}
</script>

<template>
    <nav v-if="links.length > 3" aria-label="Pagination" class="mt-8 flex flex-wrap items-center justify-center gap-1">
        <template v-for="(link, index) in links" :key="index">
            <span v-if="link.url === null" class="px-3 py-2 text-sm text-muted-foreground" aria-disabled="true">
                {{ label(link, index) }}
            </span>
            <Link v-else :href="link.url" :only="only" preserve-scroll :aria-current="link.active ? 'page' : undefined"
                class="rounded-md border px-3 py-2 text-sm transition-colors focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                :class="link.active ? 'border-primary bg-primary text-primary-foreground' : 'hover:bg-accent'">
                {{ label(link, index) }}
            </Link>
        </template>
    </nav>
</template>
