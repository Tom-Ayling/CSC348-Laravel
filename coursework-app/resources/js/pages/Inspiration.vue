<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Plus, Shuffle } from '@lucide/vue';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { inspiration } from '@/routes';
import { create as createRecipe } from '@/routes/recipes';
import type { BreadcrumbItem } from '@/types';
import type { InspirationMeal } from '@/types/recipes';

defineProps<{
    meal: InspirationMeal | null;
}>();

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Inspiration', href: inspiration() }];

const loading = ref(false);

/** get another meal */
function anotherIdea(): void {
    router.reload({
        only: ['meal'],
        onStart: () => {
            loading.value = true;
        },
        onFinish: () => {
            loading.value = false;
        },
    });
}
</script>
<template>

    <Head title="Inspiration" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 rounded-xl p-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold">Inspiration</h1>
                    <p class="text-muted-foreground">
                        A random meal from <a href="https://www.themealdb.com" class="underline">TheMealDB</a> for
                        inspiration.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Button variant="outline" :disabled="loading" @click="anotherIdea">
                        <Shuffle />
                        {{ loading ? 'Loading…' : 'Another idea' }}
                    </Button>
                    <Button v-if="meal" as-child>
                        <Link :href="createRecipe({ query: { title: meal.name } })">
                            <Plus />
                            Start a recipe from this
                        </Link>
                    </Button>
                </div>
            </div>

            <p class="sr-only" role="status">{{ meal ? `Showing ${meal.name}` : 'No idea available right now' }}</p>

            <p v-if="!meal" class="rounded-xl border p-4">
                TheMealDB is currently down, again shortly.
            </p>
            <article v-else class="grid gap-6 md:grid-cols-2">
                <img v-if="meal.image_url" :src="meal.image_url" :alt="meal.name"
                    class="aspect-square w-full rounded-xl object-cover" />

                <div class="flex flex-col gap-4">
                    <h2 class="text-xl font-semibold">{{ meal.name }}</h2>

                    <p v-if="meal.category || meal.area" class="flex flex-wrap gap-2 text-sm">
                        <span v-if="meal.category" class="rounded-full bg-muted px-3 py-1">
                            <span class="sr-only">Category: </span>{{ meal.category }}
                        </span>
                        <span v-if="meal.area" class="rounded-full bg-muted px-3 py-1">
                            <span class="sr-only">Cuisine: </span>{{ meal.area }}
                        </span>
                    </p>

                    <section>
                        <h3 class="mb-2 font-semibold">Ingredients</h3>
                        <ul class="list-disc space-y-1 pl-5">
                            <li v-for="(ingredient, index) in meal.ingredients" :key="index">
                                <span v-if="ingredient.measure" class="font-medium">{{ ingredient.measure }}</span>
                                {{ ingredient.name }}
                            </li>
                        </ul>
                    </section>
                </div>

                <section class="md:col-span-2">
                    <h3 class="mb-2 font-semibold">Instructions</h3>
                    <p class="whitespace-pre-line">{{ meal.instructions }}</p>
                    <p v-if="meal.source_url" class="mt-4 text-sm">
                        <a :href="meal.source_url" class="underline">Original recipe</a>
                    </p>
                </section>
            </article>
        </div>
    </AppLayout>
</template>
