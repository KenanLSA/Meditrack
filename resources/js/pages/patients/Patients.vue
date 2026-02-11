<script setup lang="ts">
import axios from 'axios';
import { onMounted, provide, ref } from 'vue';

import PatientCreationForm from '@/components/patients/PatientCreationForm.vue';
import PatientTable from '@/components/patients/PatientTable.vue';
import { Button } from '@/components/ui/button';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';

defineOptions({
    layout: MeditrackLayout
})

const patients = ref();
const open_creation_form = ref<string>('');

const refresh = async () => {
    patients.value = (await axios.get('/api/v1/patients')).data;
}

onMounted(refresh)

provide('RefreshPatientTable', refresh);
provide('ModalState', open_creation_form);

</script>

<template>
    <div class="size-full">
        <header class="flex justify-between my-8">
            <h1 class="text-xl font-semibold">Patients</h1>
            <Button size="sm" @click="open_creation_form = 'add-patient'">Add New Patient</Button>
        </header>

        <PatientTable :patients="patients" />

        <PatientCreationForm />
    </div>
</template>