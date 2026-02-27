<template>
    <div class="size-full h-screen space-y-8" id="planner">
        <h1 class="text-xl font-semibold">Appointments Planner</h1>

        <div class="flex gap-2">
            <Button class="h-8" type="button" @click.prevent="setToday" :disabled="currentDate === today">Today</Button>
            <input type="date" v-model="currentDate">

        </div>

        <AppointmentScheduler :date="currentDate" />
    </div>
</template>

<script setup lang="ts">
import AppointmentScheduler from '@/components/appointments/planner/AppointmentScheduler.vue';
import { Button } from '@/components/ui/button';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue'
import { onMounted, ref } from 'vue';

const currentDate = ref<string>('')
const today = ref('')

const setToday = () => {
    const td = new Date()
    today.value = `${td.getFullYear()}-${String(td.getMonth() + 1).padStart(2, '0')}-${String(td.getDate()).padStart(2, '0')}`
    currentDate.value = today.value
}

onMounted(() => {
    setToday()
})

defineOptions({
    layout: MeditrackLayout
})

</script>