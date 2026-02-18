<template>
    <div class="size-full space-y-12 pb-16">
        <div class="flex justify-between">
            <h2>Tests</h2>
            <div v-if="!create" class="ml-auto flex gap-2 items-center">
                <label for="testFilter" class="mr-2">Filter</label>
                <select id="testFilter" v-model="filterTestBy" class="bg-deep-sea text-white h-8 pl-2 rounded-md">
                    <option value="All">All</option>
                    <option value="Obstetrics">Obstetrics</option>
                    <option value="Gynaecology">Gynaecology</option>
                </select>
                <Button size="sm" @click="create = true">
                    Add
                </Button>
            </div>
        </div>

        <ul v-if="!create" class="w-full h-full overflow-auto space-y-4 text-sm">
            <p v-if="tests.length === 0"> No Test For The Moment</p>
            <li v-else v-for="test in tests" :key="test['id']" class="w-full border-b border-gray-300">
                <span class="w-[70%] inline-block font-semibold">
                    {{ test['name'] }}
                </span>
                <span class="w-[20%]">
                    {{ test['applicable_to'] }}
                </span>
            </li>
        </ul>

        <MedicalTestCreationForm v-else @cancel="create = false" />
    </div>

</template>

<script setup lang="ts">
import axios from 'axios';
import { onMounted, provide, ref, watch } from 'vue';
import MedicalTestCreationForm from './MedicalTestCreationForm.vue';
import { Button } from '../ui/button';

const filterTestBy = ref<string>('All')

const tests = ref([])
const create = ref<boolean>(false)

const loadTests = async () => {
    create.value = false;
    tests.value = (await axios.get(`/api/v1/master-data/medical-tests?filter_by=${filterTestBy.value}`)).data;
}

provide('LoadTests', loadTests);

onMounted(loadTests!);

watch(filterTestBy, () => {
    loadTests();
})
</script>