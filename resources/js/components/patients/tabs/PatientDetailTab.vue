<template>
    <div class="size-full overflow-y-auto bg-slate-50 p-6 md:p-8">
        <div class="mx-auto max-w-5xl space-y-6">
            <!-- Header -->
            <header
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
            >
                <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                    Patient Profile
                </p>
                <h1 class="text-2xl font-bold text-slate-900">
                    Patient Details
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    View personal and contact information of the patient.
                </p>
            </header>

            <!-- Main Card -->
            <div
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            >
                <!-- Basic Info -->
                <div class="grid gap-4 border-b border-slate-200 p-6 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            First Name
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ patient?.first_name ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Last Name
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ patient?.last_name ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            NIC
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ patient?.nic ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Phone Number
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ patient?.phone ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Gender
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ patient?.gender ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Nationality
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ patient?.nationality ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Age
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ patient?.age ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Email
                        </p>
                        <p class="mt-2 text-base font-semibold text-slate-900">
                            {{ patient?.email ?? '-' }}
                        </p>
                    </div>
                </div>

                <!-- Address -->
                <div class="border-b border-slate-200 p-6">
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Address
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ patient?.address ?? '-' }}
                            </p>
                        </div>
                    </section>
                </div>

                <!-- Remarks -->
                <div class="p-6">
                    <section class="rounded-2xl border border-slate-200">
                        <div class="border-b border-slate-200 px-5 py-4">
                            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                                Remarks
                            </h3>
                        </div>
                        <div class="px-5 py-4">
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">
                                {{ patient?.remarks ?? '-' }}
                            </p>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { Patient } from '@/pages/patients/types';

defineProps<{
    patient: Patient;
}>();
</script>