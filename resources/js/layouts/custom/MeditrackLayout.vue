<template>
    <div class="size-full h-screen flex flex-col">
        <header class="w-full h-[8%] bg-white text-white shadow-lg shadow-mirage/10 fixed z-10">
            Neurosoft Solutions
        </header>
        <div class="h-[92%] mt-auto flex">
            <aside class="w-[20%] h-full text-mirage shadow-lg shadow-mirage/20 px-4 pt-24">
                <div class="flex flex-col gap-4">
                    <Link href="/patients" class="bg-mirage/10 py-2 pl-2 rounded-md">Patients</Link>
                    <Link href="/appointments" class="py-2 pl-2">Appointments</Link>
                    <Link :href="logout()" @click="handleLogout">
                        Log Out
                    </Link>
                </div>

            </aside>
            <div class="w-full border px-12 pt-8 overflow-auto">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { logout } from '@/routes';
import { usePage, Link, router } from '@inertiajs/vue3';

const page = usePage()

const handleLogout = () => {
    router.flushAll();
};
</script>