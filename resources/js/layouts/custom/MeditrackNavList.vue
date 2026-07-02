<template>
    <nav class="w-full h-full flex justify-center items-center gap-16 text-sm">
        <template v-for="link in links">
            <Link v-if="link.url" :key="link.url" :href="link.url"
                class="transition-all duration-300 flex items-center gap-2">
                <!-- <Icon :name="link.icon" /> -->
                <span :class="isCurrentUrl(link.url) ? active : inactive">{{ link.title }}</span>
            </Link>

            <!-- <template v-else-if="link.sublinks">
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
            </template> -->
        </template>
    </nav>

</template>

<script setup lang="ts">
import { IconName } from '@/components/ui/Icon.vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

// const active = ref<string>('bg-aliceblue text-black')
const active = ref<string>('underline underline-white text-white')
const inactive = ref<string>('text-white/40 hover:text-white/80')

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
    { title: 'Schedule', url: '/appointments/planner', icon: 'Calendar' },
    { title: 'Locations', url: '/master_data/locations', icon: 'MapPin' },
    { title: 'Medical Tests', url: '/master_data/medical_tests', icon: 'TestTubeDiagonal' },
    {
        title: 'Master Data', icon: 'Database', sublinks: [
            { title: 'Locations', url: '/master_data/locations', icon: 'MapPin' },
            { title: 'Medical Tests', url: '/master_data/medical_tests', icon: 'TestTubeDiagonal' }
        ]
    },
    { title: 'Users', url: '/user_management', icon: 'UserCog' },
]

</script>