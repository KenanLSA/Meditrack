<template>
    <header class="mb-8 flex items-center justify-between">
        <h1 class="text-xl font-semibold">Invoice</h1>

        <a v-if="consultation" :href="`/api/v1/consultations/${consultation.id}/export`" target="_blank"
            class="flex items-center gap-2 rounded-sm bg-deep-sea px-2.5 py-1.5 text-white">
            <PrinterIcon :size="16" />
            <span class="text-xs">Print</span>
        </a>
    </header>
    <ConsultationCreationForm v-if="!consultation" :appointment_id="appointment.id" />
    <template v-else>
        <div class="w-full space-y-8 [&_label]:font-semibold [&_label]:text-sm [&_h3]:font-semibold [&_h2]:text-sm">
            <div class="*:flex *:flex-col flex *:w-1/2 *:border *:border-gray-200 min-h-32 *:p-2">
                <div class="">
                    <label for="gravida">Gravida/Parity</label>
                    <p>{{ consultation.gravida_parity ?? '-' }}</p>
                </div>
                <div>
                    <label for="imp">LMP</label>
                    <p>{{ consultation.lmp ?? '-' }}</p>
                </div>
            </div>

            <div class="*:flex *:flex-col flex *:w-1/2 *:border *:border-gray-200 min-h-32 *:p-2">
                <div class="">
                    <label for="surgical_history">Surgical history/ Previous Obstetric history</label>
                    <p>{{ consultation.surgical_history ?? '-' }}</p>
                </div>
                <div>
                    <label for="allergy">Medical / Drug history / Allergy</label>
                    <p>{{ consultation.allergy ?? '-' }}</p>
                </div>
            </div>

            <div class="w-full *:w-1/2 *:h-auto flex *:space-y-4">
                <div class="*:flex *:flex-col border border-gray-200 p-2">
                    <h3>Menstrual History</h3>
                    <div>
                        <label for="menarche">Menarche</label>
                        <p>{{ consultation.menarche }}</p>
                    </div>
                    <div>
                        <label>Cycle</label>
                        <div class="*:flex *:items-center *:gap-2 *:w-1/2 flex">
                            <label for="cycle">Cycle</label>
                            <p>{{ consultation.cycle }}</p>
                        </div>

                    </div>
                    <div>
                        <label for="cycle-length">Cycle Length</label>
                        <p>{{ consultation.cycle_length ?? '-' }}</p>
                    </div>
                    <div>
                        <label for="duration">Duration</label>
                        <p>{{ consultation.duration ?? '-' }}</p>
                    </div>
                    <div>
                        <label for="flow">Flow</label>
                        <p>{{ consultation.flow ?? '-' }}</p>
                    </div>
                    <div>
                        <label for="Dysmenorrhea">Dysmenorrhea</label>
                        <p>{{ consultation.dysmenorrhea ?? -'' }}</p>
                    </div>

                    <div>
                        <label for="menopause">Menopause</label>
                        <p>{{ consultation.menopause ?? '-' }}</p>
                    </div>
                </div>
                <div class="[&_div]:flex [&_div]:flex-col border border-gray-200 p-2">
                    <h3>Gynaecology history</h3>
                    <div>
                        <label for="contraception">Contraception</label>
                        <p>{{ consultation.contraception ?? '-' }}</p>
                    </div>
                    <div>
                        <label for="pap-smear">Pap Smear</label>
                        <p>{{ consultation.pap_smear ?? '-' }}</p>
                    </div>

                    <div class="h-8">

                    </div>

                    <h3 class="mt-auto">Family History</h3>
                    <div>
                        <label for="fm-fibroid">Fibroid</label>
                        <p>{{ consultation.fm_fibroid ?? '-' }}</p>
                    </div>
                    <div>
                        <label for="fm-malignancy">Malignancy</label>
                        <p>{{ consultation.fm_malignancy ?? '-' }}</p>
                    </div>
                    <div>
                        <label for="fm-menopause">Menopause</label>
                        <p>{{ consultation.fm_menopause ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col border border-gray-200 p-2 min-h-32">
                <label for="complaint">Presenting Complaint</label>
                <p>{{ consultation.presenting_complaint ?? '-' }}</p>
            </div>

            <h3>Examination</h3>

            <div class="grid grid-cols-3 grid-rows-4 [&_input]:w-full *:border *:border-gray-200 *:p-2">
                <div>
                    <label for="weight">Weight</label>
                    <p>{{ consultation.weight ?? '-' }}</p>
                </div>
                <div>
                    <label for="height">Height</label>
                    <p>{{ consultation.height ?? '-' }}</p>
                </div>
                <div>
                    <label for="bmi">BMI</label>
                    <p>{{ consultation.bmi ?? '-' }}</p>
                </div>
                <div>
                    <label for="bp">Blood Pressure</label>
                    <p>{{ consultation.blood_pressure ?? '-' }}</p>
                </div>
                <div>
                    <label for="pulse">Pulse</label>
                    <p>{{ consultation.pulse ?? '-' }}</p>
                </div>
                <div>
                    <label for="bg">Blood Glucose</label>
                    <p>{{ consultation.blood_glucose ?? '-' }}</p>
                </div>
                <div>
                    <label for="dc">Dental Care</label>
                    <p>{{ consultation.dental_care ?? '-' }}</p>
                </div>
                <div>
                    <label for="breast">Breast</label>
                    <p>{{ consultation.breast ?? '-' }}</p>
                </div>
                <div>
                    <label for="te">Thyroid Examination</label>
                    <p>{{ consultation.thyroid_examination ?? '-' }}</p>
                </div>
                <div>
                    <label for="cs">Cardiovascular system</label>
                    <p>{{ consultation.cardiovascular_system ?? '-' }}</p>
                </div>
                <div>
                    <label for="rs">Respiratory system</label>
                    <p>{{ consultation.respiratory_system ?? '-' }}</p>
                </div>
                <div>
                    <label for="cns">CNS</label>
                    <p>{{ consultation.cns ?? '-' }}</p>
                </div>
            </div>

            <div class="*:flex *:flex-col flex *:w-1/2 *:border *:border-gray-200 *:p-2 min-h-32">
                <div class="flex flex-col">
                    <label for="ae">Abdominal Examination</label>
                    {{ consultation.abdominal_examination ?? '-' }}
                </div>
                <div class="flex flex-col">
                    <label for="psve">Per Speculum / Vaginal examination</label>
                    <p>{{ consultation.vaginal_examination ?? '-' }}</p>
                </div>
            </div>

            <h3>Screening Investigation</h3>

            <div class="grid grid-cols-3 grid-rows-2 [&_input]:w-full *:border *:border-gray-200 *:p-2">
                <div>
                    <label for="bgroup">Blood Group</label>
                    <p>{{ consultation.blood_group ?? '-' }}</p>
                </div>
                <div>
                    <label for="hb">Hb</label>
                    <p>{{ consultation.hb ?? '-' }}</p>
                </div>
                <div>
                    <label for="vdrl">VDRL/TPHA</label>
                    <p>{{ consultation.vdrl ?? '-' }}</p>
                </div>
                <div>
                    <label for="hiv">HIV</label>
                    <p>{{ consultation.hiv ?? '-' }}</p>
                </div>
                <div>
                    <label for="hbc">Hepatitis B/C</label>
                    <p>{{ consultation.hepatitis ?? '-' }}</p>
                </div>
                <div>
                    <label for="others">Others</label>
                    <p>{{ consultation.others ?? '-' }}</p>
                </div>
            </div>

            <div class="*:flex *:flex-col flex *:w-1/2 *:border *:border-gray-200 *:p-2 min-h-32">
                <div class="flex flex-col">
                    <label for="ultrasound">Ultrasound</label>
                    <p>{{ consultation.ultrasound ?? '-' }}</p>
                </div>
                <div class="flex flex-col">
                    <label for="diagnosis">Diagnosis</label>
                    <p>{{ consultation.diagnosis ?? '-' }}</p>
                </div>
            </div>

            <div class="flex flex-col border border-gray-200 p-2 min-h-32">
                <label for="tp">Treatment Plan</label>
                <p>{{ consultation.treatment_plan ?? '-' }}</p>
            </div>
        </div>

    </template>
</template>

<script setup lang="ts">
import type { Appointment } from '@/types/appointments';
import ConsultationCreationForm from '../consultation/ConsultationCreationForm.vue';
import type { Consultation } from '@/types/consultation';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import { PrinterIcon } from 'lucide-vue-next';

const props = defineProps<{
    appointment: Appointment
}>()

const consultation = ref<Consultation>()

const loadConsultation = async () => {
    consultation.value = (await axios.get(`/api/v1/consultations/${props.appointment.id}`)).data
}

onMounted(loadConsultation)

</script>