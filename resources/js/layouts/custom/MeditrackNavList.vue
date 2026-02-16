<template>
    <nav class="w-full flex flex-col gap-4 *:rounded-md *:py-1 *:pl-4">
        <Link v-for="link in links" :key="link.url" :href="link.url" class="transition-all duration-300"
            :class="isCurrentUrl(link.url) ? activeClass : 'text-gray-600/40 hover:text-gray-700 hover:bg-aliceblue/50'">
            {{ link.title }}
        </Link>
    </nav>

</template>

<script setup lang="ts">
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const activeClass = ref<string>('bg-aliceblue')
const { isCurrentUrl } = useCurrentUrl();

interface Link {
    title: string
    url: string
}

const links: Link[] = [
    { title: 'Patients', url: '/patients' },
    { title: 'Appointments', url: '/appointments' },
    { title: 'Master Data', url: '/master_data' },
    { title: 'User Management', url: '/user_management' },
]

</script>