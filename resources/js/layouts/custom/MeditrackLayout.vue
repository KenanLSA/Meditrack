<template>
    <div class="grid size-full h-screen grid-cols-[18%_auto] grid-rows-[8%_auto_5%]">
        <header
            class="relative col-span-2 row-span-1 flex items-center justify-between border-b border-white/20 bg-deep-sea pr-4 text-white">
            <div class="flex h-full w-[18.1%] items-center bg-white px-4">
                <img src="@/assets/images/Purahoo_logo.png" class="h-4/5" />
            </div>

            <button type="button" class="relative cursor-pointer" @click.stop.prevent="toggleDropdown" ref="buttonRef">
                <CircleUserRound :stroke-width="1" :size="32" />
            </button>
            <div class="absolute right-4 -bottom-40 flex flex-col h-40 w-auto justify-between rounded-md bg-white py-3 shadow-md  px-2.5 mb-4 [&_p]:text-gray-500 "
                ref="userDropdownRef" v-if="visible">
                <div>
                    <p class="font-semibold py-2 pr-4">Welcome to MediTrack</p>
                    <p>{{ user.name }}</p>
                    <p class="opacity-50">{{ user.email }}</p>
                </div>

                <Link :href="logout()" @click="handleLogout"
                    class="group flex h-8 cursor-pointer items-center rounded-sm bg-white py-1.5 text-xs *:text-red-500 *:group-hover:text-red-800">
                    <LogOutIcon class="h-4" />
                    <span>Log Out</span>
                </Link>
            </div>
        </header>
        <aside
            class="col-span-1 flex flex-col bg-deep-sea px-4 pt-12 pb-8 text-sm text-white shadow-lg shadow-mirage/20">
            <div class="flex h-full flex-col justify-between gap-4">
                <MeditrackNavList />
            </div>
        </aside>
        <div class="col-span-1 overflow-auto border px-12 pt-12" id="layoutBody">
            <slot />
        </div>
        <footer class="col-span-2 row-span-1 flex items-center justify-center bg-deep-sea">
            <p class="text-xs text-white">
                ® 2026 Neurosoft Solutions Ltd - All Rights Reserved
            </p>
        </footer>
    </div>
</template>

<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { onClickOutside } from '@vueuse/core';
import { LogOutIcon, CircleUserRound } from 'lucide-vue-next';
import { useTemplateRef, ref } from 'vue';
import { logout } from '@/routes';

import MeditrackNavList from './MeditrackNavList.vue';

const userDropdownRef = useTemplateRef<HTMLDivElement>('userDropdownRef');
const buttonRef = useTemplateRef<HTMLDivElement>('buttonRef');
const visible = ref(false);

const page = usePage()
const user = page.props.auth.user;

const toggleDropdown = () => {
    visible.value = !visible.value;
};

onClickOutside(
    userDropdownRef,
    () => {
        visible.value = false;
    },
    { ignore: [buttonRef] },
);

const handleLogout = () => {
    router.flushAll();
};
</script>
