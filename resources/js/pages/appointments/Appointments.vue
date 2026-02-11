<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({
    appointments: Array,
})

const form = useForm({
    'date': '',
    'start_time': '',
    'end_time': ''
})

defineOptions({
    layout: MeditrackLayout
})

</script>

<template>
    <div class="size-full">
        <header class="flex justify-between">
            <h1 class="text-xl font-semibold">Appointments</h1>
            <Button size="sm">New Appointment</Button>
        </header>
    </div>
</template>
