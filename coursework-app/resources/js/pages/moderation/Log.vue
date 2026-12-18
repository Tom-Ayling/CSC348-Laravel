<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Pagination from '@/components/Pagination.vue';
import { log as moderationLog } from '@/routes/moderation';
import type { PaginationLink } from '@/types/recipes';

type ModerationLogEntry = {
    id: number;
    type: 'recipe' | 'comment';
    action: string;
    moderator: string | null;
    created_at: string;
    created_at_human: string;
    subject: { title: string; url: string } | null;
};

defineProps<{
    actions: { data: ModerationLogEntry[]; links: PaginationLink[] };
}>();

defineOptions({
    layout: () => ({
        breadcrumbs: [{ title: 'Moderation Log', href: moderationLog() }],
    }),
});

</script>

<template>

    <Head title="Moderation log" />

    <div class="mx-auto w-full max-w-5xl p-4">
        <h1 class="text-2xl font-semibold">Moderation log</h1>
        <p class="mt-1 text-sm text-muted-foreground">Actions moderators have taken on recipes and comments, newest
            first.</p>

        <p v-if="actions.data.length === 0" class="mt-6 text-muted-foreground">No moderation actions yet.</p>

        <div v-else class="mt-6 overflow-x-auto rounded-lg border">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Moderation actions</caption>
                <thead class="bg-muted/50">
                    <tr>
                        <th scope="col" class="px-4 py-2 font-medium">Type</th>
                        <th scope="col" class="px-4 py-2 font-medium">Item</th>
                        <th scope="col" class="px-4 py-2 font-medium">Action</th>
                        <th scope="col" class="px-4 py-2 font-medium">Moderator</th>
                        <th scope="col" class="px-4 py-2 font-medium">When</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="entry in actions.data" :key="entry.id" class="border-t">
                        <td class="px-4 py-2">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium" :class="entry.type === 'recipe'
                                ? 'bg-amber-100 text-amber-900 dark:bg-amber-900/40 dark:text-amber-100'
                                : 'bg-sky-100 text-sky-900 dark:bg-sky-900/40 dark:text-sky-100'">
                                {{ entry.type === 'recipe' ? 'Recipe' : 'Comment' }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <Link v-if="entry.subject" :href="entry.subject.url"
                                class="underline-offset-4 hover:underline focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none">
                                {{ entry.subject.title }}
                            </Link>
                            <span v-else class="text-muted-foreground">[removed]</span>
                        </td>
                        <td class="px-4 py-2">{{ entry.action }}</td>
                        <td class="px-4 py-2">{{ entry.moderator ?? '[deleted user]' }}</td>
                        <td class="px-4 py-2">
                            <time :datetime="entry.created_at">{{ entry.created_at_human }}</time>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="actions.links" />
    </div>
</template>
