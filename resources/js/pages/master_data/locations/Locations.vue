<template>
    <div class="size-full overflow-auto space-y-8">
        <header class="h-10 flex justify-between items-center">
            <h1 class="text-lg font-semibold">Locations</h1>

            <Button v-if="!create" @click="create = true" size="sm">
                <Plus />
            </Button>
        </header>

        <div class="w-full space-y-12">
            <p v-if="locations.length === 0"> No Location For The Moment</p>

            <table v-else>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="location in locations" :key="location.id">
                        <td>
                            {{ location.name }}
                        </td>
                        <td
                            class="flex *:text-xs! gap-2 justify-end *:bg-gray-100! *:rounded-full! *:hover:bg-gray-300! *:cursor-pointer">
                            <Button size="icon-sm" @click.stop="handleUpdate(location)" title="Edit">
                                <Pencil class="text-gray-600" />
                            </Button>
                            <Button size="icon-sm" @click.stop="handleDelete(location.id)" title="Delete">
                                <Trash2 class="text-red-600" />
                            </Button>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

    <LocationCreationForm :open="create" @close="create = false" />
    <LocationEditForm :open="update" :location="toBeUpdated!" @close="update = false" />

</template>

<script setup lang="ts">
import LocationCreationForm from '@/components/master_data/LocationCreationForm.vue';
import LocationEditForm from '@/components/master_data/LocationEditForm.vue';
import Button from '@/components/ui/button/Button.vue';

import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import axios from 'axios';
import { Plus, Pencil, Trash2 } from 'lucide-vue-next';
import { onMounted, provide, ref } from 'vue';

defineOptions({
    layout: MeditrackLayout
})

export interface Location {
    id: number;
    name: string;
}

const locations = ref<Location[]>([]);
const create = ref<boolean>(false);

const update = ref<boolean>(false);
const toBeUpdated = ref<Location | null>();

const loadLocations = async () => {
    locations.value = (await axios.get('/api/v1/master-data/locations')).data;
}

const handleDelete = async (id: number) => {
    await axios.delete(`/api/v1/master-data/locations/${id}/deactivate`);
    loadLocations()
}

const handleUpdate = (location: Location) => {
    toBeUpdated.value = location;
    update.value = true
}

provide('LoadLocations', loadLocations);

onMounted(() => {
    loadLocations();
});

</script>