<script setup lang="ts">
import { onMounted, provide, ref, watch } from 'vue';
import axios from 'axios';

import Button from '@/components/ui/button/Button.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import AppointmentCreationForm from '@/components/appointments/AppointmentCreationForm.vue';
import type { Appointment } from '@/types/appointments';

import { Plus, Eye, Pencil } from 'lucide-vue-next';

import AppointmentDetailView from '@/components/appointments/AppointmentDetailView.vue';
import AppointmentUpdateForm from '@/components/appointments/AppointmentUpdateForm.vue';

const appointments = ref<Appointment[]>([]);
const create = ref(false);
const update = ref(false);
const detail = ref(false);
const aptToDetail = ref<Appointment | null>(null);
const search = ref('');

const handleOpenDetail = (apt: Appointment) => {
    aptToDetail.value = apt;
    detail.value = true;
};

defineOptions({
    layout: MeditrackLayout,
});

const refresh = async (): Promise<void> => {
    try {
        const response = await axios.get(`/api/v1/appointments`, {
            params: {
                search: search.value.trim(),
            },
        });

        appointments.value = Array.isArray(response.data)
            ? response.data
            : response.data.data ?? [];
    } catch (error) {
        console.error('Failed to load appointments:', error);
        appointments.value = [];
    }
};

const toBeUpdated = ref(-1);

const handleUpdate = (id: number) => {
    toBeUpdated.value = id;
    update.value = true;
};

const statusClass = (status?: string) => {
    switch ((status || '').toLowerCase()) {
        case 'completed':
            return 'bg-emerald-50 text-emerald-700';
        case 'pending':
            return 'bg-amber-50 text-amber-700';
        case 'cancelled':
            return 'bg-rose-50 text-rose-700';
        default:
            return 'bg-slate-100 text-slate-600';
    }
};

provide('RefreshAppointmentTable', refresh);

onMounted(async () => {
    await refresh();
});

watch(
    () => search.value,
    async () => {
        await refresh();
    }
);
</script>

<template>
    <div class="space-y-5">
        <header class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                    Scheduling
                </p>
                <h1 class="text-2xl font-bold text-slate-900">
                    Appointments
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <input type="text" placeholder="Search appointments..." v-model="search"
                    class="h-10 w-64 rounded-xl border border-slate-300 px-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />

                <Button size="sm" @click="create = true" class="rounded-xl">
                    <Plus class="mr-2 h-4 w-4" />
                    New
                </Button>
            </div>
        </header>

        <div v-if="appointments.length === 0"
            class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm">
            <h3 class="text-lg font-semibold text-slate-800">
                No appointments found
            </h3>
            <p class="mt-2 text-sm text-slate-500">
                There are no appointments matching your search.
            </p>
        </div>

        <div v-else class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="w-50 px-6 py-4 text-left font-semibold text-slate-700">
                                Reference
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Patient
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Date
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Time
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Doctor
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Type
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Location
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Status
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Invoiced
                            </th>
                            <th class="px-6 py-4 text-right font-semibold text-slate-700">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        <tr v-for="apt in appointments" :key="apt.id" class="transition hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <span :title="apt.reference"
                                    class="inline-flex whitespace-nowrap rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    {{ apt.reference }}
                                </span>
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ apt.patient_name }}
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

                            <td class="px-6 py-4 text-slate-700">
                                {{ apt.consultation_type }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ apt.location }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium"
                                    :class="statusClass(apt.status)">
                                    {{ apt.status }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium" :class="apt.invoice_generated === 'Yes'
                                    ? 'bg-emerald-50 text-emerald-700'
                                    : 'bg-slate-100 text-slate-600'">
                                    {{ apt.invoice_generated }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <Button size="icon-sm" variant="outline" class="rounded-full"
                                        @click="handleOpenDetail(apt)">
                                        <Eye class="h-4 w-4 text-slate-600" />
                                    </Button>

                                    <Button :disabled="apt.status === 'Completed'" size="icon-sm" variant="outline"
                                        class="rounded-full" @click.prevent="handleUpdate(apt.id)">
                                        <Pencil class="h-4 w-4 text-slate-600" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <AppointmentCreationForm :create="create" @cancel="create = false" />

    <AppointmentDetailView v-if="aptToDetail" :open="detail" :appointment="aptToDetail" @close="detail = false" />

    <AppointmentUpdateForm v-if="update" :id="toBeUpdated" :update="update" @cancel="update = false" />
</template>