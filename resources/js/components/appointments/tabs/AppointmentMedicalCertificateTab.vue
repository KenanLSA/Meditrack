<template>
    <div class="size-full space-y-8">
        <!-- TODO make medical certificate exportable -->

        <header class="mb-8 flex items-center justify-between">
            <h1 class="text-xl font-semibold">Medical Certificate</h1>
            <a
                v-if="medical_certificate"
                :href="`/api/v1/medical_certificates/${medical_certificate.id}/export`"
                target="_blank"
                class="flex items-center gap-2 rounded-sm bg-deep-sea px-2.5 py-1.5 text-white"
            >
                <PrinterIcon :size="16" />
                <span class="text-xs">Print</span>
            </a>
        </header>

        <form
            v-if="!medical_certificate"
            method="post"
            @submit.prevent="handleSubmit"
            class="space-y-8 [&_label]:text-sm [&_label]:font-semibold [&_textarea]:h-24 [&_textarea]:resize-none [&_textarea]:rounded-lg [&_textarea]:border [&_textarea]:p-2 [&>div]:flex [&>div]:flex-col [&>div]:text-gray-500"
        >
            <div>
                <label for="apt-mc-diagnosis">Diagnosis</label>
                <textarea
                    name=""
                    id="apt-mc-diagnosis"
                    placeholder="Diagnosis"
                    v-model="form.diagnosis"
                    ref="diagnosisTextArea"
                />
            </div>

            <div>
                <label for="apt-mc-recommendations"
                    >Doctor Recommendations</label
                >
                <textarea
                    name=""
                    id="apt-mc-recommendations"
                    placeholder="Recommendations"
                    v-model="form.recommendations"
                />
            </div>

            <footer class="flex w-full justify-end">
                <Button size="sm" type="submit">Save</Button>
            </footer>
        </form>

        <table
            v-else
            class="border border-gray-300! text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
        >
            <tr>
                <th>Patient</th>
                <th>NIC</th>
            </tr>

            <tr>
                <td>
                    {{ medical_certificate.patient_name }}
                </td>
                <td>
                    {{ medical_certificate.patient_nic ?? '-' }}
                </td>
            </tr>

            <tr>
                <th>Appointment Date</th>
                <th>Issued on</th>
            </tr>

            <tr>
                <td>
                    {{ medical_certificate.appointment_date }}
                </td>
                <td>
                    {{ medical_certificate.created_at ?? '-' }}
                </td>
            </tr>

            <tr>
                <th colspan="2">Diagnosis</th>
            </tr>

            <tr>
                <td colspan="2">{{ medical_certificate.diagnosis }}</td>
            </tr>

            <tr>
                <th colspan="2">Doctor Recommendations</th>
            </tr>

            <tr>
                <td colspan="2">
                    {{ medical_certificate.recommendations }}
                </td>
            </tr>
        </table>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { PrinterIcon } from 'lucide-vue-next';
import { onMounted, reactive, ref } from 'vue';

import Button from '@/components/ui/button/Button.vue';
import type { Appointment } from '@/types/appointments';

const props = defineProps<{
    appointment: Appointment;
}>();

interface MedicalCertificate {
    id: number;
    patient_name: string;
    patient_nic?: string;
    appointment_date: string;
    diagnosis: string;
    recommendations: string;
    created_at: string;
}

type MedicalCertificateForm = Pick<
    MedicalCertificate,
    'diagnosis' | 'recommendations'
>;
const form = reactive<MedicalCertificateForm>({
    diagnosis: '',
    recommendations: '',
});
const medical_certificate = ref<MedicalCertificate | null>(null);

const diagnosisTextArea = ref<HTMLTextAreaElement | null>(null);

const handleSubmit = async () => {
    await axios.post(
        `/api/v1/medical_certificates/${props.appointment.id}/store`,
        form,
    );
    loadMC();
};

const loadMC = async () => {
    try {
        medical_certificate.value = (
            await axios.get(
                `/api/v1/medical_certificates/${props.appointment.id}`,
            )
        ).data;
    } catch {
        console.error(`Medical Certificate for this appointment not found...`);
    }
};

onMounted(() => {
    loadMC();

    if (diagnosisTextArea.value) diagnosisTextArea.value?.focus();
});
</script>
