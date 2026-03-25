<template>
    <div class="space-y-6">
        <header
            class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <div>
                <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                    Master Data
                </p>
                <h1 class="text-2xl font-bold text-slate-900">
                    Locations
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage clinic and appointment locations.
                </p>
            </div>

            <Button
                v-if="!create"
                @click="create = true"
                size="sm"
                class="rounded-xl"
            >
                <Plus class="mr-2 h-4 w-4" />
                Add Location
            </Button>
        </header>

        <div
            v-if="locations.length === 0"
            class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm"
        >
            <h3 class="text-lg font-semibold text-slate-800">
                No locations available
            </h3>
            <p class="mt-2 text-sm text-slate-500">
                There are no locations configured at the moment.
            </p>
        </div>

        <div
            v-else
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    Location List
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    All available locations in the system.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Name
                            </th>
                            <th class="w-32 px-6 py-4 text-right font-semibold text-slate-700">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        <tr
                            v-for="location in locations"
                            :key="location.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ location.name }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <Button
                                        size="icon-sm"
                                        variant="outline"
                                        class="rounded-full border-slate-200 bg-white hover:bg-slate-50"
                                        @click.stop="handleUpdate(location)"
                                        title="Edit"
                                    >
                                        <Pencil class="h-4 w-4 text-slate-600" />
                                    </Button>

                                    <Button
                                        size="icon-sm"
                                        variant="outline"
                                        class="rounded-full border-red-200 bg-white hover:bg-red-50"
                                        @click.stop="handleDelete(location.id)"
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

    <LocationCreationForm :open="create" @close="create = false" />

    <LocationEditForm
        v-if="toBeUpdated"
        :open="update"
        :location="toBeUpdated"
        @close="update = false"
    />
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
    layout: MeditrackLayout,
});

export interface Location {
    id: number;
    name: string;
}

const locations = ref<Location[]>([]);
const create = ref(false);

const update = ref(false);
const toBeUpdated = ref<Location | null>(null);

const loadLocations = async () => {
    locations.value = (
        await axios.get('/api/v1/master-data/locations')
    ).data;
};

const handleDelete = async (id: number) => {
    await axios.delete(`/api/v1/master-data/locations/${id}/deactivate`);
    await loadLocations();
};

const handleUpdate = (location: Location) => {
    toBeUpdated.value = location;
    update.value = true;
};

provide('LoadLocations', loadLocations);

onMounted(loadLocations);
</script>