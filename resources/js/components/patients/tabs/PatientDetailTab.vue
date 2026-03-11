<template>
    <div
        class="flex size-full max-w-full flex-col gap-6 [&_h5]:text-sm [&_h5]:font-semibold [&_h5]:text-mirage"
    >
        <h4 class="text-lg font-semibold">Patient Details</h4>
        <table
            class="border border-gray-300! text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
        >
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
            </tr>
            <tr>
                <td>{{ patient?.first_name }}</td>
                <td>{{ patient?.last_name }}</td>
            </tr>

            <tr>
                <th>NIC</th>
                <th>Phone Number</th>
            </tr>
            <tr>
                <td>{{ patient?.nic }}</td>
                <td>{{ patient?.phone }}</td>
            </tr>

            <tr>
                <th>Gender</th>
                <th>Nationality</th>
            </tr>
            <tr>
                <td>{{ patient?.gender }}</td>
                <td>{{ patient?.nationality }}</td>
            </tr>

            <tr>
                <th>Age</th>
                <th>Email</th>
            </tr>
            <tr>
                <td>{{ patient?.age ?? '-' }}</td>
                <td>{{ patient?.email ?? '-' }}</td>
            </tr>

            <tr>
                <th colspan="2">Address</th>
            </tr>
            <tr>
                <td colspan="2">{{ patient?.address ?? '-' }}</td>
            </tr>

            <tr>
                <th colspan="2">Remarks</th>
            </tr>
            <tr>
                <td colspan="2">{{ patient?.remarks ?? '-' }}</td>
            </tr>
        </table>
    </div>
</template>

<script setup lang="ts">
import type { Patient } from '@/pages/patients/types';

defineProps<{
    patient: Patient;
}>();
</script>
