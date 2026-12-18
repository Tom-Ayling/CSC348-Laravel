<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Plus, Shuffle } from '@lucide/vue';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { inspiration } from '@/routes';
import { create as createRecipe } from '@/routes/recipes';
import type { InspirationMeal } from '@/types/recipes';

defineOptions({
    layout: () => ({
        breadcrumbs: [{ title: 'Inspiration', href: inspiration() }],
    }),
});

const props = defineProps<{
    meal: InspirationMeal | null;
}>();

// clean up "STEP 1" lines or "1." numbering
const steps = computed(() =>
    (props.meal?.instructions ?? '')
        .split(/\r?\n/)
        .map((line) => line.replace(/^\s*(step\s*\d+[.:)]?|\d+[.)])\s*/i, '').trim())
        .filter(Boolean),
);

const loading = ref(false);
const ideaStatus = ref('');
let statusTimer: ReturnType<typeof setTimeout> | undefined;

/** get another random meal */
function anotherIdea() {
    router.reload({
        only: ['meal'],
        onStart: () => (loading.value = true),
        onFinish: () => (loading.value = false),
        onSuccess: () => {
            ideaStatus.value = props.meal ? `Showing ${props.meal.name}` : "Couldn't load a new idea";
            clearTimeout(statusTimer);
            statusTimer = setTimeout(() => (ideaStatus.value = ''), 5000);
        },
    });
}
</script>
<template>

    <Head title="Inspiration" />

    <article class="mx-auto w-full max-w-5xl p-4 md:p-6">
        <header class="mb-6">
            <p class="text-sm text-muted-foreground">
                A random idea from
                <a href="https://www.themealdb.com" class="underline underline-offset-4">TheMealDB</a>
            </p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight">{{ meal?.name ?? 'Inspiration' }}</h1>

            <dl v-if="meal && (meal.category || meal.area)" class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <div v-if="meal.category">
                    <dt class="inline text-muted-foreground">Category:</dt>
                    <dd class="ml-1 inline font-medium">{{ meal.category }}</dd>
                </div>
                <div v-if="meal.area">
                    <dt class="inline text-muted-foreground">Cuisine:</dt>
                    <dd class="ml-1 inline font-medium">{{ meal.area }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-wrap gap-2">
                <Button variant="outline" :disabled="loading" @click="anotherIdea">
                    <Shuffle /> {{ loading ? 'Loading…' : 'Another idea' }}
                </Button>
                <Button v-if="meal" as-child>
                    <Link :href="createRecipe({ query: { title: meal.name } })">
                        <Plus /> Start a recipe from this
                    </Link>
                </Button>
            </div>

            <p role="status" aria-live="polite" class="sr-only">{{ ideaStatus }}</p>
        </header>
        <p v-if="!meal"
            class="rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-900 dark:bg-amber-950 dark:text-amber-100">
            TheMealDB is not responding, try again shortly.
        </p>

        <template v-else>
            <img v-if="meal.image_url" :src="meal.image_url" :alt="meal.name"
                class="mb-8 aspect-video w-full rounded-xl object-cover" />

            <div class="grid gap-8 md:grid-cols-[1fr_2fr]">
                <section aria-labelledby="ingredients-heading">
                    <h2 id="ingredients-heading" class="mb-3 text-xl font-semibold">
                        Ingredients
                    </h2>
                    <ul class="space-y-1.5">
                        <li v-for="(ingredient, i) in meal.ingredients" :key="i">
                            {{ ingredient.measure }} {{ ingredient.name }}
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
                    <p v-if="meal.source_url" class="mt-6 text-sm">
                        <a :href="meal.source_url" class="underline underline-offset-4">Original recipe</a>
                    </p>
                </section>
            </div>
        </template>
    </article>
</template>
