<template>
    <div class="size-full overflow-scroll">
        <header class="mb-8 flex items-center justify-between">
            <h1 class="text-xl font-semibold">Invoice</h1>
            <a
                v-if="invoice"
                :href="`/api/v1/invoices/${invoice.id}/export`"
                target="_blank"
                class="flex items-center gap-2 rounded-sm bg-deep-sea px-2.5 py-1.5 text-white"
            >
                <PrinterIcon :size="16" />
                <span class="text-xs">Print</span>
            </a>
        </header>

        <InvoiceGenerationForm
            v-if="!invoice"
            :appointment_id="appointment.id"
            :consultation_type="appointment.consultation_type"
            @success="loadInvoice"
        />

        <table
            v-else
            class="border border-gray-300! pb-8 text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
        >
            <tr>
                <th>Consultation Fee (Rs)</th>
            </tr>

            <tr>
                <td>{{ invoice.consultation_fee }}</td>
            </tr>

            <tr>
                <th>Tests Performed</th>
            </tr>

            <tr
                v-for="test in invoice.tests"
                :key="`INV-${test.name}-${test.id}`"
            >
                <td>{{ test.name }}</td>
            </tr>

            <tr>
                <th>Additional Services</th>
            </tr>

            <tr>
                <td>{{ invoice.additional_services ?? '-' }}</td>
            </tr>
        </table>
    </div>
</template>

<script lang="ts" setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';

import { PrinterIcon } from 'lucide-vue-next';

import type { Appointment } from '@/types/appointments';

import InvoiceGenerationForm from '../invoice/InvoiceGenerationForm.vue';

const props = defineProps<{
    appointment: Appointment;
}>();

const invoice = ref();

const loadInvoice = async () => {
    invoice.value = (
        await axios.get(`/api/v1/invoices/${props.appointment.id}`)
    ).data;
};

onMounted(loadInvoice);
</script>
