<template>
    <div class="space-y-6">
        <header
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                Patient Documents
            </p>
            <h1 class="text-2xl font-bold text-slate-900">
                Prescriptions
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                View all prescriptions issued for this patient.
            </p>
        </header>

        <!-- EMPTY STATE -->
        <div
            v-if="prescriptions.length === 0"
            class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm"
        >
            <h4 class="text-base font-semibold text-slate-800">
                No prescriptions available
            </h4>
            <p class="mt-2 text-sm text-slate-500">
                This patient does not have any prescriptions yet.
            </p>
        </div>

        <!-- TABLE -->
        <div
            v-else
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    Prescription History
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    A list of prescriptions with associated appointments.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Reference
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Date
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Doctor
                            </th>
                            <th class="px-6 py-4 text-right font-semibold text-slate-700">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        <tr
                            v-for="pres in prescriptions"
                            :key="pres.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ pres?.appointment?.reference ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ pres?.appointment?.date ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ pres?.appointment?.owner?.name ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a
                                    :href="`/api/v1/prescriptions/${pres.id}/export`"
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

interface PrescriptionItem {
    id: number;
    appointment: {
        reference: string;
        date: string;
        owner?: {
            name: string;
        };
    };
}

const props = defineProps<{
    id: number;
}>();

const prescriptions = ref<PrescriptionItem[]>([]);

const load = async () => {
    prescriptions.value = (
        await axios.get(`/api/v1/patients/${props.id}/prescriptions`)
    ).data;
};

onMounted(load);
</script>