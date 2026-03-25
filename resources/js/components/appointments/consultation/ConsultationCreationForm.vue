<template>
    <div class="space-y-6">
        <header class="rounded-2xl border border-slate-200 bg-slate-50 px-6 py-5">
            <h2 class="text-lg font-semibold text-slate-900">
                New Consultation
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Fill in the consultation details and save the record.
            </p>
        </header>

        <form @submit.prevent="handleSubmit" class="space-y-6">
            <!-- Consultation -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="bg-deep-sea px-5 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">
                        Consultation
                    </h3>
                </div>

                <div class="grid gap-5 p-5 md:grid-cols-2">
                    <div>
                        <label for="gravida" class="mb-2 block text-sm font-semibold text-slate-700">
                            Gravida / Parity
                        </label>
                        <input
                            id="gravida"
                            v-model="form.gravida_parity"
                            type="text"
                            class="field"
                            placeholder="Gravida / Parity"
                        />
                    </div>

                    <div>
                        <label for="lmp" class="mb-2 block text-sm font-semibold text-slate-700">
                            LMP
                        </label>
                        <input
                            id="lmp"
                            v-model="form.lmp"
                            type="text"
                            class="field"
                            placeholder="LMP"
                        />
                    </div>

                    <div class="md:col-span-2">
                        <label for="surgical_history" class="mb-2 block text-sm font-semibold text-slate-700">
                            Surgical History / Previous Obstetric History
                        </label>
                        <textarea
                            id="surgical_history"
                            v-model="form.surgical_history"
                            class="field min-h-28"
                            placeholder="Surgical history / Previous obstetric history"
                        />
                    </div>

                    <div class="md:col-span-2">
                        <label for="allergy" class="mb-2 block text-sm font-semibold text-slate-700">
                            Medical / Drug History / Allergy
                        </label>
                        <textarea
                            id="allergy"
                            v-model="form.allergy"
                            class="field min-h-28"
                            placeholder="Medical / Drug history / Allergy"
                        />
                    </div>

                    <div class="md:col-span-2">
                        <label for="complaint" class="mb-2 block text-sm font-semibold text-slate-700">
                            Presenting Complaint
                        </label>
                        <textarea
                            id="complaint"
                            v-model="form.presenting_complaint"
                            class="field min-h-28"
                            placeholder="Presenting complaint"
                        />
                    </div>
                </div>
            </section>

            <!-- Menstrual History -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="bg-deep-sea px-5 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">
                        Menstrual History
                    </h3>
                </div>

                <div class="grid gap-5 p-5 md:grid-cols-2">
                    <div>
                        <label for="menarche" class="mb-2 block text-sm font-semibold text-slate-700">
                            Menarche
                        </label>
                        <input
                            id="menarche"
                            v-model="form.menarche"
                            type="text"
                            class="field"
                            placeholder="Menarche"
                        />
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Cycle
                        </label>
                        <div class="rounded-xl border border-slate-300 bg-white px-4 py-3">
                            <div class="flex flex-wrap gap-4">
                                <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    <input
                                        v-model="form.cycle"
                                        type="radio"
                                        value="Regular"
                                        class="h-4 w-4"
                                    />
                                    <span>Regular</span>
                                </label>

                                <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    <input
                                        v-model="form.cycle"
                                        type="radio"
                                        value="Irregular"
                                        class="h-4 w-4"
                                    />
                                    <span>Irregular</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="cycle-length" class="mb-2 block text-sm font-semibold text-slate-700">
                            Cycle Length
                        </label>
                        <input
                            id="cycle-length"
                            v-model="form.cycle_length"
                            type="text"
                            class="field"
                            placeholder="Cycle length"
                        />
                    </div>

                    <div>
                        <label for="duration" class="mb-2 block text-sm font-semibold text-slate-700">
                            Duration
                        </label>
                        <input
                            id="duration"
                            v-model="form.duration"
                            type="text"
                            class="field"
                            placeholder="Duration"
                        />
                    </div>

                    <div>
                        <label for="flow" class="mb-2 block text-sm font-semibold text-slate-700">
                            Flow
                        </label>
                        <input
                            id="flow"
                            v-model="form.flow"
                            type="text"
                            class="field"
                            placeholder="Flow"
                        />
                    </div>

                    <div>
                        <label for="dysmenorrhea" class="mb-2 block text-sm font-semibold text-slate-700">
                            Dysmenorrhea
                        </label>
                        <input
                            id="dysmenorrhea"
                            v-model="form.dysmenorrhea"
                            type="text"
                            class="field"
                            placeholder="Dysmenorrhea"
                        />
                    </div>

                    <div class="md:col-span-2">
                        <label for="menopause" class="mb-2 block text-sm font-semibold text-slate-700">
                            Menopause
                        </label>
                        <input
                            id="menopause"
                            v-model="form.menopause"
                            type="text"
                            class="field"
                            placeholder="Menopause"
                        />
                    </div>
                </div>
            </section>

            <!-- Gynaecology History -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="bg-deep-sea px-5 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">
                        Gynaecology History
                    </h3>
                </div>

                <div class="grid gap-5 p-5 md:grid-cols-2">
                    <div>
                        <label for="contraception" class="mb-2 block text-sm font-semibold text-slate-700">
                            Contraception
                        </label>
                        <input
                            id="contraception"
                            v-model="form.contraception"
                            type="text"
                            class="field"
                            placeholder="Contraception"
                        />
                    </div>

                    <div>
                        <label for="pap-smear" class="mb-2 block text-sm font-semibold text-slate-700">
                            Pap Smear
                        </label>
                        <input
                            id="pap-smear"
                            v-model="form.pap_smear"
                            type="text"
                            class="field"
                            placeholder="Pap Smear"
                        />
                    </div>
                </div>
            </section>

            <!-- Family History -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="bg-deep-sea px-5 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">
                        Family History
                    </h3>
                </div>

                <div class="grid gap-5 p-5 md:grid-cols-3">
                    <div>
                        <label for="fm-fibroid" class="mb-2 block text-sm font-semibold text-slate-700">
                            Fibroid
                        </label>
                        <input
                            id="fm-fibroid"
                            v-model="form.fm_fibroid"
                            type="text"
                            class="field"
                            placeholder="Fibroid"
                        />
                    </div>

                    <div>
                        <label for="fm-malignancy" class="mb-2 block text-sm font-semibold text-slate-700">
                            Malignancy
                        </label>
                        <input
                            id="fm-malignancy"
                            v-model="form.fm_malignancy"
                            type="text"
                            class="field"
                            placeholder="Malignancy"
                        />
                    </div>

                    <div>
                        <label for="fm-menopause" class="mb-2 block text-sm font-semibold text-slate-700">
                            Menopause
                        </label>
                        <input
                            id="fm-menopause"
                            v-model="form.fm_menopause"
                            type="text"
                            class="field"
                            placeholder="Menopause"
                        />
                    </div>
                </div>
            </section>

            <!-- Examination -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="bg-deep-sea px-5 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">
                        Examination
                    </h3>
                </div>

                <div class="grid gap-5 p-5 sm:grid-cols-2 xl:grid-cols-3">
                    <div v-for="field in examinationInputFields" :key="field.key">
                        <label :for="field.key" class="mb-2 block text-sm font-semibold text-slate-700">
                            {{ field.label }}
                        </label>
                        <input
                            :id="field.key"
                            v-model="form[field.key]"
                            type="text"
                            class="field"
                            :placeholder="field.label"
                        />
                    </div>

                    <div class="sm:col-span-2 xl:col-span-3">
                        <label for="ae" class="mb-2 block text-sm font-semibold text-slate-700">
                            Abdominal Examination
                        </label>
                        <textarea
                            id="ae"
                            v-model="form.abdominal_examination"
                            class="field min-h-28"
                            placeholder="Abdominal Examination"
                        />
                    </div>

                    <div class="sm:col-span-2 xl:col-span-3">
                        <label for="psve" class="mb-2 block text-sm font-semibold text-slate-700">
                            Per Speculum / Vaginal Examination
                        </label>
                        <textarea
                            id="psve"
                            v-model="form.vaginal_examination"
                            class="field min-h-28"
                            placeholder="Per Speculum / Vaginal Examination"
                        />
                    </div>
                </div>
            </section>

            <!-- Screening Investigation -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="bg-deep-sea px-5 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">
                        Screening Investigation
                    </h3>
                </div>

                <div class="grid gap-5 p-5 sm:grid-cols-2 xl:grid-cols-3">
                    <div v-for="field in screeningInputFields" :key="field.key">
                        <label :for="field.key" class="mb-2 block text-sm font-semibold text-slate-700">
                            {{ field.label }}
                        </label>
                        <input
                            :id="field.key"
                            v-model="form[field.key]"
                            type="text"
                            class="field"
                            :placeholder="field.label"
                        />
                    </div>
                </div>
            </section>

            <!-- Clinical Impression / Plan -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                <div class="bg-deep-sea px-5 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-white">
                        Clinical Impression / Plan
                    </h3>
                </div>

                <div class="grid gap-5 p-5 md:grid-cols-2">
                    <div>
                        <label for="ultrasound" class="mb-2 block text-sm font-semibold text-slate-700">
                            Ultrasound
                        </label>
                        <textarea
                            id="ultrasound"
                            v-model="form.ultrasound"
                            class="field min-h-28"
                            placeholder="Ultrasound"
                        />
                    </div>

                    <div>
                        <label for="diagnosis" class="mb-2 block text-sm font-semibold text-slate-700">
                            Diagnosis
                        </label>
                        <textarea
                            id="diagnosis"
                            v-model="form.diagnosis"
                            class="field min-h-28"
                            placeholder="Diagnosis"
                        />
                    </div>

                    <div class="md:col-span-2">
                        <label for="tp" class="mb-2 block text-sm font-semibold text-slate-700">
                            Treatment Plan
                        </label>
                        <textarea
                            id="tp"
                            v-model="form.treatment_plan"
                            class="field min-h-32"
                            placeholder="Treatment Plan"
                        />
                    </div>
                </div>
            </section>

            <footer class="flex justify-end pt-2">
                <button
                    type="submit"
                    class="inline-flex h-11 items-center justify-center rounded-xl bg-deep-sea px-6 text-sm font-medium text-white shadow-sm transition hover:opacity-95 hover:shadow-md disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Save Consultation
                </button>
            </footer>
        </form>
    </div>
</template>

<script setup lang="ts">
import type { Consultation } from '@/types/consultation';
import axios from 'axios';
import { ref } from 'vue';

const props = defineProps<{
    appointment_id: number;
}>();

const emits = defineEmits(['refresh'])

type ConsultationForm = Omit<Consultation, 'id'>;

const form = ref<ConsultationForm>({
    appointment_id: props.appointment_id,
    gravida_parity: '',
    lmp: '',
    surgical_history: '',
    allergy: '',
    menarche: '',
    cycle: 'Regular',
    cycle_length: '',
    duration: '',
    flow: '',
    dysmenorrhea: '',
    menopause: '',
    contraception: '',
    pap_smear: '',
    fm_fibroid: '',
    fm_malignancy: '',
    fm_menopause: '',
    presenting_complaint: '',
    weight: 0,
    height: 0,
    bmi: 0,
    blood_pressure: 0,
    pulse: 0,
    blood_glucose: 0,
    dental_care: '',
    breast: '',
    thyroid_examination: '',
    cardiovascular_system: '',
    respiratory_system: '',
    cns: '',
    abdominal_examination: '',
    vaginal_examination: '',
    blood_group: '',
    hb: '',
    vdrl: '',
    hiv: '',
    hepatitis: '',
    others: '',
    ultrasound: '',
    diagnosis: '',
    treatment_plan: '',
});

const examinationInputFields: {
    key:
        | 'weight'
        | 'height'
        | 'bmi'
        | 'blood_pressure'
        | 'pulse'
        | 'blood_glucose'
        | 'dental_care'
        | 'breast'
        | 'thyroid_examination'
        | 'cardiovascular_system'
        | 'respiratory_system'
        | 'cns';
    label: string;
}[] = [
    { key: 'weight', label: 'Weight' },
    { key: 'height', label: 'Height' },
    { key: 'bmi', label: 'BMI' },
    { key: 'blood_pressure', label: 'Blood Pressure' },
    { key: 'pulse', label: 'Pulse' },
    { key: 'blood_glucose', label: 'Blood Glucose' },
    { key: 'dental_care', label: 'Dental Care' },
    { key: 'breast', label: 'Breast' },
    { key: 'thyroid_examination', label: 'Thyroid Examination' },
    { key: 'cardiovascular_system', label: 'Cardiovascular System' },
    { key: 'respiratory_system', label: 'Respiratory System' },
    { key: 'cns', label: 'CNS' },
];

const screeningInputFields: {
    key: 'blood_group' | 'hb' | 'vdrl' | 'hiv' | 'hepatitis' | 'others';
    label: string;
}[] = [
    { key: 'blood_group', label: 'Blood Group' },
    { key: 'hb', label: 'Hb' },
    { key: 'vdrl', label: 'VDRL / TPHA' },
    { key: 'hiv', label: 'HIV' },
    { key: 'hepatitis', label: 'Hepatitis B / C' },
    { key: 'others', label: 'Others' },
];

const handleSubmit = async () => {
    await axios.post('/api/v1/consultations', form.value);
    emits('refresh')
};
</script>

<style scoped>
.field {
    width: 100%;
    border-radius: 0.75rem;
    border: 1px solid rgb(203 213 225);
    background: white;
    padding: 0.625rem 0.875rem;
    font-size: 0.875rem;
    color: rgb(15 23 42);
    outline: none;
    transition: 150ms ease;
}

.field::placeholder {
    color: rgb(148 163 184);
}

.field:focus {
    border-color: rgb(15 23 42);
    box-shadow: 0 0 0 4px rgb(226 232 240);
}
</style>