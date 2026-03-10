<template>
    <header class="mb-8 flex items-center justify-between">
        <h1 class="text-lg font-semibold">Appointment Details</h1>
        <Button variant="destructive" size="icon-sm" @click="$emit('close')">
            <X />
        </Button>
    </header>

    <div
        class="flex *:w-1/2 *:space-y-4 [&_h5]:text-sm [&_h5]:font-semibold [&_p]:text-base"
    >
        <div>
            <div>
                <h5>Patient</h5>
                <p>{{ appointment?.patient_name }}</p>
            </div>

            <div>
                <h5>Date</h5>
                <p>{{ appointment?.date }}</p>
            </div>

            <div>
                <h5>Time Slot</h5>
                <p>{{ appointment?.time_slot }}</p>
            </div>

            <div>
                <h5>Doctor</h5>
                <p>{{ appointment?.doctor }}</p>
            </div>
        </div>
        <div>
            <div>
                <h5>Location</h5>
                <p>{{ appointment?.location }}</p>
            </div>

            <div>
                <h5>Consultation Type</h5>
                <p>{{ appointment?.consultation_type }}</p>
            </div>

            <div>
                <h5>Status</h5>
                <p>{{ appointment?.status }}</p>
            </div>

            <div>
                <h5>Remarks</h5>
                <p>{{ appointment?.remarks ?? '-' }}</p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Appointment } from '@/types/appointments';

defineProps<{
    appointment: Appointment;
}>();
</script>
