<template>
    <div class="space-y-6 pb-16">
        <header
            class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between"
        >
            <div>
                <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                    Master Data
                </p>
                <h1 class="text-2xl font-bold text-slate-900">
                    Medical Tests
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage available medical tests and their applicable categories.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <label
                    for="testFilter"
                    class="text-sm font-medium text-slate-600"
                >
                    Filter
                </label>

                <select
                    id="testFilter"
                    v-model="filterTestBy"
                    class="h-10 rounded-xl border border-slate-300 bg-white px-3 text-sm text-slate-700 outline-none transition focus:border-deep-sea focus:ring-4 focus:ring-slate-200"
                >
                    <option value="All">All</option>
                    <option value="Obstetrics">Obstetrics</option>
                    <option value="Gynaecology">Gynaecology</option>
                </select>

                <Button size="sm" @click="create = true" class="rounded-xl">
                    <Plus class="mr-2 h-4 w-4" />
                    Add Test
                </Button>
            </div>
        </header>

        <div
            v-if="tests.length === 0"
            class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm"
        >
            <h3 class="text-lg font-semibold text-slate-800">
                No medical tests available
            </h3>
            <p class="mt-2 text-sm text-slate-500">
                There are no medical tests for the selected filter.
            </p>
        </div>

        <div
            v-else
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    Test List
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Available tests and their applicable categories.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Name
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Applicable To
                            </th>
                            <th class="w-32 px-6 py-4 text-right font-semibold text-slate-700">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        <tr
                            v-for="test in tests"
                            :key="test.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ test.name }}
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex rounded-full px-3 py-1 text-xs font-medium"
                                    :class="
                                        test.applicable_to === 'Obstetrics'
                                            ? 'bg-sky-50 text-sky-700'
                                            : test.applicable_to === 'Gynaecology'
                                              ? 'bg-violet-50 text-violet-700'
                                              : 'bg-slate-100 text-slate-700'
                                    "
                                >
                                    {{ test.applicable_to }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <Button
                                        size="icon-sm"
                                        variant="outline"
                                        class="rounded-full border-slate-200 bg-white hover:bg-slate-50"
                                        @click.stop="handleUpdate(test)"
                                        title="Edit"
                                    >
                                        <Pencil class="h-4 w-4 text-slate-600" />
                                    </Button>

                                    <Button
                                        size="icon-sm"
                                        variant="outline"
                                        class="rounded-full border-red-200 bg-white hover:bg-red-50"
                                        @click.stop="handleDelete(test.id)"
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
    </div>

    <MedicalTestCreationForm :create="create" @cancel="create = false" />
    <MedicalTestUpdateForm
        v-if="update && toBeUpdated"
        :test="toBeUpdated"
        @cancel="update = false"
    />
</template>

<script setup lang="ts">
import MedicalTestCreationForm from '@/components/master_data/MedicalTestCreationForm.vue';
import MedicalTestUpdateForm from '@/components/master_data/MedicalTestUpdateForm.vue';
import Button from '@/components/ui/button/Button.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import axios from 'axios';
import { Plus, Pencil, Trash2 } from 'lucide-vue-next';
import { onMounted, provide, ref, watch } from 'vue';

defineOptions({
    layout: MeditrackLayout,
});

export interface MedicalTest {
    id: number;
    name: string;
    applicable_to: string;
}

const tests = ref<MedicalTest[]>([]);
const filterTestBy = ref('All');
const create = ref(false);
const update = ref(false);
const toBeUpdated = ref<MedicalTest | null>(null);

const loadTests = async () => {
    tests.value = (
        await axios.get('/api/v1/master-data/medical-tests', {
            params: {
                filter_by: filterTestBy.value,
            },
        })
    ).data;
};

const handleDelete = async (id: number) => {
    await axios.delete(`/api/v1/master-data/medical-tests/${id}/deactivate`);
    await loadTests();
};

const handleUpdate = (test: MedicalTest) => {
    toBeUpdated.value = test;
    update.value = true;
};

watch(filterTestBy, loadTests);

provide('LoadTests', loadTests);

onMounted(loadTests);
</script>