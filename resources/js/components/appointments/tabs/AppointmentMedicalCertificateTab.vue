<template>
    <div class="size-full overflow-y-auto bg-slate-50 p-6 md:p-8">
        <div class="mx-auto max-w-5xl space-y-6">
            <header
                class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                        Clinical Document
                    </p>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Medical Certificate
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        View or generate the patient's medical certificate.
                    </p>
                </div>

                <button v-if="medical_certificate && isEditableWithin15Days() && !isSecretary()"
                    @click.prevent="openEditMode"
                    class=" ml-auto inline-flex *:text-gray-600 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <Pen :size="16" />
                    <span>Edit</span>
                </button>

                <a v-if="medical_certificate" :href="`/api/v1/medical_certificates/${medical_certificate.id}/export`"
                    target="_blank"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-deep-sea px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <PrinterIcon :size="16" />
                    <span>Print Certificate</span>
                </a>
            </header>

            <p v-if="isSecretary() && !medical_certificate" class="text-red-600 flex items-center gap-2 px-4">
                <ShieldXIcon />
                You do not have the required permissions to do a medical certificate.
            </p>

            <form v-else-if="!medical_certificate || edit" method="post" @submit.prevent="handleSubmit"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid gap-6">
                    <div>
                        <label for="apt-mc-diagnosis" class="mb-2 block text-sm font-semibold text-slate-700">
                            Diagnosis
                        </label>
                        <textarea id="apt-mc-diagnosis" placeholder="Enter diagnosis details" v-model="form.diagnosis"
                            ref="diagnosisTextArea"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <div>
                        <label for="apt-mc-recommendations" class="mb-2 block text-sm font-semibold text-slate-700">
                            Doctor Recommendations
                        </label>
                        <textarea id="apt-mc-recommendations" placeholder="Enter doctor recommendations"
                            v-model="form.recommendations"
                            class="min-h-28 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200" />
                    </div>

                    <footer class="flex justify-end">
                        <Button size="sm" type="submit" class="rounded-xl px-5 py-2 font-medium">
                            Save Certificate
                        </Button>
                    </footer>
                </div>
            </form>

            <div v-else class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Certificate Details
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Official medical record issued for this appointment.
                    </p>
                </div>

                <div class="grid gap-4 p-6 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Patient
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ medical_certificate.patient_name }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            NIC
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ medical_certificate.patient_nic ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Appointment Date
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ medical_certificate.appointment_date }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Issued On
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ medical_certificate.created_at ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 border-t border-slate-200 p-6">
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Diagnosis
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ medical_certificate.diagnosis }}
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Doctor Recommendations
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ medical_certificate.recommendations }}
                            </p>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { PrinterIcon, Pen, ShieldXIcon } from 'lucide-vue-next';
import { onMounted, reactive, ref } from 'vue';

import Button from '@/components/ui/button/Button.vue';
import type { Appointment } from '@/types/appointments';
import usePermission from '@/composables/usePermission';

const { isSecretary } = usePermission();

const props = defineProps<{
    appointment: Appointment;
}>();

const edit = ref<boolean>(false);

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

const openEditMode = () => {
    if (!medical_certificate.value) return;

    edit.value = true;
    form.diagnosis = medical_certificate.value.diagnosis
    form.recommendations = medical_certificate.value.recommendations
}

const isEditableWithin15Days = () => {
    if (!props.appointment?.date) return false;

    const appointmentDate = new Date(props.appointment.date);
    const today = new Date();

    const diffTime = today.getTime() - appointmentDate.getTime();
    const diffDays = diffTime / (1000 * 60 * 60 * 24);

    return diffDays <= 15;
};

const handleSubmit = async () => {
    if (edit.value) {
        await axios.put(`/api/v1/medical_certificates/${medical_certificate.value?.id}`, form)
        edit.value = false;
    } else {
        await axios.post(
            `/api/v1/medical_certificates/${props.appointment.id}/store`,
            form,
        );
    }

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
        console.error('Medical Certificate for this appointment not found...');
    }
};

onMounted(() => {
    loadMC();

    if (diagnosisTextArea.value) {
        diagnosisTextArea.value.focus();
    }
});
</script>