<template>
    <div class="size-full h-screen grid grid-rows-[8%_auto_5%] grid-cols-[18%_auto]">
        <header
            class=" bg-deep-sea text-white border-b border-white/20 flex justify-between pr-4 items-center col-span-2 row-span-1">
            <div class="h-full w-[18.1%] bg-white flex items-center px-4">
                <img src="@/assets/images/Purahoo_logo.png" class="h-4/5" />
            </div>
            <Link :href="logout()" @click="handleLogout"
                class="flex items-center bg-white *:text-red-500 text-xs py-1.5 px-2.5 cursor-pointer rounded-sm group *:group-hover:text-red-800">
                <LogOutIcon class="h-4" />
                <span>Log Out</span>
            </Link>
        </header>
        <aside
            class="bg-deep-sea text-white shadow-lg shadow-mirage/20 px-4 pt-12 pb-8 text-sm flex flex-col col-span-1">
            <div class="h-full flex flex-col gap-4 justify-between">
                <MeditrackNavList />
            </div>

        </aside>
        <div class="border px-12 pt-12 overflow-auto col-span-1" id="layoutBody">
            <slot />

        </div>
        <footer class=" bg-deep-sea flex justify-center items-center col-span-2 row-span-1">
            <p class="text-white text-xs">® 2026 Neurosoft Solutions Ltd - All Rights Reserved</p>
        </footer>
    </div>
</template>

<script setup lang="ts">
import { logout } from '@/routes';
import { LogOutIcon } from 'lucide-vue-next';
import { usePage, Link, router } from '@inertiajs/vue3';

import MeditrackNavList from './MeditrackNavList.vue';

const page = usePage()

const handleLogout = () => {
    router.flushAll();
};
</script>
