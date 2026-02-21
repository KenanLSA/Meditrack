<template>
    <nav class="w-full flex flex-col gap-4 *:rounded-md *:py-2 *:pl-4">
        <Link v-for="link in links" :key="link.url" :href="link.url"
            class="transition-all duration-300 flex items-center gap-2"
            :class="isCurrentUrl(link.url) ? active : inactive">
            <Icon :name="link.icon" />
            <span>{{ link.title }}</span>
        </Link>
    </nav>

</template>

<script setup lang="ts">
import Icon from '@/components/ui/Icon.vue';
import IconVue, { IconName } from '@/components/ui/Icon.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const active = ref<string>('bg-aliceblue text-black')
const inactive = ref<string>('text-white/40 hover:text-white hover:bg-aliceblue/20')

const { isCurrentUrl } = useCurrentUrl();

interface Link {
    title: string
    url: string
    icon: IconName
}

const links: Link[] = [
    { title: 'Patients', url: '/patients', icon: 'User' },
    { title: 'Appointments', url: '/appointments', icon: 'CalendarClock' },
    { title: 'Master Data', url: '/master_data', icon: 'Database' },
    { title: 'User Management', url: '/user_management', icon: 'UserCog' },
]

</script>