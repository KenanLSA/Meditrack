<template>
    <div class="space-y-6">
        <header class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                    Patient Documents
                </p>
                <h1 class="text-2xl font-bold text-slate-900">
                    Consultations
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Access Patient Consultation Documents.
                </p>
            </div>
        </header>

        <!-- LIST VIEW -->
        <div class="space-y-6">
            <div v-if="consultations.length === 0"
                class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm">
                <h4 class="text-base font-semibold text-slate-800">
                    No Consultation available
                </h4>
                <p class="mt-2 text-sm text-slate-500">
                    This patient does not have any consultation yet.
                </p>
            </div>

            <div v-else class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Consultation List
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Uploaded files available for download.
                    </p>
                </div>

                <div class="divide-y divide-slate-200">
                    <div v-for="consultation in consultations" :key="consultation.appointment_id"
                        class="flex flex-col gap-3 px-6 py-4 md:flex-row md:items-center md:justify-between">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">
                                {{ consultation.appointment_reference || '-' }}
                            </p>
                            <p class="mt-1 truncate text-sm text-slate-500">

                            </p>
                        </div>

                        <a :href="`/api/v1/consultations/${consultation.consultation_id}/export`" target="_blank"
                            class="inline-flex shrink-0 items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-deep-sea transition hover:bg-slate-50">
                            Download
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { onMounted, ref } from 'vue';

const props = defineProps<{
    patientId: number
}>()

const consultations = ref<{
    appointment_id: number,
    appointment_reference: string,
    consultation_id: number
}[]>([])

onMounted(async () => {
    consultations.value = (await axios.get(`/api/v1/consultations/for_patient/${props.patientId}`)).data
    console.log(consultations.value)
})
</script>