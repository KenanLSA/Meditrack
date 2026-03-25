<script setup lang="ts">
import { Patient } from '@/pages/patients/types';
import axios from 'axios';
import { inject, onMounted, reactive, Ref, ref, watch } from 'vue';
import { Button } from '../ui/button';
import PatientDetailView from './PatientDetailView.vue';
import PatientEditForm from './PatientEditForm.vue';

import { Eye, Pencil, Trash2, Users } from 'lucide-vue-next';

const search = inject<Ref<string>>('PatientSearchString');

const patients = ref<any[]>([]);

const page_meta = reactive({
    current_page: 1,
    last_page: null as number | null,
    total: 0,
    from: 0,
    to: 0,
});

const refresh = async () => {
    const url = `/api/v1/patients?page=${page_meta.current_page}&search=${encodeURIComponent(
        search!.value.trim(),
    )}`;

    const { data } = await axios.get(url);

    patients.value = data.data;
    page_meta.current_page = data.current_page;
    page_meta.last_page = data.last_page;
    page_meta.from = data.from;
    page_meta.to = data.to;
    page_meta.total = data.total;
};

defineExpose({
    refresh,
});

onMounted(refresh);

// handling opening of appropriate modal
const modalState = inject<Ref<string>>('ModalState');
const modalPatient = ref<Patient>();

const showDetail = (payload: Patient) => {
    modalPatient.value = payload;
    modalState!.value = 'detail';
};

const showEdit = (payload: Patient) => {
    modalPatient.value = payload;
    modalState!.value = 'edit';
};

// delete
const handleDelete = async (id: number) => {
    await axios.delete(`/api/v1/patients/${id}/delete`);
    await refresh();
};

// pagination
const goToNextPage = () => {
    if (page_meta.current_page !== page_meta.last_page) {
        page_meta.current_page += 1;
    }
};

const goToPrevPage = () => {
    if (page_meta.current_page !== 1) {
        page_meta.current_page -= 1;
    }
};

watch(() => page_meta.current_page, refresh);

watch(
    () => search!.value,
    () => {
        page_meta.current_page = 1;
        refresh();
    },
);
</script>

<template>
    <div class="space-y-5">
        <!-- Table Card -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-6 py-5">
                <div>
                    <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                        Patient Records
                    </p>
                    <h2 class="text-xl font-bold text-slate-900">
                        Patient List
                    </h2>
                </div>

                <div
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-600"
                >
                    <Users class="h-4 w-4" />
                    <span>{{ page_meta.total }} total</span>
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-if="patients.length === 0"
                class="flex flex-col items-center justify-center px-6 py-16 text-center"
            >
                <div class="rounded-full bg-slate-100 p-4">
                    <Users class="h-6 w-6 text-slate-500" />
                </div>
                <h3 class="mt-4 text-lg font-semibold text-slate-800">
                    No patients found
                </h3>
                <p class="mt-2 max-w-md text-sm text-slate-500">
                    There are no patient records matching your current search.
                </p>
            </div>

            <!-- Table -->
            <div v-else class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="w-[180px] px-6 py-4 text-left font-semibold text-slate-700">
                                Reference
                            </th>                           
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Full Name
                            </th>
                            <th class="w-28 px-6 py-4 text-left font-semibold text-slate-700">
                                Gender
                            </th>
                            <th class="w-40 px-6 py-4 text-left font-semibold text-slate-700">
                                Phone
                            </th>
                            <th class="w-52 px-6 py-4 text-left font-semibold text-slate-700">
                                Nationality
                            </th>
                            <th class="w-40 px-6 py-4 text-right font-semibold text-slate-700">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        <tr
                            v-for="patient in patients"
                            :key="patient.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex max-w-[160px] whitespace-nowrap overflow-hidden text-ellipsis rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"
                                >
                                    {{ patient.reference }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-900">
                                    {{ `${patient.first_name} ${patient.last_name}` }}
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ patient.gender }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ patient.phone }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ patient.nationality }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <Button
                                        size="icon-sm"
                                        variant="outline"
                                        class="rounded-full border-slate-200 bg-white hover:bg-slate-50"
                                        @click="showDetail(patient)"
                                        title="View"
                                    >
                                        <Eye class="h-4 w-4 text-slate-600" />
                                    </Button>

                                    <Button
                                        size="icon-sm"
                                        variant="outline"
                                        class="rounded-full border-slate-200 bg-white hover:bg-slate-50"
                                        @click.stop="showEdit(patient)"
                                        title="Edit"
                                    >
                                        <Pencil class="h-4 w-4 text-slate-600" />
                                    </Button>

                                    <Button
                                        size="icon-sm"
                                        variant="outline"
                                        class="rounded-full border-red-200 bg-white hover:bg-red-50"
                                        @click.stop="handleDelete(patient.id)"
                                        title="Delete"
                                    >
                                        <Trash2 class="h-4 w-4 text-red-600" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer / Pagination -->
        <div
            class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white px-6 py-4 shadow-sm md:flex-row md:items-center md:justify-between"
        >
            <p class="text-sm text-slate-600 [&_span]:font-semibold [&_span]:text-slate-900">
                Showing
                <span>{{ page_meta.from || 0 }}</span>
                to
                <span>{{ page_meta.to || 0 }}</span>
                of
                <span>{{ page_meta.total }}</span>
                patients
            </p>

            <div class="flex items-center gap-2">
                <Button
                    size="sm"
                    variant="outline"
                    :disabled="page_meta.current_page === 1"
                    @click="goToPrevPage"
                    class="rounded-xl"
                >
                    Prev
                </Button>

                <div class="px-3 text-sm font-medium text-slate-700">
                    Page {{ page_meta.current_page }}<span v-if="page_meta.last_page"> / {{ page_meta.last_page }}</span>
                </div>

                <Button
                    size="sm"
                    variant="outline"
                    :disabled="page_meta.current_page === page_meta.last_page"
                    @click="goToNextPage"
                    class="rounded-xl"
                >
                    Next
                </Button>
            </div>
        </div>

        <PatientDetailView :patient="modalPatient!" />
        <PatientEditForm v-if="modalPatient" :patient="modalPatient" />
    </div>
</template>