<script setup lang="ts">
import { provide, ref, watch } from 'vue';

import PatientCreationForm from '@/components/patients/PatientCreationForm.vue';
import PatientTable from '@/components/patients/PatientTable.vue';
import { Button } from '@/components/ui/button';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';

defineOptions({
    layout: MeditrackLayout
})

const patientTable = ref<any | null>(null);
const searchString = ref<string>('');

provide('PatientSearchString', searchString)

const refresh = () => {
    if (patientTable.value) {
        patientTable.value.refresh()
    }
}

provide('RefreshPatientTable', refresh);

const open_creation_form = ref<string>('');

provide('ModalState', open_creation_form);

</script>

<template>
    <div class="size-full space-y-8 overflow-scroll">
        <header class="flex justify-between">
            <h1 class="text-xl font-semibold">Patients</h1>
            <input type="text" name="search-bar" v-model="searchString" class="ml-auto border border-gray-400" />
            <Button size="sm" @click="open_creation_form = 'add-patient'">New Patient</Button>
        </header>

        <PatientTable ref="patientTable" />

        <PatientCreationForm />
    </div>
</template>