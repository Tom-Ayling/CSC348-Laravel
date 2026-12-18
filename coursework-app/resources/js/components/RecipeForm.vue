<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, show, store, update } from '@/routes/recipes';
import type { EditableIngredient, EditableRecipe, IngredientOption, TagOption, UnitOption } from '@/types/recipes';
import { Link, useForm } from '@inertiajs/vue3';
import { Plus, Trash } from '@lucide/vue';
import { nextTick, onBeforeUnmount, ref } from 'vue';

const props = defineProps<{
    tags: TagOption[];
    ingredientOptions: IngredientOption[];
    units: UnitOption[];
    recipe?: EditableRecipe;
    prefillTitle?: string;
}>();

/** ingredient row in the form */
type IngredientFormRow = {
    key: number;
    name: string;
    quantity: number | string;
    unit_id: number | null;
    preparation: string;
};

let nextRowKey = 0;



function newRow(values?: EditableIngredient): IngredientFormRow {
    return {
        key: nextRowKey++,
        name: values?.name ?? '',
        quantity: values?.quantity ?? '',
        unit_id: values?.unit_id ?? null,
        preparation: values?.preparation ?? '',
    };
}



const form = useForm({
    title: props.recipe?.title ?? props.prefillTitle ?? '',
    description: props.recipe?.description ?? '',
    method: props.recipe?.method ?? '',
    prep_minutes: props.recipe?.prep_minutes ?? '',
    cook_minutes: props.recipe?.cook_minutes ?? '',
    servings: props.recipe?.servings ?? 4,
    tags: props.recipe?.tag_ids ?? [],
    ingredients: props.recipe?.ingredients.map((row) => newRow(row)) ?? [newRow()],
    image: null as File | null,
});

const textareaClass =
    'border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:border-destructive dark:bg-input/30 w-full rounded-md border bg-transparent px-3 py-2 text-base shadow-xs outline-none focus-visible:ring-[3px] md:text-sm';

const selectClass = textareaClass;

function errorAttrs(field: string) {
    const hasError = Boolean((form.errors as Record<string, string | undefined>)[field]);

    return {
        'aria-invalid': hasError || undefined,
        'aria-describedby': hasError ? `${field}-error` : undefined,
    };
}

function fieldError(field: string) {
    return (form.errors as Record<string, string | undefined>)[field];
}

async function addIngredient() {
    form.ingredients.push(newRow());
    await nextTick();
    document.getElementById(`ingredient-${form.ingredients.length - 1}`)?.focus();
}

function removeIngredient(i: number) {
    form.ingredients.splice(i, 1);
    document.getElementById('add-ingredient')?.focus();
}



const preview = ref(props.recipe?.image_url ?? null);

function chooseImage(event: Event) {
    const file = (event.target as HTMLInputElement).files?.[0] ?? null;
    form.image = file;
    revokePreview();
    preview.value = file ? URL.createObjectURL(file) : (props.recipe?.image_url ?? null);
}

function revokePreview() {
    if (preview.value?.startsWith('blob:')) {
        URL.revokeObjectURL(preview.value);
    }
}

onBeforeUnmount(revokePreview);

function submit() {
    if (props.recipe) {
        form.transform((data) => ({ ...data, _method: 'put' })).post(update.url(props.recipe.url_slug), {
            forceFormData: true,
        });
    } else {
        form.post(store.url());
    }
}
</script>


<template>
    <form class="grid max-w-2xl gap-6" novalidate @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="title">Title</Label>
            <Input id="title" v-model="form.title" v-bind="errorAttrs('title')" />
            <InputError id="title-error" :message="form.errors.title" />
        </div>

        <div class="grid gap-2">
            <Label for="description">Description</Label>
            <textarea id="description" v-model="form.description" rows="3" :class="textareaClass"
                v-bind="errorAttrs('description')" />
            <InputError id="description-error" :message="form.errors.description" />
        </div>



        <fieldset class="grid gap-3">
            <legend class="mb-1 text-sm font-medium">Ingredients</legend>
            <p class="text-sm text-muted-foreground">
                Pick a suggestion or type a new ingredient. Leave the quantity and unit empty for "to taste".
            </p>

            <!-- one shared list of suggestions for every ingredient field -->
            <datalist id="ingredient-names">
                <option v-for="option in ingredientOptions" :key="option.id" :value="option.name" />
            </datalist>

            <fieldset v-for="(row, i) in form.ingredients" :key="row.key"
                class="grid items-start gap-3 rounded-md border p-3 sm:grid-cols-[2fr_1fr_1.5fr_2fr_auto]">
                <legend class="sr-only">Ingredient {{ i + 1 }}</legend>

                <div class="grid gap-1.5">
                    <Label :for="`ingredient-${i}`">Ingredient</Label>
                    <Input :id="`ingredient-${i}`" v-model="row.name" list="ingredient-names" autocomplete="off"
                        v-bind="errorAttrs(`ingredients.${i}.name`)" />
                    <InputError :id="`ingredients.${i}.name-error`" :message="fieldError(`ingredients.${i}.name`)" />
                </div>

                <div class="grid gap-1.5">
                    <Label :for="`quantity-${i}`">Quantity</Label>
                    <Input :id="`quantity-${i}`" v-model="row.quantity" type="number" min="0" step="any"
                        v-bind="errorAttrs(`ingredients.${i}.quantity`)" />
                    <InputError :id="`ingredients.${i}.quantity-error`"
                        :message="fieldError(`ingredients.${i}.quantity`)" />
                </div>

                <div class="grid gap-1.5">
                    <Label :for="`unit-${i}`">Unit</Label>
                    <select :id="`unit-${i}`" v-model="row.unit_id" :class="selectClass"
                        v-bind="errorAttrs(`ingredients.${i}.unit_id`)">
                        <option :value="null">No unit</option>
                        <option v-for="unit in units" :key="unit.id" :value="unit.id">
                            {{ unit.name }} ({{ unit.abbreviation }})
                        </option>
                    </select>
                    <InputError :id="`ingredients.${i}.unit_id-error`"
                        :message="fieldError(`ingredients.${i}.unit_id`)" />
                </div>

                <div class="grid gap-1.5">
                    <Label :for="`preparation-${i}`">Preparation</Label>
                    <Input :id="`preparation-${i}`" v-model="row.preparation" placeholder="e.g. finely chopped"
                        v-bind="errorAttrs(`ingredients.${i}.preparation`)" />
                    <InputError :id="`ingredients.${i}.preparation-error`"
                        :message="fieldError(`ingredients.${i}.preparation`)" />
                </div>

                <Button type="button" variant="ghost" class="sm:mt-6" @click="removeIngredient(i)">
                    <Trash /> Remove<span class="sr-only"> ingredient {{ i + 1 }}</span>
                </Button>
            </fieldset>

            <InputError id="ingredients-error" :message="form.errors.ingredients" />

            <div>
                <Button id="add-ingredient" type="button" variant="outline" @click="addIngredient">
                    <Plus /> Add ingredient
                </Button>
            </div>
        </fieldset>





        <div class="grid gap-2">
            <Label for="method">Method (one step per line)</Label>
            <textarea id="method" v-model="form.method" rows="8" :class="textareaClass" v-bind="errorAttrs('method')" />
            <InputError id="method-error" :message="form.errors.method" />
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="grid gap-2">
                <Label for="prep_minutes">Prep time (minutes)</Label>
                <Input id="prep_minutes" v-model="form.prep_minutes" type="number" min="0"
                    v-bind="errorAttrs('prep_minutes')" />
                <InputError id="prep_minutes-error" :message="form.errors.prep_minutes" />
            </div>
            <div class="grid gap-2">
                <Label for="cook_minutes">Cook time (minutes)</Label>
                <Input id="cook_minutes" v-model="form.cook_minutes" type="number" min="0"
                    v-bind="errorAttrs('cook_minutes')" />
                <InputError id="cook_minutes-error" :message="form.errors.cook_minutes" />
            </div>
            <div class="grid gap-2">
                <Label for="servings">Servings</Label>
                <Input id="servings" v-model="form.servings" type="number" min="1" v-bind="errorAttrs('servings')" />
                <InputError id="servings-error" :message="form.errors.servings" />
            </div>
        </div>

        <fieldset class="grid gap-2">
            <legend class="mb-2 text-sm font-medium">Tags (up to 5)</legend>
            <div class="flex flex-wrap gap-x-4 gap-y-2">
                <label v-for="tag in tags" :key="tag.id" class="flex items-center gap-2 text-sm">
                    <input v-model="form.tags" type="checkbox" :value="tag.id" class="size-4 accent-primary" />
                    {{ tag.name }}
                </label>
            </div>
            <InputError id="tags-error" :message="form.errors.tags" />
        </fieldset>

        <div class="grid gap-2">
            <Label for="image">Photo</Label>
            <img v-if="preview" :src="preview" alt="Preview of the recipe photo"
                class="aspect-video w-full max-w-sm rounded-md object-cover" />
            <input id="image" type="file" accept="image/jpeg,image/png,image/webp"
                class="text-sm file:mr-3 file:rounded-md file:border file:border-input file:bg-transparent file:px-3 file:py-1.5 file:text-sm file:font-medium"
                v-bind="errorAttrs('image')" @change="chooseImage" />
            <p class="text-sm text-muted-foreground">JPG, PNG or WebP, up to 4 MB.</p>
            <progress v-if="form.progress" :value="form.progress.percentage" max="100" class="w-full max-w-sm">
                {{ form.progress.percentage }}%
            </progress>
            <InputError id="image-error" :message="form.errors.image" />
        </div>

        <div class="flex items-center gap-4">
            <Button type="submit" :disabled="form.processing">{{ recipe ? 'Save changes' : 'Create recipe' }}</Button>
            <Link :href="recipe ? show(recipe.url_slug) : index()" class="text-sm underline-offset-4 hover:underline">
                Cancel</Link>
        </div>
    </form>
</template>
