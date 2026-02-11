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

const handlesubmit = () => {
    form.post('/appointments/store');
}

defineOptions({
    layout: MeditrackLayout
})

</script>

<template>
    <!-- <h1>Appointments</h1> -->
    <Button>New Appointment</Button>
    {{ appointments }}
    <form method='post' @submit.prevent="handlesubmit" class="*:border *:border-white">
        <input type="text" v-model="form.date">
        <input type="text" v-model="form.start_time">
        <input type="text" v-model="form.end_time">

        <Button type="submit">
            Create
        </Button>
    </form>

</template>
