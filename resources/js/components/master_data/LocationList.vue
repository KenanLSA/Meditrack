<template>
    <div class="size-full space-y-12 pb-16">
        <div class="flex justify-between">
            <h2>Locations</h2>

            <Button v-if="!create" @click="create = true" size="sm">
                <Plus />
            </Button>
        </div>
        <p v-if="locations.length === 0"> No Location For The Moment</p>
        <LocationCreationForm v-if="create" @cancel="create = false" />

        <ul v-else class="space-y-4">
            <li v-for="location in locations" :key="location['id']" class="w-full h-6 border-b border-gray-300">
                <span class="font-semibold">
                    {{ location['name'] }}
                </span>
            </li>
        </ul>

    </div>

</template>

<script setup lang="ts">
import axios from 'axios';
import { onMounted, provide, ref } from 'vue';
import LocationCreationForm from './LocationCreationForm.vue';
import { Button } from '../ui/button';
import { Plus } from 'lucide-vue-next';

const locations = ref([])

const create = ref<boolean>(false)

const loadLocations = async () => {
    locations.value = (await axios.get('/api/v1/master-data/locations')).data;
    create.value = false
}

provide('LoadLocations', loadLocations);

onMounted(loadLocations)

</script>