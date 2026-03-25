<template>
    <div class="space-y-6">
        <header
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                Patient Documents
            </p>
            <h1 class="text-2xl font-bold text-slate-900">
                Medical Certificates
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                View all medical certificates issued for this patient.
            </p>
        </header>

        <div
            v-if="medical_certificates.length === 0"
            class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm"
        >
            <h4 class="text-base font-semibold text-slate-800">
                No medical certificates available
            </h4>
            <p class="mt-2 text-sm text-slate-500">
                This patient does not have any medical certificates yet.
            </p>
        </div>

        <div
            v-else
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    Certificate History
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    A list of issued medical certificates with export access.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Appointment Reference
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Date
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Time
                            </th>
                            <th class="px-6 py-4 text-right font-semibold text-slate-700">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        <tr
                            v-for="mc in medical_certificates"
                            :key="mc?.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ mc?.appointment.reference ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ mc?.appointment.date ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ mc?.appointment.start_time ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a
                                    :href="`/api/v1/medical_certificates/${mc?.id}/export`"
                                    target="_blank"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-deep-sea transition hover:bg-slate-50"
                                >
                                    Export
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { onMounted, ref } from 'vue';

interface MedicalCertificateItem {
    id: number;
    appointment: {
        reference: string;
        date: string;
        start_time: string;
    };
}

const props = defineProps<{
    id: number;
}>();

const medical_certificates = ref<MedicalCertificateItem[]>([]);

const load = async () => {
    medical_certificates.value = (
        await axios.get(`/api/v1/patients/${props.id}/medical_certificates`)
    ).data;
};

onMounted(load);
</script>