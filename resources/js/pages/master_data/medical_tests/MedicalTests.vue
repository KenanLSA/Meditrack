<template>
    <div class="size-full space-y-12 pb-16">
        <header class="flex justify-between items-center h-10">
            <h2 class="text-lg font-semibold">Medical Tests</h2>
            <div class="ml-auto flex gap-2 items-center">
                <label for="testFilter" class="mr-2">Filter</label>
                <select id="testFilter" v-model="filterTestBy" class="bg-deep-sea text-white h-8 pl-2 rounded-md">
                    <option value="All">All</option>
                    <option value="Obstetrics">Obstetrics</option>
                    <option value="Gynaecology">Gynaecology</option>
                </select>
                <Button size="icon-sm" @click="create = true">
                    <Plus />
                </Button>
            </div>
        </header>

        <p v-if="tests.length === 0"> No Test For The Moment</p>

        <table v-else>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Applicable To</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="test in tests" :key="test.id">
                    <td>{{ test.name }}</td>
                    <td>{{ test.applicable_to }}</td>
                    <td
                        class="flex *:text-xs! gap-2 justify-end *:bg-gray-100! *:rounded-full! *:hover:bg-gray-300! *:cursor-pointer">
                        <Button size="icon-sm" @click.stop="handleUpdate(test)" title="Edit">
                            <Pencil class="text-gray-600" />
                        </Button>
                        <Button size="icon-sm" @click.stop="handleDelete(test.id)" title="Delete">
                            <Trash2 class="text-red-600" />
                        </Button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <MedicalTestCreationForm :create="create" @cancel="create = false" />
    <MedicalTestUpdateForm v-if="update" :test="toBeUpdated!" @cancel="update = false" />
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
    layout: MeditrackLayout
})

export interface MedicalTest {
    id: number;
    name: string;
    applicable_to: string;
}

const tests = ref<MedicalTest[]>([])
const filterTestBy = ref<string>('All')
const create = ref<boolean>(false)
const update = ref<boolean>(false)
const toBeUpdated = ref<MedicalTest>();

watch(filterTestBy, () => {
    loadTests();
})

const loadTests = async () => {
    tests.value = (await axios.get(`/api/v1/master-data/medical-tests?filter_by=${filterTestBy.value}`)).data;
}

const handleDelete = async (id: number) => {
    await axios.delete(`/api/v1/master-data/medical-tests/${id}/deactivate`);
    loadTests();
}

const handleUpdate = (test: MedicalTest) => {
    toBeUpdated.value = test
    update.value = true
}

provide('LoadTests', loadTests)

onMounted(loadTests)

</script>