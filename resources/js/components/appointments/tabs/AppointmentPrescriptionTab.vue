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
                        Prescription
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Review or generate the patient’s prescribed medicines, tests, and notes.
                    </p>
                </div>

                <button v-if="prescription && isEditableWithin15Days() && !isSecretary()"
                    @click.prevent="handleOpenEdit"
                    class=" ml-auto inline-flex *:text-gray-600 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <Pen :size="16" />
                    <span>Edit</span>
                </button>

                <a v-if="prescription && !edit" :href="`/api/v1/prescriptions/${prescription.id}/export`"
                    target="_blank"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-deep-sea px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <PrinterIcon :size="16" />
                    <span>Print</span>
                </a>
            </header>

            <p v-if="isSecretary() && !prescription" class="text-red-600 flex items-center gap-2 px-4">
                <ShieldXIcon />
                You do not have the required permissions to do a prescription.
            </p>

            <div v-else-if="!prescription || edit" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <PrescriptionCreationForm :id="appointment.id" :consultation_type="appointment.consultation_type"
                    @saved="loadPrescription" :edit="edit" @cancel="edit = false" />
            </div>

            <div v-else class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Prescription Details
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Official medication and investigation summary for this appointment.
                    </p>
                </div>

                <div class="grid gap-6 p-6">
                    <!-- Diagnosis -->
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Diagnosis
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ prescription.diagnosis || '-' }}
                            </p>
                        </div>
                    </section>

                    <!-- Medicines -->
                    <section class="rounded-2xl border border-slate-200 overflow-hidden">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Prescribed Medicines
                            </h3>
                        </div>

                        <div v-if="prescription.medicines?.length" class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-50 text-left">
                                    <tr class="[&_th]:px-5 [&_th]:py-3 [&_th]:font-semibold [&_th]:text-slate-700">
                                        <th>Name</th>
                                        <th>Dosage</th>
                                        <th>Frequency</th>
                                        <th>Duration</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <tr v-for="(med, idx) in prescription.medicines" :key="`${med.name}-${idx}`"
                                        class="[&_td]:px-5 [&_td]:py-4 [&_td]:text-slate-700">
                                        <td class="font-medium text-slate-900">
                                            {{ med.name || '-' }}
                                        </td>
                                        <td>{{ med.dosage || '-' }}</td>
                                        <td>{{ med.frequency || '-' }}</td>
                                        <td>{{ med.duration || '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-else class="px-5 py-4 text-sm text-slate-500">
                            No medicines added.
                        </div>
                    </section>

                    <!-- Doctor Notes + Tests -->
                    <div class="grid gap-6 md:grid-cols-2">
                        <section class="rounded-2xl border border-slate-200">
                            <div class="border-b border-slate-200 px-5 py-4">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                    Doctor Notes
                                </h3>
                            </div>
                            <div class="px-5 py-4">
                                <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                    {{ prescription.doctor_notes || 'No doctor notes added.' }}
                                </p>
                            </div>
                        </section>

                        <section class="rounded-2xl border border-slate-200">
                            <div class="border-b border-slate-200 px-5 py-4">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                    Selected Medical Tests
                                </h3>
                            </div>
                            <div class="px-5 py-4">
                                <div v-if="prescription.tests?.length" class="flex flex-wrap gap-2">
                                    <span v-for="t in prescription.tests" :key="t.id"
                                        class="inline-flex items-center rounded-full border border-sky-200 bg-sky-50 px-3 py-1 text-sm font-medium text-sky-700">
                                        {{ t.name }}
                                    </span>
                                </div>

                                <p v-else class="text-sm text-slate-500">
                                    No medical tests selected.
                                </p>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { PrinterIcon, Pen, ShieldXIcon } from 'lucide-vue-next';
import { inject, onMounted, provide, ref } from 'vue';

import type { Appointment } from '@/types/appointments';
import PrescriptionCreationForm from '../prescription/PrescriptionCreationForm.vue';
import usePermission from '@/composables/usePermission';

const { isSecretary } = usePermission()

const props = defineProps<{
    appointment: Appointment;
}>();

const emits = defineEmits(['generated']);

const refreshScheduler = inject<() => Promise<void>>('RefreshAppointmentTable');

const isEditableWithin15Days = () => {
    if (!props.appointment?.date) return false;

    const appointmentDate = new Date(props.appointment.date);
    const today = new Date();

    const diffTime = today.getTime() - appointmentDate.getTime();
    const diffDays = diffTime / (1000 * 60 * 60 * 24);

    return diffDays <= 15;
};

const prescription = ref();
provide('CurrentPrescription', prescription)

const loadPrescription = async () => {
    prescription.value = (
        await axios.get(`/api/v1/prescriptions/${props.appointment.id}`)
    ).data;

    if (refreshScheduler) {
        refreshScheduler();
    }
};

onMounted(loadPrescription);

const edit = ref<boolean>(false);

const handleOpenEdit = () => {
    edit.value = true;
}

</script>