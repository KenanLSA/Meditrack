<template>
    <div
        class="flex size-full max-w-full flex-col gap-6 [&_h5]:text-sm [&_h5]:font-semibold [&_h5]:text-mirage"
    >
        <h4 class="text-lg font-semibold">Appointments</h4>
        <div class="size-full">
            <h4 v-if="appointments.length === 0">
                No Appointment for the moment
            </h4>

            <table
                v-else
                class="border border-gray-300! text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
            >
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Doctor</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="apt in appointments" :key="apt.reference">
                        <td>{{ apt.reference }}</td>
                        <td>{{ apt.date }}</td>
                        <td>{{ apt.time_slot }}</td>
                        <td>{{ apt.doctor }}</td>
                    </tr>
                </tbody>
            </table>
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
