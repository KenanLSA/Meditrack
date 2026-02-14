<template>
    <nav class="w-full flex flex-col gap-2 *:rounded-md *:py-2 *:pl-2">
        <Link v-for="link in links" :key="link.url" :href="link.url" :class="isCurrentUrl(link.url) ? activeClass : ''">
            {{ link.title }}
        </Link>
    </nav>

</template>

<script setup lang="ts">
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const activeClass = ref<string>('bg-mirage/10 ')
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