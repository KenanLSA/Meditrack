<template>
    <div class="size-full space-y-8 overflow-scroll">
        <header class="mb-8 flex items-center justify-between">
            <h1 class="text-xl font-semibold">Medical Report</h1>
            <a
                v-if="report"
                :href="`/api/v1/medical_reports/${report.id}/export`"
                target="_blank"
                class="flex items-center gap-2 rounded-sm bg-deep-sea px-2.5 py-1.5 text-white"
            >
                <PrinterIcon :size="16" />
                <span class="text-xs">Print</span>
            </a>
        </header>

        <form
            v-if="!report"
            @submit.prevent="handleSubmit"
            method="post"
            class="w-full space-y-4 *:w-full [&_label]:text-sm [&_label]:font-semibold [&_textarea]:h-24 [&_textarea]:w-full [&_textarea]:resize-none [&_textarea]:rounded-lg [&_textarea]:border [&_textarea]:p-2"
        >
            <div>
                <label for="consultation_for">Consultation for</label>
                <textarea
                    id="consultation_for"
                    v-model="form.consultation_for"
                />
            </div>
            <div>
                <label for="medical_history">Medical History</label>
                <textarea id="medical_history" v-model="form.medical_history" />
            </div>
            <div>
                <label for="examination">Examination</label>
                <textarea id="examination" v-model="form.examination" />
            </div>
            <div>
                <label for="investigations">Investigations</label>
                <textarea id="investigations" v-model="form.investigations" />
            </div>
            <div>
                <label for="ultrasound">Ultrasound</label>
                <textarea id="ultrasound" v-model="form.ultrasound" />
            </div>
            <div>
                <label for="diagnosis">Diagnosis</label>
                <textarea id="diagnosis" v-model="form.diagnosis" />
            </div>
            <div>
                <label for="prescription">Prescription</label>
                <textarea id="prescription" v-model="form.prescription" />
            </div>
            <div>
                <label for="plan">Plan</label>
                <textarea id="plan" v-model="form.plan" />
            </div>
            <footer class="flex justify-end">
                <Button type="submit" size="sm">Save</Button>
            </footer>
        </form>

        <table
            v-else
            class="border border-gray-300! pb-8 text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
        >
            <tr>
                <th>Date</th>
            </tr>

            <tr>
                <td>{{ report.date }}</td>
            </tr>

            <tr>
                <th>Consultation For</th>
            </tr>

            <tr>
                <td>{{ report.consultation_for }}</td>
            </tr>

            <tr>
                <th>Medical History</th>
            </tr>

            <tr>
                <td>{{ report.medical_history }}</td>
            </tr>

            <tr>
                <th>Examination</th>
            </tr>

            <tr>
                <td>{{ report.examination }}</td>
            </tr>

            <tr>
                <th>Investigations</th>
            </tr>

            <tr>
                <td>{{ report.investigations }}</td>
            </tr>

            <tr>
                <th>Ultrasound</th>
            </tr>

            <tr>
                <td>{{ report.ultrasound }}</td>
            </tr>

            <tr>
                <th>Diagnosis</th>
            </tr>

            <tr>
                <td>{{ report.diagnosis }}</td>
            </tr>

            <tr>
                <th>Prescription</th>
            </tr>

            <tr>
                <td>{{ report.prescription }}</td>
            </tr>

            <tr>
                <th>Plan</th>
            </tr>

            <tr>
                <td>{{ report.plan }}</td>
            </tr>
        </table>
    </div>
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { Appointment } from '@/types/appointments';
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import { PrinterIcon } from 'lucide-vue-next';

interface MedicalReport {
    patient_name: string;
    nic?: string;
    age: number;
    consultation_for: string;
    medical_history: string;
    examination: string;
    investigations: string;
    ultrasound: string;
    diagnosis: string;
    prescription: string;
    plan: string;
    date: string;
}

const props = defineProps<{
    appointment: Appointment;
}>();

type MedicalReportForm = Omit<
    MedicalReport,
    'patient_name' | 'nic' | 'age' | 'date'
>;

const report = ref<MedicalReport | null>(null);

const form = reactive<MedicalReportForm>({
    consultation_for: '',
    medical_history: '',
    examination: '',
    investigations: '',
    ultrasound: '',
    diagnosis: '',
    prescription: '',
    plan: '',
});

const handleSubmit = async () => {
    await axios.post(
        `/api/v1/medical_reports/${props.appointment.id}/store`,
        form,
    );
    loadReport();
};

const loadReport = async () => {
    try {
        report.value = (
            await axios.get(`/api/v1/medical_reports/${props.appointment.id}`)
        ).data;
    } catch {
        console.log('medical report not found');
    }
};

onMounted(loadReport);
</script>
