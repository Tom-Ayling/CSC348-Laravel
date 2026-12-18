<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { BookOpen, ChefHat, FolderGit2, LayoutGrid, LogIn, UserPlus, Lightbulb, CirclePlus, ShieldCheck } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { login, register, inspiration } from '@/routes';
import { log as moderationLog } from '@/routes/moderation';
import { index as recipesIndex, create as createRecipe } from '@/routes/recipes';
import type { NavItem } from '@/types';

const MODERATOR_LEVEL = 2000;
const page = usePage()



const mainNavItems: NavItem[] = [
    {
        title: 'New recipe',
        href: createRecipe(),
        icon: CirclePlus,
    },
    {
        title: 'Recipes',
        href: recipesIndex(),
        icon: ChefHat,
    },
    {
        title: 'Inspiration',
        href: inspiration(),
        icon: Lightbulb,
    },
    ...((page.props.auth.user?.role?.level ?? 0) >= MODERATOR_LEVEL
        ? [{ title: 'Moderation log', href: moderationLog(), icon: ShieldCheck }]
        : []),
];

const footerNavItems: NavItem[] = [
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="recipesIndex()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>



        <SidebarFooter>
            <NavFooter :items="footerNavItems" />

            <NavUser v-if="$page.props.auth.user" />
            <SidebarMenu v-else>
                <SidebarMenuItem>
                    <SidebarMenuButton as-child tooltip="Log in">
                        <Link :href="login()">
                            <LogIn />
                            <span>Log in</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
                <SidebarMenuItem>
                    <SidebarMenuButton as-child tooltip="Register">
                        <Link :href="register()">
                            <UserPlus />
                            <span>Register</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarFooter>




    </Sidebar>
    <slot />
</template>
