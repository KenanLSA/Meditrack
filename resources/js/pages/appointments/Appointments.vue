<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { onMounted, ref } from 'vue';

const appointments = ref([])
const patients = ref([])
const locations = ref<{ id: number, name: string }[]>([])
const doctors = ref([])

const form = ref({
    'patient_id': 0,
    'date': '',
    'start_time': '',
    'location_id': 1,
    'consultation_type': '',
    'assigned_to': 0,
    'remarks': ''
})

defineOptions({
    layout: MeditrackLayout
})

const refresh: () => Promise<void> = async (): Promise<void> => {
    appointments.value = (await axios.get(`/api/v1/appointments`)).data;
}

const handleCreate: () => Promise<void> = async (): Promise<void> => {
    await axios.post(`/api/v1/appointments/store`, form.value);
    refresh();
};

onMounted(async () => {
    refresh();
    patients.value = (await axios.get('/api/v1/patients?dropdown=true')).data
    locations.value = (await axios.get('/api/v1/master-data/locations')).data
    doctors.value = (await axios.get('/api/v1/users?role=Doctor')).data
})

</script>

<template>
    <div class="size-full">
        <header class="flex justify-between">
            <h1 class="text-xl font-semibold">Appointments</h1>
            <Button size="sm">New Appointment</Button>
        </header>
        {{ appointments }}
        <br>
        <form @submit.prevent="handleCreate">
            <label for="apt-patient">Patient</label>
            <select id="apt-patient" v-model="form.patient_id">
                <option v-for="pat in patients" :value="pat['id']">
                    {{ `${pat['first_name']} ${pat['last_name']}` }}
                </option>
            </select>
            {{ form.start_time }}
            <input type="time" v-model="form.start_time">
            <input type="date" v-model="form.date">
            <label for="apt-location">Location</label>
            <select id="apt-location" v-model="form.location_id">
                <option v-for="loc in locations" :value="loc.id">
                    {{ loc.name }}
                </option>
            </select>
            <label for="apt-doc">Assign To</label>
            <select id="apt-doc" v-model="form.assigned_to">
                <option v-for="doc in doctors" :value="doc['id']">
                    {{ doc['name'] }}
                </option>
            </select>
            <select v-model="form.consultation_type">
                <option value="Obstetrics">Obstetrics</option>
                <option value="Gynaecology">Gynaecology</option>
            </select>
            <textarea name="" id="" v-model="form.remarks"></textarea>
            <Button type="submit">Create</Button>
        </form>
    </div>
</template>
