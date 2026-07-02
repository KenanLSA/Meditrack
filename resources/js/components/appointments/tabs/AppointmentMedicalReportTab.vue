<template>
    <div class="size-full overflow-y-auto bg-slate-50 p-6 md:p-8">
        <div class="mx-auto max-w-6xl space-y-6">
            <header
                class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                        Clinical Document
                    </p>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Medical Report
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Review or generate the patient’s complete medical report.
                    </p>
                </div>

                <button v-if="report && isEditableWithin15Days() && !isSecretary()" @click.prevent="handleOpenEdit"
                    class=" ml-auto inline-flex *:text-gray-600 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <Pen :size="16" />
                    <span>Edit</span>
                </button>

                <a v-if="report && !edit" :href="`/api/v1/medical_reports/${report.id}/export`" target="_blank"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-deep-sea px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <PrinterIcon :size="16" />
                    <span>Print Report</span>
                </a>
            </header>

            <p v-if="isSecretary() && !report" class="text-red-600 flex items-center gap-2 px-4">
                <ShieldXIcon />
                You do not have the required permissions to do a medical report.
            </p>

            <form v-else-if="!report || edit" @submit.prevent="handleSubmit" method="post"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="consultation_for" class="mb-2 block text-sm font-semibold text-slate-700">
                            Consultation For
                        </label>
                        <textarea id="consultation_for" v-model="form.consultation_for"
                            placeholder="Enter consultation purpose"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <div>
                        <label for="medical_history" class="mb-2 block text-sm font-semibold text-slate-700">
                            Medical History
                        </label>
                        <textarea id="medical_history" v-model="form.medical_history"
                            placeholder="Enter medical history"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <div>
                        <label for="examination" class="mb-2 block text-sm font-semibold text-slate-700">
                            Examination
                        </label>
                        <textarea id="examination" v-model="form.examination" placeholder="Enter examination details"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <div>
                        <label for="investigations" class="mb-2 block text-sm font-semibold text-slate-700">
                            Investigations
                        </label>
                        <textarea id="investigations" v-model="form.investigations" placeholder="Enter investigations"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <div>
                        <label for="ultrasound" class="mb-2 block text-sm font-semibold text-slate-700">
                            Ultrasound
                        </label>
                        <textarea id="ultrasound" v-model="form.ultrasound" placeholder="Enter ultrasound details"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <div>
                        <label for="diagnosis" class="mb-2 block text-sm font-semibold text-slate-700">
                            Diagnosis
                        </label>
                        <textarea id="diagnosis" v-model="form.diagnosis" placeholder="Enter diagnosis"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <div>
                        <label for="prescription" class="mb-2 block text-sm font-semibold text-slate-700">
                            Prescription
                        </label>
                        <textarea id="prescription" v-model="form.prescription" placeholder="Enter prescription"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <div>
                        <label for="plan" class="mb-2 block text-sm font-semibold text-slate-700">
                            Plan
                        </label>
                        <textarea id="plan" v-model="form.plan" placeholder="Enter treatment plan"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>
                </div>

                <footer class="mt-6 flex justify-end gap-2">
                    <Button @click.prevent="edit = false" variant="outline" type="button" size="sm"
                        class="rounded-xl px-5 py-2 font-medium">
                        Cancel
                    </Button>
                    <Button type="submit" size="sm" class="rounded-xl px-5 py-2 font-medium">
                        Save Report
                    </Button>
                </footer>
            </form>

            <div v-else class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Report Details
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Official clinical summary for this appointment.
                    </p>
                </div>

                <div class="grid gap-4 p-6 md:grid-cols-4">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Patient
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ report.patient_name }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            NIC
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ report.nic ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Age
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ report.age ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Date
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ report.date }}
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 border-t border-slate-200 p-6 md:grid-cols-2">
                    <section class="rounded-2xl border border-slate-200 md:col-span-2">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Consultation For
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ report.consultation_for || '-' }}
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Medical History
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ report.medical_history || '-' }}
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Examination
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ report.examination || '-' }}
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Investigations
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ report.investigations || '-' }}
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Ultrasound
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ report.ultrasound || '-' }}
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Diagnosis
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ report.diagnosis || '-' }}
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Prescription
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ report.prescription || '-' }}
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200 md:col-span-2">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Plan
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ report.plan || '-' }}
                            </p>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { Appointment } from '@/types/appointments';
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import { PrinterIcon, Pen, ShieldXIcon } from 'lucide-vue-next';
import usePermission from '@/composables/usePermission';

const { isSecretary } = usePermission()

interface MedicalReport {
    id: number;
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

const edit = ref<boolean>(false);

type MedicalReportForm = Omit<
    MedicalReport,
    'id' | 'patient_name' | 'nic' | 'age' | 'date'
>;

const report = ref<MedicalReport | null>(null);

const handleOpenEdit = () => {
    if (!report.value) return;

    edit.value = true;
    form.consultation_for = report.value.consultation_for
    form.medical_history = report.value.medical_history
    form.examination = report.value.examination
    form.investigations = report.value.investigations
    form.ultrasound = report.value.ultrasound
    form.diagnosis = report.value.diagnosis
    form.prescription = report.value.prescription
    form.plan = report.value.plan
}

const isEditableWithin15Days = () => {
    if (!props.appointment?.date) return false;

    const appointmentDate = new Date(props.appointment.date);
    const today = new Date();

    const diffTime = today.getTime() - appointmentDate.getTime();
    const diffDays = diffTime / (1000 * 60 * 60 * 24);

    return diffDays <= 15;
};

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
    if (edit.value && report.value) {
        await axios.put(`/api/v1/medical_reports/${report.value.id}`, form)
        edit.value = false
    } else {
        await axios.post(
            `/api/v1/medical_reports/${props.appointment.id}/store`,
            form,
        );
    }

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