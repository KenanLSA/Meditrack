<template>
    <div class="space-y-6">
        <!-- Header -->
        <section
            class="rounded-3xl border border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 p-8 text-white shadow-sm"
        >
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="mb-2 text-sm font-medium uppercase tracking-[0.2em] text-slate-300">
                        Scheduling
                    </p>
                    <h1 class="text-3xl font-bold tracking-tight">
                        Appointments Planner
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-300">
                        View and manage appointment schedules by date in a clean,
                        focused planner workspace.
                    </p>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/10 px-5 py-4 backdrop-blur">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-300">
                        Selected Date
                    </p>
                    <p class="mt-2 text-lg font-semibold text-white">
                        {{ currentDate || '-' }}
                    </p>
                </div>
            </div>
        </section>

        <!-- Controls -->
        <section
            class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-end md:justify-between"
        >
            <div>
                <h2 class="text-lg font-semibold text-slate-900">
                    Planner Controls
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Choose a date to view the appointment schedule.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="flex flex-col gap-2">
                    <label
                        for="planner-date"
                        class="text-sm font-medium text-slate-600"
                    >
                        Appointment Date
                    </label>
                    <input
                        id="planner-date"
                        type="date"
                        v-model="currentDate"
                        class="h-10 rounded-xl border border-slate-300 bg-white px-4 text-sm text-slate-700 outline-none transition focus:border-deep-sea focus:ring-4 focus:ring-slate-200"
                    />
                </div>

                <Button
                    class="h-10 rounded-xl px-5 sm:mt-7"
                    type="button"
                    @click.prevent="setToday"
                    :disabled="currentDate === today"
                >
                    Today
                </Button>
            </div>
        </section>

        <!-- Scheduler -->
        <section
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    Daily Schedule
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Appointment planner for the selected date.
                </p>
            </div>

            <div class="p-6">
                <AppointmentScheduler :date="currentDate" />
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import AppointmentScheduler from '@/components/appointments/planner/AppointmentScheduler.vue';
import { Button } from '@/components/ui/button';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import { onMounted, ref } from 'vue';

const currentDate = ref('');
const today = ref('');

const setToday = () => {
    const td = new Date();
    today.value = `${td.getFullYear()}-${String(td.getMonth() + 1).padStart(2, '0')}-${String(td.getDate()).padStart(2, '0')}`;
    currentDate.value = today.value;
};

onMounted(() => {
    setToday();
});

defineOptions({
    layout: MeditrackLayout,
});
</script>