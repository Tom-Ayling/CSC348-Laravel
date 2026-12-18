<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const message = computed(() => page.props.flash.success);
</script>

<template>
    <div role="status" aria-live="polite">
        <p v-if="message" class="mx-4 mt-4 rounded-md border bg-muted px-3 py-2 text-sm">
            {{ message }}
        </p>
    </div>
</template>
