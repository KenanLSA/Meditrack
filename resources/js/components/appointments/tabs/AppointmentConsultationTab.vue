<template>
    <div class="size-full overflow-y-auto bg-slate-50 p-6 md:p-8">
        <div class="mx-auto max-w-7xl space-y-6">
            <header
                class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                        Clinical Document
                    </p>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Consultation
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Review or generate the full consultation record for this appointment.
                    </p>
                </div>

                <button v-if="consultation && isEditableWithin15Days() && !isSecretary()"
                    @click.prevent="handleOpenEdit"
                    class=" ml-auto inline-flex *:text-gray-600 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <Pen :size="16" />
                    <span>Edit</span>
                </button>


                <a v-if="consultation && !edit" :href="`/api/v1/consultations/${consultation.id}/export`"
                    target="_blank"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-deep-sea px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <PrinterIcon :size="16" />
                    <span>Print Consultation</span>
                </a>
            </header>

            <p v-if="isSecretary() && !consultation" class="text-red-600 flex items-center gap-2 px-4">
                <ShieldXIcon />
                You do not have the required permissions to do a consultation.
            </p>

            <div v-else-if="!consultation || edit" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <ConsultationCreationForm :appointment_id="appointment.id" :edit="edit" @refresh="loadConsultation"
                    @cancel="edit = false" />
            </div>

            <div v-else class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Consultation Details
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Structured consultation summary and examination findings.
                    </p>
                </div>

                <div class="grid gap-6 p-6 xl:grid-cols-2">
                    <!-- Consultation -->
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Consultation
                            </h3>
                        </div>

                        <div class="grid gap-4 p-5 sm:grid-cols-2">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Gravida / Parity
                                </p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ consultation.gravida_parity ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    LMP
                                </p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ consultation.lmp ?? '-' }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Surgical History / Previous Obstetric History
                                </p>
                                <p class="mt-1 whitespace-pre-line text-sm leading-7 text-slate-800">
                                    {{ consultation.surgical_history ?? '-' }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Medical / Drug History / Allergy
                                </p>
                                <p class="mt-1 whitespace-pre-line text-sm leading-7 text-slate-800">
                                    {{ consultation.allergy ?? '-' }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Presenting Complaint
                                </p>
                                <p class="mt-1 whitespace-pre-line text-sm leading-7 text-slate-800">
                                    {{ consultation.presenting_complaint ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Menstrual History -->
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Menstrual History
                            </h3>
                        </div>

                        <div class="grid gap-4 p-5 sm:grid-cols-2">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Menarche</p>
                                <p class="mt-1 text-sm text-slate-800">{{ consultation.menarche ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cycle</p>
                                <p class="mt-1 text-sm text-slate-800">{{ consultation.cycle ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cycle Length</p>
                                <p class="mt-1 text-sm text-slate-800">{{ consultation.cycle_length ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</p>
                                <p class="mt-1 text-sm text-slate-800">{{ consultation.duration ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Flow</p>
                                <p class="mt-1 text-sm text-slate-800">{{ consultation.flow ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Dysmenorrhea</p>
                                <p class="mt-1 text-sm text-slate-800">{{ consultation.dysmenorrhea ?? '-' }}</p>
                            </div>
                            <div class="sm:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Menopause</p>
                                <p class="mt-1 text-sm text-slate-800">{{ consultation.menopause ?? '-' }}</p>
                            </div>
                        </div>
                    </section>

                    <!-- Gynaecology History -->
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Gynaecology History
                            </h3>
                        </div>

                        <div class="grid gap-4 p-5">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Contraception
                                </p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ consultation.contraception ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Pap Smear
                                </p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ consultation.pap_smear ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Family History -->
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Family History
                            </h3>
                        </div>

                        <div class="grid gap-4 p-5 sm:grid-cols-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Fibroid
                                </p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ consultation.fm_fibroid ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Malignancy
                                </p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ consultation.fm_malignancy ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Menopause
                                </p>
                                <p class="mt-1 text-sm text-slate-800">
                                    {{ consultation.fm_menopause ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Examination -->
                    <section class="rounded-2xl border border-slate-200 xl:col-span-2">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Examination
                            </h3>
                        </div>

                        <div class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3">
                            <div v-for="item in examinationFields" :key="item.label" class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    {{ item.label }}
                                </p>
                                <p class="mt-2 text-sm text-slate-800">
                                    {{ item.value ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-4 sm:col-span-2 xl:col-span-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Abdominal Examination
                                </p>
                                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-800">
                                    {{ consultation.abdominal_examination ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-4 sm:col-span-2 xl:col-span-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Per Speculum / Vaginal Examination
                                </p>
                                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-800">
                                    {{ consultation.vaginal_examination ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Screening Investigation -->
                    <section class="rounded-2xl border border-slate-200 xl:col-span-2">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Screening Investigation
                            </h3>
                        </div>

                        <div class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3">
                            <div v-for="item in screeningFields" :key="item.label" class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    {{ item.label }}
                                </p>
                                <p class="mt-2 text-sm text-slate-800">
                                    {{ item.value ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Clinical Impression / Plan -->
                    <section class="rounded-2xl border border-slate-200 xl:col-span-2">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Clinical Impression / Plan
                            </h3>
                        </div>

                        <div class="grid gap-4 p-5 md:grid-cols-2">
                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Ultrasound
                                </p>
                                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-800">
                                    {{ consultation.ultrasound ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Diagnosis
                                </p>
                                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-800">
                                    {{ consultation.diagnosis ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-4 md:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Treatment Plan
                                </p>
                                <p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-800">
                                    {{ consultation.treatment_plan ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { Appointment } from '@/types/appointments';
import ConsultationCreationForm from '../consultation/ConsultationCreationForm.vue';
import type { Consultation } from '@/types/consultation';
import { computed, onMounted, provide, ref } from 'vue';
import axios from 'axios';
import { PrinterIcon, Pen, ShieldXIcon } from 'lucide-vue-next';

import usePermission from '@/composables/usePermission';

const { isSecretary } = usePermission()

const props = defineProps<{
    appointment: Appointment;
}>();

const consultation = ref<Consultation>();

provide('CurrentConsultation', consultation);

const edit = ref<boolean>(false);

const handleOpenEdit = () => {
    edit.value = true;
}

const loadConsultation = async () => {
    consultation.value = (
        await axios.get(`/api/v1/consultations/${props.appointment.id}`)
    ).data;
};

const isEditableWithin15Days = () => {
    if (!props.appointment?.date) return false;

    const appointmentDate = new Date(props.appointment.date);
    const today = new Date();

    const diffTime = today.getTime() - appointmentDate.getTime();
    const diffDays = diffTime / (1000 * 60 * 60 * 24);

    return diffDays <= 15;
};

const examinationFields = computed(() => {
    if (!consultation.value) return [];

    return [
        { label: 'Weight', value: consultation.value.weight },
        { label: 'Height', value: consultation.value.height },
        { label: 'BMI', value: consultation.value.bmi },
        { label: 'Blood Pressure', value: consultation.value.blood_pressure },
        { label: 'Pulse', value: consultation.value.pulse },
        { label: 'Blood Glucose', value: consultation.value.blood_glucose },
        { label: 'Dental Care', value: consultation.value.dental_care },
        { label: 'Breast', value: consultation.value.breast },
        { label: 'Thyroid Examination', value: consultation.value.thyroid_examination },
        { label: 'Cardiovascular System', value: consultation.value.cardiovascular_system },
        { label: 'Respiratory System', value: consultation.value.respiratory_system },
        { label: 'CNS', value: consultation.value.cns },
    ];
});

const screeningFields = computed(() => {
    if (!consultation.value) return [];

    return [
        { label: 'Blood Group', value: consultation.value.blood_group },
        { label: 'Hb', value: consultation.value.hb },
        { label: 'VDRL / TPHA', value: consultation.value.vdrl },
        { label: 'HIV', value: consultation.value.hiv },
        { label: 'Hepatitis B / C', value: consultation.value.hepatitis },
        { label: 'Others', value: consultation.value.others },
    ];
});

onMounted(loadConsultation);
</script>