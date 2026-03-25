<template>
    <div class="space-y-6">
        <header
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                Patient Activity
            </p>
            <h1 class="text-2xl font-bold text-slate-900">
                Appointments
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                View all appointments associated with this patient.
            </p>
        </header>

        <div
            v-if="appointments.length === 0"
            class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm"
        >
            <h4 class="text-base font-semibold text-slate-800">
                No appointments available
            </h4>
            <p class="mt-2 text-sm text-slate-500">
                This patient does not have any appointment records at the moment.
            </p>
        </div>

        <div
            v-else
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    Appointment History
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    A complete list of scheduled and completed appointments.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Reference
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Date
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Time Slot
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Doctor
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <tr
                            v-for="apt in appointments"
                            :key="apt.reference"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ apt.reference }}
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ apt.date }}
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ apt.time_slot }}
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ apt.doctor }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Appointment } from '@/types/appointments';
import axios from 'axios';
import { onMounted, ref } from 'vue';

const props = defineProps<{
    id: number;
}>();

const appointments = ref<Appointment[]>([]);

onMounted(async () => {
    appointments.value = (
        await axios.get(`/api/v1/patients/${props.id}/appointments`)
    ).data;
});
</script>