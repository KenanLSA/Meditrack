<template>
    <nav class="w-full flex flex-col gap-4 *:rounded-md *:py-1 *:pl-4">
        <Link v-for="link in links" :key="link.url" :href="link.url" class="transition-all duration-300"
            :class="isCurrentUrl(link.url) ? active : inactive">
            {{ link.title }}
        </Link>
    </nav>

</template>

<script setup lang="ts">
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const active = ref<string>('bg-aliceblue text-black')
const inactive = ref<string>('text-white/40 hover:text-white hover:bg-aliceblue/20')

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