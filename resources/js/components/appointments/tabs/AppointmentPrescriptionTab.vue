<template>
    <div class="size-full">
        <h2 class="font-semibold text-lg mb-8">Prescription</h2>

        <PrescriptionCreationForm v-if="!prescription" :id="appointment.id"
            :consultation_type="appointment.consultation_type" @saved="loadPrescription" />

        <div v-else class="[&_h3]:font-semibold [&_h3]:text-sm space-y-4">
            <div>
                <h3>Diagnosis</h3>
                <p>{{ prescription.diagnosis }}</p>
            </div>

            <ul>
                <h3>Medicines</h3>
                <li v-for="(med, idx) in prescription.medicines" class="grid grid-cols-4" :key="`${med}-${idx}`">
                    <span>{{ med.frequency }}</span>
                    <span>{{ med.duration }}</span>
                </li>
            </ul>

            <div>
                <h3>Doctor Notes</h3>
                <p>{{ prescription.doctor_notes ?? '-' }}</p>
            </div>

            <ul>
                <h3>Selected Medical Tests</h3>

                <li v-for="test in prescription.tests" :key="test.id">
                    {{ test.name }}
                </li>
            </ul>
        </div>
    </div>


</template>

<script setup lang="ts">
import { Appointment } from '@/types/appointments';
import PrescriptionCreationForm from '../prescription/PrescriptionCreationForm.vue';
import { onMounted, ref } from 'vue';
import axios from 'axios';

const props = defineProps<{
    appointment: Appointment
}>()

const prescription = ref()

const loadPrescription = async () => {
    prescription.value = (await axios.get(`/api/v1/prescriptions/${props.appointment.id}`)).data
}

onMounted(loadPrescription);

</script>