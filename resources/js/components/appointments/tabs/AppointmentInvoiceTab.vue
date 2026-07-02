<template>
    <div class="size-full overflow-y-auto bg-slate-50 p-6 md:p-8">
        <div class="mx-auto max-w-5xl">
            <header
                class="mb-6 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                        Billing
                    </p>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Invoice
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Review consultation charges, tests performed, and additional services.
                    </p>
                </div>

                <button v-if="invoice && isEditableWithin15Days() && !isSecretary()" @click.prevent="handleOpenEdit"
                    class="ml-auto inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <Pen :size="16" class="text-gray-600" />
                    <span>Edit</span>
                </button>

                <a v-if="invoice && !edit" :href="`/api/v1/invoices/${invoice.id}/export`" target="_blank"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-deep-sea px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:opacity-95 hover:shadow-md">
                    <PrinterIcon :size="16" />
                    <span>Print Invoice</span>
                </a>
            </header>

            <p v-if="isSecretary() && !invoice" class="text-red-600 flex items-center gap-2 px-4">
                <ShieldXIcon />
                You do not have the required permissions to generate an invoice.
            </p>

            <InvoiceGenerationForm v-else-if="!invoice || edit" :appointment_id="appointment.id" :invoice="invoice"
                @cancel="edit = false" :consultation_type="appointment.consultation_type"
                @success="handleInvoiceSuccess" :edit="edit" />

            <div v-else class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <!-- Top summary -->
                <div
                    class="grid grid-cols-1 gap-4 border-b border-slate-200 bg-slate-50 p-6 sm:grid-cols-2 md:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Consultation Fee
                                </p>
                                <p class="mt-3 text-2xl font-bold text-slate-900 whitespace-nowrap">
                                    MUR {{ formatCurrency(invoice.consultation_fee) }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                                <Wallet2 :size="20" />
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Tests Count
                                </p>
                                <p class="mt-3 text-2xl font-bold text-slate-900 whitespace-nowrap">
                                    {{ invoice.tests?.length || 0 }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-sky-50 p-3 text-sky-600">
                                <TestTubeDiagonal :size="20" />
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Invoice Reference
                                </p>
                                <p class="mt-3 text-lg font-bold text-slate-900 break-words">
                                    {{ invoice.reference || '-' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-violet-50 p-3 text-violet-600 shrink-0">
                                <ReceiptText :size="20" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Details -->
                <div class="grid gap-6 p-6">
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Consultation Details
                            </h2>
                        </div>
                        <div class="grid gap-4 px-5 py-4 md:grid-cols-2">
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                                <span class="text-sm font-medium text-slate-600">Consultation Fee</span>
                                <span class="text-sm font-semibold text-slate-900">
                                    Rs {{ formatCurrency(invoice.consultation_fee) }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                                <span class="text-sm font-medium text-slate-600">Invoice Reference</span>
                                <span class="text-sm font-semibold text-slate-900">
                                    {{ invoice.reference || '-' }}
                                </span>
                            </div>

                            <div
                                class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3 md:col-span-2">
                                <span class="text-sm font-medium text-slate-600">Insurance Purpose</span>
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium"
                                    :class="invoice.insurance_purpose
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-100 text-gray-500'">
                                    {{ invoice.insurance_purpose ? 'Yes' : 'No' }}
                                </span>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Tests Performed
                            </h2>
                        </div>
                        <div class="px-5 py-4">
                            <div v-if="invoice.tests?.length" class="flex flex-wrap gap-2">
                                <span v-for="test in invoice.tests" :key="`INV-${test.name}-${test.id}`"
                                    class="inline-flex items-center rounded-full border border-sky-200 bg-sky-50 px-3 py-1 text-sm font-medium text-sky-700">
                                    {{ test.name }}
                                </span>
                            </div>

                            <p v-else class="text-sm text-slate-500">
                                No tests recorded.
                            </p>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Additional Services
                            </h2>
                        </div>
                        <div class="px-5 py-4">
                            <div class="rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-700">
                                {{ invoice.additional_services || 'No additional services added.' }}
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</template>

<script lang="ts" setup>
import axios from 'axios';
import { onMounted, provide, ref } from 'vue';
import { PrinterIcon, ShieldXIcon, Pen } from 'lucide-vue-next';

import type { Appointment } from '@/types/appointments';
import InvoiceGenerationForm from '../invoice/InvoiceGenerationForm.vue';

import usePermission from '@/composables/usePermission';

const { isSecretary } = usePermission()

const props = defineProps<{
    appointment: Appointment;
}>();

const invoice = ref();
provide('CurrentInvoice', invoice);

const edit = ref<boolean>(false);

const handleOpenEdit = () => {
    edit.value = true;
};

const isEditableWithin15Days = () => {
    if (!props.appointment?.date) return false;

    const appointmentDate = new Date(props.appointment.date);
    const today = new Date();

    const diffTime = today.getTime() - appointmentDate.getTime();
    const diffDays = diffTime / (1000 * 60 * 60 * 24);

    return diffDays <= 15;
};


const loadInvoice = async () => {
    invoice.value = (
        await axios.get(`/api/v1/invoices/${props.appointment.id}`)
    ).data;
};

const handleInvoiceSuccess = async () => {
    await loadInvoice();
    edit.value = false;
};

const formatCurrency = (value: number | string) => {
    const amount = Number(value || 0);
    return amount.toLocaleString('en-LK', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
};

onMounted(loadInvoice);
</script>