<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { BookOpen, ChefHat, FolderGit2, LayoutGrid, LogIn, UserPlus, Lightbulb } from '@lucide/vue';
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
import { dashboard, login, register, inspiration } from '@/routes';
import { index as recipesIndex } from '@/routes/recipes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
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
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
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
