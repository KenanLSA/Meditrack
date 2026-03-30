<script setup lang="ts">
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import { Appointment } from '@/types/appointments';
import axios from 'axios';
import {
    CalendarDays,
    Users,
    FileText,
    ClipboardList,
    FlaskConical,
    MapPin,
    UserCog,
    ArrowRight,
    Activity,
    Receipt,
    Stethoscope,
} from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';

defineOptions({
    layout: MeditrackLayout,
});

const latest_stats = ref<{
    no_of_patients: number,
    no_of_invoices: number,
    no_of_appointments: number,
    no_of_medical_reports: number
}>({
    no_of_patients: 0,
    no_of_invoices: 0,
    no_of_appointments: 0,
    no_of_medical_reports: 0
})

const latest_appointments = ref<Appointment[]>([]);

const stats = computed(() => [
    {
        title: 'Appointments',
        value: latest_stats.value.no_of_appointments,
        subtitle: 'Scheduled this month',
        icon: CalendarDays,
    },
    {
        title: 'Patients',
        value: latest_stats.value.no_of_patients,
        subtitle: 'Registered patients',
        icon: Users,
    },
    {
        title: 'Invoices',
        value: latest_stats.value.no_of_invoices,
        subtitle: 'Issued recently',
        icon: FileText,
    },
    {
        title: 'Medical Reports',
        value: latest_stats.value.no_of_medical_reports,
        subtitle: 'Generated documents',
        icon: ClipboardList,
    },
]);

onMounted(async () => {
    latest_stats.value = (await axios.get('/api/v1/dashboard/stats')).data
    latest_appointments.value = (await axios.get('/api/v1/dashboard/latest_appointments')).data
    console.log(latest_appointments.value)
    latest_appointments.value.forEach(a => {
        console.log(a.id)
    })
})


const quickLinks = [
    {
        title: 'Appointments',
        description: 'Manage bookings and consultation schedules.',
        href: '/appointments',
        icon: CalendarDays,
    },
    {
        title: 'Patients',
        description: 'Browse and manage patient records.',
        href: '/patients',
        icon: Users,
    },
    {
        title: 'Prescriptions',
        description: 'Create and review patient prescriptions.',
        href: '/prescriptions',
        icon: Receipt,
    },
    {
        title: 'Medical Tests',
        description: 'Maintain test catalog and applicable categories.',
        href: '/master_data/medical_tests',
        icon: FlaskConical,
    },
    {
        title: 'Locations',
        description: 'Manage clinic and consultation locations.',
        href: '/master_data/locations',
        icon: MapPin,
    },
    {
        title: 'User Management',
        description: 'Administer users and system roles.',
        href: '/user-management',
        icon: UserCog,
    },
];

const recentItems = [
    {
        title: 'New appointment added',
        meta: 'Dr. Silva • 10:30 AM • Consultation',
    },
    {
        title: 'Prescription generated',
        meta: 'Patient record updated successfully',
    },
    {
        title: 'Medical certificate exported',
        meta: 'Document prepared for printing',
    },
    {
        title: 'New patient registered',
        meta: 'Profile added to the system',
    },
];
</script>

<template>
    <div class="space-y-6">
        <!-- Hero -->
        <section
            class="rounded-3xl border border-slate-200 bg-linear-to-r from-slate-900 via-slate-800 to-slate-700 p-8 text-white shadow-sm">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="mb-2 text-sm font-medium uppercase tracking-[0.2em] text-slate-300">
                        Meditrack
                    </p>
                    <h1 class="text-3xl font-bold tracking-tight">
                        Welcome to your dashboard
                    </h1>
                    <p class="mt-3 text-sm leading-7 text-slate-300">
                        Access appointments, patient records, documents, tests,
                        and administration tools from one central workspace.
                    </p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <a href="/appointments/planner"
                        class="inline-flex items-center justify-between rounded-2xl border border-white/10 bg-white/10 px-5 py-4 text-sm font-medium backdrop-blur transition hover:bg-white/15">
                        <div class="flex items-center gap-3">
                            <CalendarDays class="h-5 w-5" />
                            <span>View Appointments</span>
                        </div>
                        <ArrowRight class="h-4 w-4" />
                    </a>

                    <a href="/patients"
                        class="inline-flex items-center justify-between rounded-2xl border border-white/10 bg-white/10 px-5 py-4 text-sm font-medium backdrop-blur transition hover:bg-white/15">
                        <div class="flex items-center gap-3">
                            <Users class="h-5 w-5" />
                            <span>Open Patients</span>
                        </div>
                        <ArrowRight class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div v-for="stat in stats" :key="stat.title"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            {{ stat.title }}
                        </p>
                        <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
                            {{ stat.value }}
                        </h2>
                        <p class="mt-2 text-sm text-slate-500">
                            {{ stat.subtitle }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-100 p-3">
                        <component :is="stat.icon" class="h-5 w-5 text-slate-700" />
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-[1.6fr_1fr]">
            <!-- Modules -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        System Modules
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Navigate quickly to the main working areas of Meditrack.
                    </p>
                </div>

                <div class="grid gap-4 p-6 md:grid-cols-2">
                    <a v-for="item in quickLinks" :key="item.title" :href="item.href"
                        class="group rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:border-slate-300 hover:bg-white hover:shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div class="rounded-2xl bg-white p-3 shadow-sm">
                                <component :is="item.icon" class="h-5 w-5 text-slate-700" />
                            </div>

                            <ArrowRight
                                class="h-4 w-4 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-slate-700" />
                        </div>

                        <h3 class="mt-4 text-base font-semibold text-slate-900">
                            {{ item.title }}
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            {{ item.description }}
                        </p>
                    </a>
                </div>
            </section>

            <!-- Right column -->
            <div class="space-y-6">
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h2 class="text-lg font-semibold text-slate-900">
                            Quick Actions
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Common tasks for your daily workflow.
                        </p>
                    </div>

                    <div class="space-y-3 p-6">
                        <a href="/appointments/planner"
                            class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-white">
                            <span class="flex items-center gap-3">
                                <CalendarDays class="h-4 w-4" />
                                Create or manage appointments
                            </span>
                            <ArrowRight class="h-4 w-4 text-slate-400" />
                        </a>

                        <a href="/patients"
                            class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-white">
                            <span class="flex items-center gap-3">
                                <Users class="h-4 w-4" />
                                Open patient records
                            </span>
                            <ArrowRight class="h-4 w-4 text-slate-400" />
                        </a>

                        <a href="/master_data/medical_tests"
                            class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-white">
                            <span class="flex items-center gap-3">
                                <FlaskConical class="h-4 w-4" />
                                Update test master data
                            </span>
                            <ArrowRight class="h-4 w-4 text-slate-400" />
                        </a>

                        <a href="/user-management"
                            class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-white">
                            <span class="flex items-center gap-3">
                                <UserCog class="h-4 w-4" />
                                Manage users
                            </span>
                            <ArrowRight class="h-4 w-4 text-slate-400" />
                        </a>
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-5">
                        <h2 class="text-lg font-semibold text-slate-900">
                            Latest Appointments
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Most recent appointments booked.
                        </p>
                    </div>

                    <div class="space-y-4 p-6">
                        <div v-for="item in latest_appointments" :key="item.id" class="flex items-start gap-3">
                            <div class="mt-0.5 rounded-full bg-slate-100 p-2">
                                <Activity class="h-4 w-4 text-slate-600" />
                            </div>

                            <div>
                                <p class="text-sm font-medium text-slate-900">
                                    {{ item.date }} &bull; {{ item.patient_name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ item.doctor }} &bull; {{ item.time_slot }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-linear-to-br from-sky-50 to-white p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="rounded-2xl bg-white p-3 shadow-sm">
                            <Stethoscope class="h-5 w-5 text-slate-700" />
                        </div>

                        <div>
                            <h3 class="text-base font-semibold text-slate-900">
                                Clinical Workspace
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Keep the dashboard clean and fast. You can later
                                replace these placeholder figures with live API
                                counts for appointments, patients, reports, and
                                prescriptions.
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>