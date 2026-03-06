<template>
    <div class="size-full space-y-8">
        <h1 class="font-semibold text-lg">Medical Report</h1>

        <form v-if="!report" @submit.prevent="handleSubmit" method="post"
            class="w-full *:w-full [&_textarea]:w-full [&_textarea]:border [&_textarea]:h-24 [&_textarea]:p-2 [&_textarea]:resize-none [&_textarea]:rounded-lg [&_label]:font-semibold [&_label]:text-sm space-y-4">
            <div>
                <label for="consultation_for">Consultation for</label>
                <textarea id="consultation_for" v-model="form.consultation_for" />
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

        <div v-else class="[&_h2]:font-semibold [&_h2]:text-sm space-y-4">
            <div>
                <h2>Date</h2>
                <p>{{ report.date }}</p>
            </div>

            <div>
                <h2>Consultation For</h2>
                <p>{{ report.consultation_for }}</p>
            </div>

            <div>
                <h2>Medical History</h2>
                <p>{{ report.medical_history }}</p>
            </div>

            <div>
                <h2>Examination</h2>
                <p>{{ report.examination }}</p>
            </div>

            <div>
                <h2>Investigations</h2>
                <p>{{ report.investigations }}</p>
            </div>

            <div>
                <h2>Ultrasound</h2>
                <p>{{ report.ultrasound }}</p>
            </div>

            <div>
                <h2>Diagnosis</h2>
                <p>{{ report.diagnosis }}</p>
            </div>

            <div>
                <h2>Prescription</h2>
                <p>{{ report.prescription }}</p>
            </div>

            <div>
                <h2>Plan</h2>
                <p>{{ report.plan }}</p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue'
import { Appointment } from '@/types/appointments'
import axios from 'axios'
import { onMounted, reactive, ref } from 'vue'

interface MedicalReport {
    patient_name: string
    nic?: string
    age: number
    consultation_for: string
    medical_history: string
    examination: string
    investigations: string
    ultrasound: string
    diagnosis: string
    prescription: string
    plan: string
    date: string
}

const props = defineProps<{
    appointment: Appointment
}>()

type MedicalReportForm = Omit<MedicalReport, 'patient_name' | 'nic' | 'age' | 'date'>;

const report = ref<MedicalReport | null>(null);

const form = reactive<MedicalReportForm>({
    consultation_for: '',
    medical_history: '',
    examination: '',
    investigations: '',
    ultrasound: '',
    diagnosis: '',
    prescription: '',
    plan: ''
})

const handleSubmit = async () => {
    await axios.post(`/api/v1/medical_reports/${props.appointment.id}/store`, form);
    loadReport()
}

const loadReport = async () => {
    try {
        report.value = (await axios.get(`/api/v1/medical_reports/${props.appointment.id}`)).data
    } catch {
        console.log('medical report not found')
    }
}

onMounted(loadReport)

</script>