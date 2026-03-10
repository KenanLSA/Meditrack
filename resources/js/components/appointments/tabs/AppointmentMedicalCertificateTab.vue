<template>
    <div class="size-full space-y-8">
        <!-- TODO make medical certificate exportable -->

        <header>
            <h2 class="font-semibold text-lg">Medical Certificate</h2>
        </header>

        <form v-if="!medical_certificate" method="post" @submit.prevent="handleSubmit"
            class="space-y-8 [&>div]:flex [&>div]:flex-col [&>div]:text-gray-500 [&_textarea]:border [&_textarea]:h-24 [&_textarea]:p-2 [&_textarea]:resize-none [&_textarea]:rounded-lg [&_label]:font-semibold [&_label]:text-sm">
            <div>
                <label for="apt-mc-diagnosis">Diagnosis</label>
                <textarea name="" id="apt-mc-diagnosis" placeholder="Diagnosis" v-model="form.diagnosis"
                    ref="diagnosisTextArea" />
            </div>

            <div>
                <label for="apt-mc-recommendations">Doctor Recommendations</label>
                <textarea name="" id="apt-mc-recommendations" placeholder="Recommendations"
                    v-model="form.recommendations" />
            </div>

            <footer class="w-full flex justify-end">
                <Button size="sm" type="submit">Save</Button>
            </footer>
        </form>

        <div v-else class="[&_h2]:font-semibold [&_h2]:text-sm space-y-4">
            <div>
                <h2>Patient</h2>
                <p>{{ medical_certificate.patient_name }}</p>
            </div>

            <div>
                <h2>NIC</h2>
                <p>{{ medical_certificate.patient_nic ?? '-' }}</p>
            </div>

            <div>
                <h2>Consultation Date</h2>
                <p>{{ medical_certificate.appointment_date }}</p>
            </div>

            <div>
                <h2>Diagnosis</h2>
                <p>{{ medical_certificate.diagnosis }}</p>
            </div>

            <div>
                <h2>Doctor Recommendations</h2>
                <p>{{ medical_certificate.recommendations }}</p>
            </div>

            <div>
                <h2>Date</h2>
                <p>{{ medical_certificate.created_at }}</p>
            </div>
            <a :href="`/api/v1/medical_certificates/${medical_certificate.id}/export`" target="_blank">Export</a>
        </div>
    </div>
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { Appointment } from '@/types/appointments';
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';

const props = defineProps<{
    appointment: Appointment
}>()

interface MedicalCertificate {
    id: number;
    patient_name: string;
    patient_nic?: string;
    appointment_date: string;
    diagnosis: string;
    recommendations: string;
    created_at: string;
}

type MedicalCertificateForm = Pick<MedicalCertificate, 'diagnosis' | 'recommendations'>
const form = reactive<MedicalCertificateForm>({
    diagnosis: '',
    recommendations: ''
})
const medical_certificate = ref<MedicalCertificate | null>(null);

const diagnosisTextArea = ref<HTMLTextAreaElement | null>(null);

const handleSubmit = async () => {
    (await axios.post(`/api/v1/medical_certificates/${props.appointment.id}/store`, form)).data
    loadMC();
}

const loadMC = async () => {
    try {
        medical_certificate.value = (await axios.get(`/api/v1/medical_certificates/${props.appointment.id}`)).data;
    } catch {
        console.error(`Medical Certificate for this appointment not found...`)
    }
}

onMounted(() => {
    loadMC();

    if (diagnosisTextArea)
        diagnosisTextArea.value?.focus();
});

</script>
