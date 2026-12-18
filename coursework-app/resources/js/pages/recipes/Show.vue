<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import AuthorLink from '@/components/AuthorLink.vue';
import CommentItem from '@/components/CommentItem.vue';
import CommentForm from '@/components/CommentForm.vue';
import { index, show, destroy, edit, favourite, hide, feature } from '@/routes/recipes';
import type { Recipe, RecipeComment, RecipePermissions } from '@/types/recipes';
import { Eye, EyeOff, Heart, Pencil, Star, Trash } from '@lucide/vue';
import { computed, ref } from 'vue';
import { login } from '@/routes';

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
    comments: RecipeComment[];
    can: RecipePermissions;
    canComment: boolean;
    favourited: boolean;
}>();

const steps = computed(() =>
    props.recipe.method
        .split(/\r?\n/)
        .map((line) => line.replace(/^\s*\d+[.)]\s*/, '').trim())
        .filter(Boolean),
);
function deleteRecipe() {
    if (confirm('Delete this recipe? This cannot be undone.')) {
        router.delete(destroy.url(props.recipe.url_slug));
    }
}

function toggleFeatured() {
    router.patch(feature.url(props.recipe.url_slug), {}, { preserveScroll: true });
}

function toggleHidden() {
    router.patch(hide.url(props.recipe.url_slug), {}, { preserveScroll: true });
}

function toggleFavourite() {
    router.post(favourite.url(props.recipe.url_slug), {}, { preserveScroll: true });
}

const thread = ref([...props.comments]);

const commentStatus = ref('');
let statusTimer: ReturnType<typeof setTimeout> | undefined;

function addComment(comment: RecipeComment) {
    thread.value.push(comment);
    commentStatus.value = 'Comment posted';
    // clearing it lets the same message be announced again next time
    clearTimeout(statusTimer);
    statusTimer = setTimeout(() => (commentStatus.value = ''), 5000);
}

function removeComment(id: number) {
    thread.value = thread.value.filter((comment) => comment.id !== id);
}

</script>


<template>

    <Head :title="recipe.title" />

    <article class="mx-auto w-full max-w-5xl p-4 md:p-6">
        <header class="mb-6">
            <p v-if="recipe.hidden_at"
                class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-900 dark:bg-amber-950 dark:text-amber-100">
                Hidden: only moderators and admins can see this recipe.
            </p>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-semibold tracking-tight">{{ recipe.title }}</h1>
                <span v-if="recipe.featured_at"
                    class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900">
                    Featured
                </span>
            </div>
            <p class="mt-1 text-sm text-muted-foreground">
                by
                <AuthorLink :user="recipe.user" />
            </p>
            <p v-if="recipe.description" class="mt-4 max-w-prose">{{ recipe.description }}</p>

            <dl class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <div v-if="recipe.prep_minutes !== null">
                    <dt class="inline text-muted-foreground">Prep:</dt>
                    <dd class="ml-1 inline font-medium">{{ recipe.prep_minutes }} min</dd>
                </div>
                <div>
                    <dt class="inline text-muted-foreground">Cook:</dt>
                    <dd class="ml-1 inline font-medium">
                        {{ recipe.cook_minutes === null ? 'No cooking' : `${recipe.cook_minutes} min` }}
                    </dd>
                </div>
                <div>
                    <dt class="inline text-muted-foreground">Serves:</dt>
                    <dd class="ml-1 inline font-medium">{{ recipe.servings }}</dd>
                </div>
            </dl>
            <ul v-if="recipe.tags.length" class="mt-4 flex flex-wrap gap-2" aria-label="Tags">
                <li v-for="tag in recipe.tags" :key="tag.id"
                    class="rounded-full bg-secondary px-2.5 py-0.5 text-xs text-secondary-foreground">
                    {{ tag.name }}
                </li>
            </ul>

            <!-- toggle action buttons  -->
            <div class="mt-6 flex flex-wrap gap-2">
                <Button v-if="$page.props.auth.user" variant="outline" :aria-pressed="favourited"
                    @click="toggleFavourite">
                    <Heart :class="{ 'fill-red-500 text-red-500': favourited }" /> Favourite
                </Button>
                <Button v-if="can.update" variant="outline" as-child>
                    <Link :href="edit(recipe.url_slug)">
                        <Pencil /> Edit
                    </Link>
                </Button>
                <Button v-if="can.delete" variant="destructive" @click="deleteRecipe">
                    <Trash /> Delete
                </Button>
                <Button v-if="can.feature" variant="outline" @click="toggleFeatured">
                    <Star /> {{ recipe.featured_at ? 'Unfeature' : 'Feature' }}
                </Button>
                <Button v-if="can.hide" variant="outline" @click="toggleHidden">
                    <EyeOff v-if="!recipe.hidden_at" />
                    <Eye v-else />
                    {{ recipe.hidden_at ? 'Unhide' : 'Hide' }}
                </Button>
            </div>



        </header>
        <img v-if="recipe.image_url" :src="recipe.image_url" :alt="recipe.title"
            class="mb-8 aspect-video w-full rounded-xl object-cover" />
        <div class="grid gap-8 md:grid-cols-[1fr_2fr]">

            <section aria-labelledby="ingredients-heading">
                <h2 id="ingredients-heading" class="mb-3 text-xl font-semibold">
                    Ingredients
                </h2>
                <ul class="space-y-1.5">
                    <li v-for="ingredient in recipe.ingredients" :key="ingredient.pivot.id">
                        <template v-if="ingredient.pivot.quantity === null">
                            {{
                                ingredient.name.charAt(0).toUpperCase() + ingredient.name.slice(1)
                            }}, to taste</template>
                        <template v-else>
                            {{ parseFloat(ingredient.pivot.quantity) }} {{ ingredient.pivot.unit?.abbreviation }}
                            {{ ingredient.name }}
                        </template>{{ ingredient.pivot.preparation && `, ${ingredient.pivot.preparation}` }}
                    </li>
                </ul>
            </section>

            <section aria-labelledby="method-heading">
                <h2 id="method-heading" class="mb-3 text-xl font-semibold">
                    Method
                </h2>
                <ol class="list-decimal space-y-2 pl-6">
                    <li v-for="(step, i) in steps" :key="i">{{ step }}</li>
                </ol>
            </section>
        </div>

        <section aria-labelledby="comments-heading" class="mt-12 border-t pt-8">
            <h2 id="comments-heading" class="mb-4 text-xl font-semibold">Comments</h2>

            <div class="mb-8 max-w-2xl">
                <CommentForm v-if="canComment" :recipe-slug="recipe.url_slug" @saved="addComment" />
                <p v-else-if="$page.props.auth.user" class="text-sm text-muted-foreground">
                    Only verified users can comment
                </p>
                <p v-else class="text-sm text-muted-foreground">
                    <Link :href="login()" class="underline underline-offset-4">Log in</Link> to comment.
                </p>
                <!-- always in the DOM, so screen readers announce changes to it -->
                <p role="status" aria-live="polite" class="mt-2 min-h-5 text-sm text-green-700 dark:text-green-400">
                    {{ commentStatus }}
                </p>
            </div>

            <p v-if="thread.length === 0" class="text-muted-foreground">
                No comments yet.
            </p>
            <ul v-else class="space-y-6">
                <li v-for="comment in thread" :key="comment.id">
                    <CommentItem :comment="comment" :recipe-slug="recipe.url_slug" :can-comment="canComment"
                        @removed="removeComment" />
                </li>
            </ul>
        </section>


    </article>
</template>
