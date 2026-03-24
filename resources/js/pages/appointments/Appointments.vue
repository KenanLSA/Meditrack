<script setup lang="ts">
import { onMounted, provide, ref, watch } from 'vue';

import axios from 'axios';

import Button from '@/components/ui/button/Button.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import AppointmentCreationForm from '@/components/appointments/AppointmentCreationForm.vue';
import { Appointment } from '@/types/appointments';

import { Plus, Eye, Pencil } from 'lucide-vue-next';

import AppointmentDetailView from '@/components/appointments/AppointmentDetailView.vue';
import AppointmentUpdateForm from '@/components/appointments/AppointmentUpdateForm.vue';

const appointments = ref<Appointment[]>([])
const create = ref<boolean>(false)
const update = ref<boolean>(false)
const detail = ref<boolean>(false)
const aptToDetail = ref<Appointment>();
const search = ref<string>('');

const handleOpenDetail = (apt: Appointment) => {
    aptToDetail.value = apt
    detail.value = true
}

defineOptions({
    layout: MeditrackLayout
})

const refresh: () => Promise<void> = async (): Promise<void> => {
    appointments.value = (await axios.get(`/api/v1/appointments`)).data;
}

const toBeUpdated = ref<number>(-1)
const handleUpdate = (id: number) => {
    toBeUpdated.value = id;
    update.value = true
}

provide('RefreshAppointmentTable', refresh);

onMounted(async () => {
    refresh();
})

watch(() => search.value.length, async (val) => {
    appointments.value = (await axios.get(`/api/v1/appointments`, {
        params: {
            search: val
        }
    })).data;
})

</script>

<template>
    <div class="size-full space-y-6">
        <header class="flex justify-between">
            <h1 class="text-lg font-semibold">Appointments</h1>
            <div class="flex items-center gap-2">
                <input type="text" class="w-56 placeholder:text-xs placeholder:text-gray-400" placeholder="Search"
                    v-model="search">
                <Button size="icon-sm" @click="create = true">
                    <Plus />
                </Button>
            </div>

        </header>
        <p v-if="appointments.length === 0">
            No Appointment for the moment
        </p>
        <table v-else class="w-full mt-12">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Doctor</th>
                    <th class="w-25">Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th class="w-18">Invoiced</th>
                    <th class="w-22"></th>
                </tr>
                <tr class="h-4"></tr>
            </thead>
            <tbody class="*:h-8 *:border-b *:border-gray-200">
                <tr v-for="apt in appointments" class="*:pt-4">
                    <td>{{ apt.reference }}</td>
                    <td>{{ apt.patient_name }}</td>
                    <td>{{ apt.date }}</td>
                    <td>{{ apt.time_slot }}</td>
                    <td>{{ apt.doctor }}</td>
                    <td>{{ apt.consultation_type }}</td>
                    <td>{{ apt.location }}</td>
                    <td>{{ apt.status }}</td>
                    <td>{{ apt.invoice_generated }}</td>
                    <td
                        class="flex *:text-xs! gap-2 justify-end *:bg-gray-100! *:rounded-full! *:hover:bg-gray-300! *:cursor-pointer">
                        <Button size="icon-sm" @click="handleOpenDetail(apt)">
                            <Eye class="text-gray-600" />
                        </Button>
                        <Button :disabled="apt.status === 'Completed'" size="icon-sm" type="button"
                            @click.prevent="handleUpdate(apt.id)"
                            class="bg-amber-500 disabled:*:bg-gray-100 disabled:*:text-gray-300">
                            <Pencil class="text-gray-600" />
                        </Button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <AppointmentCreationForm :create="create" @cancel="create = false" />
    <AppointmentDetailView :open="detail" :appointment="aptToDetail!" @close="detail = false" />
    <AppointmentUpdateForm v-if="update" :id="toBeUpdated" :update="update" @cancel="update = false" />
</template>
