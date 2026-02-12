<template>
    <div class="size-full pb-24 space-y-8">
        <header class="flex justify-between">
            <h1 class="text-xl font-semibold">Master Data</h1>
        </header>
        <div
            class="size-full flex *:w-1/2 *:h-full *:border gap-16 *:rounded-2xl *:p-12 *:shadow-2xl [&_h2]:font-semibold [&_h2]:text-lg">
            <div>
                <h2>Locations</h2>
                <ul>
                    <li v-for="location in locations" :key="location['id']">
                        {{ location['name'] }}
                    </li>
                </ul>
                <LocationCreationForm />
            </div>

            <div>
                <MedicalTestList />
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import LocationCreationForm from '@/components/master_data/LocationCreationForm.vue';
import MedicalTestList from '@/components/master_data/MedicalTestList.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import axios from 'axios';
import { onMounted, provide, ref, watch } from 'vue';

defineOptions({
    layout: MeditrackLayout
})

const tests = ref([])
const locations = ref([])

const filterTestBy = ref<string>('All')

watch(filterTestBy, () => {
    loadTests();
}
)

const loadTests = async () => {
    tests.value = (await axios.get(`/api/v1/master-data/medical-tests?filter_by=${filterTestBy.value}`)).data;
}

const loadLocations = async () => {
    locations.value = (await axios.get('/api/v1/master-data/locations')).data;
}

provide('LoadLocations', loadLocations);
provide('LoadTests', loadTests)

onMounted(() => {
    loadTests();
    loadLocations();
});

</script>