<template>
    <header class="mb-8 flex items-center justify-between">
        <h1 class="text-lg font-semibold">Appointment Details</h1>
        <Button variant="destructive" size="icon-sm" @click="$emit('close')">
            <X />
        </Button>
    </header>

    <table
        class="border border-gray-300! text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
    >
        <tr>
            <th>Reference</th>
            <th>Patient</th>
        </tr>

        <tr>
            <td>{{ appointment?.reference }}</td>
            <td>{{ appointment?.patient_name }}</td>
        </tr>

        <tr>
            <th>Date</th>
            <th>Time</th>
        </tr>

        <tr>
            <td>{{ appointment?.date }}</td>
            <td>{{ appointment?.time_slot }}</td>
        </tr>

        <tr>
            <th>Location</th>
            <th>Doctor</th>
        </tr>

        <tr>
            <td>{{ appointment?.location }}</td>
            <td>{{ appointment?.doctor }}</td>
        </tr>

        <tr>
            <th>Consultation Type</th>
            <th>Status</th>
        </tr>

        <tr>
            <td>{{ appointment?.consultation_type }}</td>
            <td>{{ appointment?.status }}</td>
        </tr>

        <tr>
            <th colspan="2">Remarks</th>
        </tr>

        <tr>
            <td colspan="2">{{ appointment?.remarks ?? '-' }}</td>
        </tr>
    </table
        class="border border-gray-300! text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
    >
</template>

<script setup lang="ts">
import type { Appointment } from '@/types/appointments';

defineProps<{
    appointment: Appointment;
}>();
</script>
