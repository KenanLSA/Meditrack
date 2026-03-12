<script setup lang="ts">
import { X } from 'lucide-vue-next';
import AppointmentInvoiceTab from '@/components/appointments/tabs/AppointmentInvoiceTab.vue';
import { Button } from '@/components/ui/button';
import Overlay from '@/shared/Overlay.vue';
import type { Appointment } from '@/types/appointments';

defineProps<{
    open: boolean;
    appointment: Appointment;
}>();

defineEmits(['close']);
</script>

<template>
    <Overlay :open="open" @close="$emit('close')">
        <div class="flex size-full items-center justify-center">
            <div
                @click.stop
                class="aspect-3/2 w-[55%] overflow-hidden rounded-xl bg-white *:px-8"
            >
                <header
                    class="flex items-center justify-between bg-deep-sea py-4 text-white"
                >
                    <h1 class="font-bold">
                        {{ appointment.reference }} -
                        {{ appointment.patient_name }}
                    </h1>
                    <Button variant="destructive" @click="$emit('close')">
                        <X />
                    </Button>
                </header>
                <div class="py-4">
                    <AppointmentInvoiceTab :appointment="appointment" />
                </div>
            </div>
        </div>
    </Overlay>
</template>

<style scoped></style>
