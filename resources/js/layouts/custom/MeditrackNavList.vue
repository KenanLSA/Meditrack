<template>
    <nav class="w-full flex flex-col gap-4 *:rounded-md *:py-2 *:pl-4">
        <template v-for="link in links">
            <Link v-if="link.url" :key="link.url" :href="link.url"
                class="transition-all duration-300 flex items-center gap-2"
                :class="isCurrentUrl(link.url) ? active : inactive">
                <Icon :name="link.icon" />
                <span>{{ link.title }}</span>
            </Link>

            <template v-else-if="link.sublinks">
                <p class="flex items-center gap-2 text-white/40">
                    <Icon :name="link.icon" />
                    {{ link.title }}
                </p>
                <Link v-for="sublink in link.sublinks" :key="sublink.url" :href="sublink.url"
                    class="transition-all duration-300 flex items-center gap-2 ml-8"
                    :class="isCurrentUrl(sublink.url) ? active : inactive">
                    <Icon :name="sublink.icon" />
                    <span>{{ sublink.title }}</span>
                </Link>
            </template>
        </template>
    </nav>

</template>

<script setup lang="ts">
import Icon from '@/components/ui/Icon.vue';
import { IconName } from '@/components/ui/Icon.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const active = ref<string>('bg-aliceblue text-black')
const inactive = ref<string>('text-white/40 hover:text-white hover:bg-aliceblue/20')

const { isCurrentUrl } = useCurrentUrl();

interface Link {
    title: string
    url?: string
    icon: IconName
    sublinks?: {
        title: string,
        url: string,
        icon: IconName
    }[]
}

const links: Link[] = [
    { title: 'Dashboard', url: '/', icon: 'LayoutDashboard' },
    { title: 'Patients', url: '/patients', icon: 'User' },
    { title: 'Appointments', url: '/appointments', icon: 'CalendarClock' },
    { title: 'Appointment Planner', url: '/appointments/planner', icon: 'Calendar' },
    {
        title: 'Master Data', icon: 'Database', sublinks: [
            { title: 'Locations', url: '/master_data/locations', icon: 'MapPin' },
            { title: 'Medical Tests', url: '/master_data/medical_tests', icon: 'TestTubeDiagonal' }
        ]
    },
    { title: 'User Management', url: '/user_management', icon: 'UserCog' },
]

</script>