<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { show } from '@/routes/users';
import type { Author } from '@/types/recipes';

defineProps<{
    user: Author | null;
}>();
</script>


<template>
    <Link v-if="user" :href="show(user.username)"
        class="font-medium text-foreground underline-offset-4 hover:underline">
        {{ user.profile?.display_name ?? user.username }}
    </Link>
    <span v-else class="italic">[deleted user]</span>
</template>
