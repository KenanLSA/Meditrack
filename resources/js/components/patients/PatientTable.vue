<script setup lang="ts">
import { Patient } from '@/pages/patients/types';
import axios from 'axios';
import { inject, onMounted, provide, reactive, Ref, ref, watch, watchEffect } from 'vue';
import { Button } from '../ui/button';
import PatientDetailView from './PatientDetailView.vue';
import PatientEditForm from './PatientEditForm.vue';

const search = inject<Ref<string>>('PatientSearchString')

const patients = ref<any[]>([]);

const page_meta = reactive({
    current_page: 1,
    last_page: null
});

const refresh = async () => {
    const url = `/api/v1/patients?page=${page_meta.current_page}&search=${encodeURIComponent(search!.value.trim())}`
    const { data } = await axios.get(url);
    patients.value = data.data
    page_meta.current_page = data.current_page
    page_meta.last_page = data.last_page
}

defineExpose({
    refresh
});

onMounted(refresh)

// handling opening of appropriate modal

const modalState = inject<Ref<string>>('ModalState');

const modalPatient = ref<Patient>();

const showDetail = (payload: Patient) => {
    modalPatient.value = payload;
    modalState!.value = 'detail'
}

const showEdit = (payload: Patient) => {
    modalPatient.value = payload;
    modalState!.value = 'edit';
}

// ------------------------------------

const handleDelete = async (id: number) => {
    axios.delete(`/api/v1/patients/${id}/delete`);
    refresh()
}

// handling navigation
const goToNextPage = () => {
    if (page_meta.current_page !== page_meta.last_page)
        page_meta.current_page += 1
}

const goToPrevPage = () => {
    if (page_meta.current_page !== 1)
        page_meta.current_page -= 1
}

watch(() => page_meta.current_page, refresh)

watch(() => search!.value.length, () => {
    refresh();
})

</script>

<template>
    <table
        class="w-full border-collapse [&_tr]:border-b [&_tr]:border-black/10 [&_td]:pt-4 [&_td,&_th]:pl-2 [&_td,&_th]:pb-1">
        <thead>
            <tr class="*:text-left h-12">
                <th>Reference</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Nationality</th>
                <th></th>
                <th></th>
            </tr>
            <tr class="w-auto h-8 border-none"></tr>
        </thead>
        <tbody>
            <tr v-for="patient in patients" :key="patient.id" class="*:h-8 hover:bg-gray-200/35"
                @click="showDetail(patient)">
                <td>{{ patient.reference }}</td>
                <td>{{ `${patient.first_name} ${patient.last_name}` }}</td>
                <td>{{ patient.gender }}</td>
                <td>{{ patient.phone }}</td>
                <td>{{ patient.nationality }}</td>
                <td>
                    <Button size="sm" variant="destructive" @click.stop="handleDelete(patient.id)">Delete</Button>
                </td>
                <td>
                    <Button size="sm" variant="default" @click.stop="showEdit(patient)">Edit</Button>
                </td>
            </tr>
        </tbody>
        <tfoot>
            <Button :disabled="page_meta.current_page === 1" @click="goToPrevPage">
                Prev
            </Button>
            <Button :disabled="page_meta.current_page === page_meta.last_page" @click="goToNextPage">
                Next
            </Button>
        </tfoot>
    </table>
    <PatientDetailView :patient="modalPatient!" />
    <PatientEditForm v-if="modalPatient" :patient="modalPatient" />
</template>
