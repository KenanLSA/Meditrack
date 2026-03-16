<template>
    <div class="size-full overflow-scroll">
        <header class="mb-8 flex items-center justify-between">
            <h1 class="text-xl font-semibold">Prescription</h1>
            <a v-if="prescription" :href="`/api/v1/prescriptions/${prescription.id}/export`" target="_blank"
                class="flex items-center gap-2 rounded-sm bg-deep-sea px-2.5 py-1.5 text-white">
                <PrinterIcon :size="16" />
                <span class="text-xs">Print</span>
            </a>
        </header>

        <PrescriptionCreationForm v-if="!prescription" :id="appointment.id"
            :consultation_type="appointment.consultation_type" @saved="loadPrescription" />

        <template v-else>
            <table
                class="border border-gray-300! pb-8 text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left">
                <tr>
                    <th colspan="4">Diagnosis</th>
                </tr>

                <tr>
                    <td colspan="4">{{ prescription.diagnosis }}</td>
                </tr>

                <tr>
                    <th>Name</th>
                    <th>Dosage</th>
                    <th>Frequency</th>
                    <th>Duration</th>
                </tr>
                <tr v-for="(med, idx) in prescription.medicines" :key="`${med}-${idx}`">
                    <td>{{ med.name }}</td>
                    <td>{{ med.dosage }}</td>
                    <td>{{ med.frequency }}</td>
                    <td>{{ med.duration }}</td>
                </tr>

                <tr>
                    <th colspan="4">Doctor Notes</th>
                </tr>

                <tr>
                    <td colspan="4">{{ prescription.doctor_notes ?? '-' }}</td>
                </tr>

                <tr>
                    <th colspan="4">Selected Medical Tests</th>
                </tr>

                <tr v-for="t in prescription.tests" :key="t.id">
                    <td colspan="4">
                        {{ t.name }}
                    </td>
                </tr>
            </table>
        </template>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { PrinterIcon } from 'lucide-vue-next';
import { inject, onMounted, ref } from 'vue';

import type { Appointment } from '@/types/appointments';
import PrescriptionCreationForm from '../prescription/PrescriptionCreationForm.vue';

const props = defineProps<{
    appointment: Appointment
}>()
const emits = defineEmits(['generated'])

const refreshScheduler = inject<() => Promise<void>>('RefreshAppointmentTable')

const prescription = ref();

const loadPrescription = async () => {
    prescription.value = (
        await axios.get(`/api/v1/prescriptions/${props.appointment.id}`)
    ).data;

    if (refreshScheduler) refreshScheduler();
};

onMounted(loadPrescription);
</script>
