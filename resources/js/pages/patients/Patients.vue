<script setup lang="ts">
import { provide, ref, watch } from 'vue';

import PatientCreationForm from '@/components/patients/PatientCreationForm.vue';
import PatientTable from '@/components/patients/PatientTable.vue';
import { Button } from '@/components/ui/button';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';

defineOptions({
    layout: MeditrackLayout,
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
        <div class="border border-gray-200 rounded-2xl">
            <header class="h-15 px-8 border-b border-gray-200 flex items-center justify-between">
                <h1 class="text-lg font-semibold">Patients</h1>
                <input type="text" name="search-bar" v-model="searchString"
                    class="w-60 ml-auto border border-gray-400 mr-2 placeholder:text-sm" placeholder="Search" />
                <Button size="sm" @click="open_creation_form = 'add-patient'">New Patient</Button>
            </header>

            <PatientTable ref="patientTable" />
        </div>


        <PatientCreationForm />
    </div>
</template>