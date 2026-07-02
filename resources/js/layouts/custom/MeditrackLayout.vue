<template>
    <div class="w-full h-dvh grid grid-cols-1 grid-rows-[4rem_3rem_auto] *:w-full *:col-span-1 *:px-16">
        <header class="h-16 relative flex items-center justify-between border-b border-white/20 pr-4 ">
            <div class="flex h-full w-[18.1%] items-center bg-white px-4">
                <img src="@/assets/images/logo-2.png" class="h-full scale-120" />
            </div>

            <button type="button"
                class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/10 px-3 py-2 backdrop-blur-sm transition hover:bg-white/15"
                @click.stop.prevent="toggleDropdown" ref="buttonRef">
                <div class="hidden text-right sm:block">
                    <p class="text-xs text-gray-400">
                        {{ user.role || 'User' }}
                    </p>
                    <p class="text-sm font-medium text-deep-sea">
                        {{ user.name || 'MediTrack User' }}
                    </p>
                </div>

                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-deep-sea text-sm font-semibold">
                    {{ userInitials }}
                </div>
            </button>

            <!-- Dropdown -->
            <div v-if="visible" ref="userDropdownRef"
                class="absolute right-16 top-[calc(100%+12px)] z-50 w-80 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">
                        Signed in as
                    </p>
                    <p class="mt-1 text-base font-semibold text-slate-900">
                        {{ user?.name || 'MediTrack User' }}
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ user?.email || 'No email available' }}
                    </p>
                </div>

                <div class="flex items-start gap-4 px-5 py-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-700">
                        {{ userInitials }}
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-900">
                            {{ user?.name || 'MediTrack User' }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ user?.role || 'User' }}
                        </p>
                        <p class="mt-1 break-all text-xs text-slate-400">
                            {{ user?.email || '' }}
                        </p>
                    </div>
                </div>

                <div class="border-t border-slate-200 p-3">
                    <Link href="/logout" method="post" as="button" @click="handleLogout"
                        class="group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-red-600 transition hover:bg-red-50 hover:text-red-700">
                        <div class="rounded-lg bg-red-50 p-2 transition group-hover:bg-red-100">
                            <LogOutIcon class="h-4 w-4" />
                        </div>
                        <div class="flex flex-col">
                            <span>Log Out</span>
                            <span class="text-xs font-normal text-slate-500 group-hover:text-red-500">
                                End your current session
                            </span>
                        </div>
                    </Link>
                </div>
            </div>
        </header>

        <nav class="border-b border-gray-200 bg-deep-sea">
            <MeditrackNavList />
        </nav>

        <div class="h-full pt-12 overflow-y-scroll">
            <slot></slot>

            <footer class="h-12 flex items-center justify-end bg-white mt-4">
                <p class="text-xs text-gray-600">
                    ® 2026 Neurosoft Solutions Ltd - All Rights Reserved
                </p>
            </footer>
        </div>
    </div>
    <!-- <div class="grid size-full h-screen grid-cols-[18%_auto] grid-rows-[8%_auto_5%]">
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
    </div> -->
</template>

<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { onClickOutside } from '@vueuse/core';
import { LogOutIcon, CircleUserRound, MenuIcon } from 'lucide-vue-next';
import { useTemplateRef, ref, computed } from 'vue';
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

const userInitials = computed(() => {
    const name = user.name || '';
    if (!name.trim()) return 'MT';

    const parts = name.trim().split(' ');
    if (parts.length === 1) {
        return parts[0].slice(0, 2).toUpperCase();
    }

    return `${parts[0][0] || ''}${parts[1][0] || ''}`.toUpperCase();
});

const handleLogout = () => {
    router.flushAll();
};
</script>
