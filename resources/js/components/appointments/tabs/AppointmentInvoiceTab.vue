<template>
    <header class="flex items-center justify-between mb-8">
        <h1 class="font-semibold text-xl">Invoice</h1>

        <Button v-if="!invoice" size="sm" @click="generate = true">
            Generate
        </Button>
    </header>

    <InvoiceGenerationForm v-if="generate" :appointment_id="appointment.id"
        :consultation_type="appointment.consultation_type" @success="handleGenerationSuccess" />

    <template v-else>
        <div v-if="invoice" class="[&_h2]:text-sm [&_h2]:font-semibold space-y-8">
            <div>
                <h2>Consultation Fee</h2>
                <p>{{ invoice.consultation_fee }}</p>
            </div>
            <div>
                <h2>Tests Performed</h2>
                <ul class=" grid grid-cols-3 auto-rows-auto list-disc pl-8">
                    <li v-for="test in invoice.tests" :key="`INV-${test.name}-${test.id}`">
                        {{ test.name }}
                    </li>
                </ul>
            </div>
            <div>
                <h2>Additional Services</h2>
                <p>{{ invoice.additional_services ?? '-' }}</p>
            </div>
            <a :href="`/api/v1/invoices/${invoice.id}/export`" download>Export</a>
        </div>
        <p v-else>
            No Invoice
        </p>
    </template>


</template>

<script lang="ts" setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';

import { Button } from '@/components/ui/button';
import type { Appointment } from '@/types/appointments';

import InvoiceGenerationForm from '../invoice/InvoiceGenerationForm.vue';

const props = defineProps<{
    appointment: Appointment
}>()

const invoice = ref()
const generate = ref<boolean>(false)

const loadInvoice = async () => {
    invoice.value = (await axios.get(`/api/v1/invoices/${props.appointment.id}`)).data
}

const handleGenerationSuccess = () => {
    generate.value = false
    loadInvoice()
}

onMounted(loadInvoice)

</script>
