<template>
    <div class="size-full h-screen flex flex-col">
        <header class="w-full h-[8%] bg-deep-sea text-white border-b border-white/20 fixed z-10 items-center">
            <span>
                <!-- Neurosoft Solutions -->
            </span>
        </header>
        <div class="h-[92%] mt-auto flex">
            <aside
                class="w-[20%] h-full bg-deep-sea text-white shadow-lg shadow-mirage/20 px-4 pt-24 pb-8 text-sm flex flex-col">
                <div class="h-full flex flex-col gap-4 justify-between">
                    <MeditrackNavList />
                    <Link :href="logout()" @click="handleLogout"
                        class="flex items-center *:text-red-500 cursor-pointer p-1 rounded-sm group *:group-hover:text-red-800">
                        <LogOutIcon class="h-4" />
                        <span>Log Out</span>

                    </Link>
                </div>

            </aside>
            <div class="w-full border px-12 pt-12 overflow-auto">
                <slot />

            </div>
        </div>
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