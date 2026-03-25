<template>
    <div class="size-full overflow-y-auto bg-slate-50 p-6 md:p-8">
        <div class="mx-auto max-w-7xl space-y-6">
            <header
                class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between"
            >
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

                <a
                    v-if="consultation"
                    :href="`/api/v1/consultations/${consultation.id}/export`"
                    target="_blank"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-deep-sea px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:opacity-95 hover:shadow-md"
                >
                    <PrinterIcon :size="16" />
                    <span>Print Consultation</span>
                </a>
            </header>

            <div
                v-if="!consultation"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <ConsultationCreationForm :appointment_id="appointment.id" />
            </div>

            <div
                v-else
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            >
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Consultation Details
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Comprehensive consultation summary and examination findings.
                    </p>
                </div>

                <div class="grid gap-6 p-6">
                    <!-- Quick Summary -->
                    <section class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Gravida / Parity
                            </p>
                            <p class="mt-2 text-base font-semibold text-slate-900">
                                {{ consultation.gravida_parity ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                LMP
                            </p>
                            <p class="mt-2 text-base font-semibold text-slate-900">
                                {{ consultation.lmp ?? '-' }}
                            </p>
                        </div>
                    </section>

                    <!-- Medical / Surgical -->
                    <section class="grid gap-6 md:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200">
                            <div class="border-b border-slate-200 px-5 py-4">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                    Surgical History / Previous Obstetric History
                                </h3>
                            </div>
                            <div class="px-5 py-4">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                    {{ consultation.surgical_history ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200">
                            <div class="border-b border-slate-200 px-5 py-4">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                    Medical / Drug History / Allergy
                                </h3>
                            </div>
                            <div class="px-5 py-4">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                    {{ consultation.allergy ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Menstrual / Gynae / Family -->
                    <section class="grid gap-6 lg:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200">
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
                        </div>

                        <div class="space-y-6">
                            <div class="rounded-2xl border border-slate-200">
                                <div class="border-b border-slate-200 px-5 py-4">
                                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                        Gynaecology History
                                    </h3>
                                </div>
                                <div class="grid gap-4 p-5">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Contraception</p>
                                        <p class="mt-1 text-sm text-slate-800">{{ consultation.contraception ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pap Smear</p>
                                        <p class="mt-1 text-sm text-slate-800">{{ consultation.pap_smear ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-slate-200">
                                <div class="border-b border-slate-200 px-5 py-4">
                                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                        Family History
                                    </h3>
                                </div>
                                <div class="grid gap-4 p-5 sm:grid-cols-3">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fibroid</p>
                                        <p class="mt-1 text-sm text-slate-800">{{ consultation.fm_fibroid ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Malignancy</p>
                                        <p class="mt-1 text-sm text-slate-800">{{ consultation.fm_malignancy ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Menopause</p>
                                        <p class="mt-1 text-sm text-slate-800">{{ consultation.fm_menopause ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Presenting Complaint -->
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Presenting Complaint
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ consultation.presenting_complaint ?? '-' }}
                            </p>
                        </div>
                    </section>

                    <!-- Examination -->
                    <section class="rounded-2xl border border-slate-200">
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
                        </div>
                    </section>

                    <!-- Abdominal / Vaginal -->
                    <section class="grid gap-6 md:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200">
                            <div class="border-b border-slate-200 px-5 py-4">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                    Abdominal Examination
                                </h3>
                            </div>
                            <div class="px-5 py-4">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                    {{ consultation.abdominal_examination ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200">
                            <div class="border-b border-slate-200 px-5 py-4">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                    Per Speculum / Vaginal Examination
                                </h3>
                            </div>
                            <div class="px-5 py-4">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                    {{ consultation.vaginal_examination ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Screening Investigations -->
                    <section class="rounded-2xl border border-slate-200">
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

                    <!-- Ultrasound / Diagnosis -->
                    <section class="grid gap-6 md:grid-cols-2">
                        <div class="rounded-2xl border border-slate-200">
                            <div class="border-b border-slate-200 px-5 py-4">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                    Ultrasound
                                </h3>
                            </div>
                            <div class="px-5 py-4">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                    {{ consultation.ultrasound ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200">
                            <div class="border-b border-slate-200 px-5 py-4">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                    Diagnosis
                                </h3>
                            </div>
                            <div class="px-5 py-4">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                    {{ consultation.diagnosis ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Treatment Plan -->
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Treatment Plan
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ consultation.treatment_plan ?? '-' }}
                            </p>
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
import { computed, onMounted, ref } from 'vue';
import axios from 'axios';
import { PrinterIcon } from 'lucide-vue-next';

const props = defineProps<{
    appointment: Appointment;
}>();

const consultation = ref<Consultation>();

const loadConsultation = async () => {
    consultation.value = (
        await axios.get(`/api/v1/consultations/${props.appointment.id}`)
    ).data;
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