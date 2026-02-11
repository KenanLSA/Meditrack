<template>
    <div class="size-full max-w-full [&_h5]:text-mirage [&_h5]:text-sm [&_h5]:font-semibold flex flex-col gap-6">
        <h4 class="font-semibold text-lg">Patient Details</h4>
        <div class="flex *:w-1/2 *:h-full *:flex *:flex-col *:gap-4">
            <div>
                <div>
                    <h5>First Name</h5>
                    <span>{{ patient?.first_name }}</span>
                </div>
                <div>
                    <h5>Last Name</h5>
                    <span>{{ patient?.last_name }}</span>
                </div>
                <div>
                    <h5>Gender</h5>
                    <span>{{ patient?.gender }}</span>
                </div>
                <div>
                    <h5>Nationality</h5>
                    <span>{{ patient?.nationality }}</span>
                </div>
                <div>
                    <h5>Age</h5>
                    <span>{{ patient?.age ?? '-' }}</span>
                </div>
            </div>

            <div>
                <div>
                    <h5>NIC</h5>
                    <span>{{ patient?.nic ?? '-' }}</span>
                </div>
                <div>
                    <h5>Phone Number</h5>
                    <span>{{ patient?.phone }}</span>
                </div>
                <div>
                    <h5>Email</h5>
                    <span>{{ patient?.email ?? '-' }}</span>
                </div>
                <div>
                    <h5>Address</h5>
                    <span>{{ patient?.address ?? '-' }}</span>
                </div>
                <div>
                    <h5>Remarks</h5>
                    <span>{{ patient?.remarks ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

</template>

<script setup lang="ts">
import { Patient } from '@/pages/patients/types';

defineProps<{
    patient: Patient;
}>()
</script>