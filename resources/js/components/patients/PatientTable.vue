<script setup lang="ts">
import { Patient } from '@/pages/patients/types';
import axios from 'axios';
import { inject, onMounted, provide, reactive, Ref, ref, watch } from 'vue';
import { Button } from '../ui/button';
import PatientDetailView from './PatientDetailView.vue';
import PatientEditForm from './PatientEditForm.vue';

import { Eye, Pencil, Trash2 } from 'lucide-vue-next';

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
    <table>
        <thead>
            <tr>
                <th class="w-6"></th>
                <th class="w-25">Reference</th>
                <th class="w-auto">Full Name</th>
                <th class="w-[8%]">Gender</th>
                <th>Phone</th>
                <th class="w-60">Nationality</th>
                <th class="w-35"></th>
                <th class="w-6"></th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="patient in patients" :key="patient.id">
                <td></td>
                <td>{{ patient.reference }}</td>
                <td>{{ `${patient.first_name} ${patient.last_name}` }}</td>
                <td>{{ patient.gender }}</td>
                <td>{{ patient.phone }}</td>
                <td>{{ patient.nationality }}</td>
                <td>
                    <div class="flex *:text-xs! gap-1 justify-end">
                        <Button size="icon-sm" @click="showDetail(patient)" class="bg-amber-500" title="View">
                            <Eye />
                        </Button>
                        <Button size="icon-sm" variant="default" @click.stop="showEdit(patient)" title="Edit">
                            <Pencil />
                        </Button>
                        <Button size="icon-sm" variant="destructive" @click.stop="handleDelete(patient.id)"
                            title="Delete">
                            <Trash2 />
                        </Button>
                    </div>

                </td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <div class="w-full h-12 flex items-center px-8 gap-2">
        <Button size="sm" :disabled="page_meta.current_page === 1" @click="goToPrevPage" class="ml-auto">
            Prev
        </Button>
        <Button size="sm" :disabled="page_meta.current_page === page_meta.last_page" @click="goToNextPage">
            Next
        </Button>
    </div>
    <PatientDetailView :patient="modalPatient!" />
    <PatientEditForm v-if="modalPatient" :patient="modalPatient" />
</template>
