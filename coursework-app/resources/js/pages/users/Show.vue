<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { CalendarDays, MapPin } from '@lucide/vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { getInitials } from '@/composables/useInitials';
import Pagination from '@/components/Pagination.vue';
import RecipeCard from '@/components/RecipeCard.vue';
import { show as showUser } from '@/routes/users';
import { show as showRecipe } from '@/routes/recipes';
import type { Paginated, PublicProfile, RecipeSummary, UserComment, } from '@/types/recipes';

type Props = {
    profile: PublicProfile;
    recipes: Paginated<RecipeSummary>;
    comments: Paginated<UserComment>;
};

defineProps<Props>();

defineOptions({
    layout: (props: Props) => ({
        breadcrumbs: [
            { title: props.profile.display_name, href: showUser(props.profile.username) },
        ],
    }),
});

function commentUrl(comment: UserComment): string {
    return `${showRecipe.url(comment.recipe.url_slug)}#comment-${comment.id}`;
}

</script>

<template>

    <Head :title="profile.display_name" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-10 p-4">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start">
            <Avatar class="size-20 shrink-0">
                <AvatarImage v-if="profile.avatar_url" :src="profile.avatar_url" alt="" />
                <AvatarFallback class="text-2xl">
                    {{ getInitials(profile.display_name) }}
                </AvatarFallback>
            </Avatar>

            <div class="flex flex-col gap-2">
                <div>
                    <h1 class="text-2xl font-semibold">{{ profile.display_name }}</h1>
                    <p class="text-muted-foreground">@{{ profile.username }}</p>
                </div>

                <ul class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted-foreground">
                    <li v-if="profile.location" class="flex items-center gap-1">
                        <MapPin class="size-4" aria-hidden="true" />
                        {{ profile.location }}
                    </li>
                    <li class="flex items-center gap-1">
                        <CalendarDays class="size-4" aria-hidden="true" />
                        Joined {{ profile.joined }}
                    </li>
                </ul>

                <p v-if="profile.bio" class="max-w-prose whitespace-pre-line">{{ profile.bio }}</p>
            </div>
        </header>
        <section aria-labelledby="recipes-heading" class="flex flex-col gap-4">
            <h2 id="recipes-heading" class="text-xl font-semibold">Recipes</h2>

            <template v-if="recipes.data.length">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <RecipeCard v-for="recipe in recipes.data" :key="recipe.id" :recipe="recipe" />
                </div>
                <Pagination :links="recipes.links" :only="['recipes']" />
            </template>
            <p v-else class="text-muted-foreground">No recipes yet.</p>
        </section>
        <section aria-labelledby="comments-heading" class="flex flex-col gap-4">
            <h2 id="comments-heading" class="text-xl font-semibold">Comments</h2>

            <template v-if="comments.data.length">
                <ul class="divide-y">
                    <li v-for="comment in comments.data" :key="comment.id" class="py-4">
                        <p class="text-sm text-muted-foreground">
                            {{ comment.is_reply ? 'Replied on' : 'Commented on' }}
                            <Link :href="commentUrl(comment)"
                                class="font-medium text-foreground underline-offset-4 hover:underline">
                                {{ comment.recipe.title }}
                            </Link>
                            <span aria-hidden="true"> · </span>
                            <time :datetime="comment.created_at">{{ comment.created_at }}</time>
                        </p>
                        <p class="mt-1 line-clamp-3 whitespace-pre-line">{{ comment.comment_text }}</p>
                    </li>
                </ul>
                <Pagination :links="comments.links" :only="['comments']" />
            </template>
            <p v-else class="text-muted-foreground">No comments yet.</p>
        </section>
    </div>
</template>
