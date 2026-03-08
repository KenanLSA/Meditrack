<template>
    <div class="size-full max-w-full [&_h5]:text-mirage [&_h5]:text-sm [&_h5]:font-semibold flex flex-col gap-6">
        <h4 class="font-semibold text-lg">Appointments</h4>
        <div class="size-full">
            <h4 v-if="appointments.length === 0">No Appointment for the moment</h4>

            <table v-else>
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Doctor</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="apt in appointments">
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
    id: number
}>()

const appointments = ref<Appointment[]>([]);

onMounted(async () => {
    appointments.value = (await axios.get(`/api/v1/patients/${props.id}/appointments`)).data
})

</script>