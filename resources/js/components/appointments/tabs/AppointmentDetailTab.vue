<template>
    <div class="size-full overflow-y-auto bg-slate-50 p-6 md:p-8">
        <div class="mx-auto max-w-5xl space-y-6">
            <header
                class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between"
            >
                <div>
                    <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                        Appointment
                    </p>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Appointment Details
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        View the appointment information and current consultation status.
                    </p>
                </div>

                <Button
                    variant="destructive"
                    size="icon-sm"
                    class="shrink-0 rounded-xl"
                    @click="$emit('close')"
                >
                    <X />
                </Button>
            </header>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Appointment Summary
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        General information for the selected appointment.
                    </p>
                </div>

                <div class="grid gap-4 p-6 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Reference
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ appointment?.reference ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Patient
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ appointment?.patient_name ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Date
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ appointment?.date ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Time
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ appointment?.time_slot ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Location
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ appointment?.location ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Doctor
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ appointment?.doctor ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Consultation Type
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ appointment?.consultation_type ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Status
                        </p>
                        <span
                            class="mt-2 inline-flex w-fit rounded-full px-3 py-1 text-sm font-medium"
                            :class="statusClass(appointment?.status)"
                        >
                            {{ appointment?.status ?? '-' }}
                        </span>
                    </div>
                </div>

                <div class="border-t border-slate-200 p-6">
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Remarks
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ appointment?.remarks ?? '-' }}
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
import type { Appointment } from '@/types/appointments';
import { X } from 'lucide-vue-next';

defineEmits(['close']);

const props = defineProps<{
    appointment: Appointment;
}>();

const statusClass = (status?: string) => {
    switch ((status || '').toLowerCase()) {
        case 'completed':
            return 'bg-emerald-50 text-emerald-700 border border-emerald-200';
        case 'pending':
            return 'bg-amber-50 text-amber-700 border border-amber-200';
        case 'cancelled':
            return 'bg-rose-50 text-rose-700 border border-rose-200';
        default:
            return 'bg-slate-100 text-slate-700 border border-slate-200';
    }
};
</script>