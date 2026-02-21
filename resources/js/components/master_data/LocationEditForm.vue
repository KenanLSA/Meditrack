<template>
    <Overlay :open="open" @close="$emit('close')">
        <div class="size-full flex justify-center items-center">
            <form @click.stop method="post" @submit.prevent="handleUpdateLocation"
                class="w-[25%] bg-white p-6 flex flex-col space-y-6 rounded-2xl">
                <h2 class="font-semibold">Update Location</h2>

                <div class="form-group">
                    <label for="locationName">Name</label>
                    <input type="text" v-model="locationForm.name" id="locationName" placeholder="Name"
                        class="border border-gray-400">
                </div>

                <div class="mt-auto flex gap-2 justify-end">
                    <Button variant="outline" @click="$emit('close')" type="button">Cancel</Button>
                    <Button type="submit">Update</Button>
                </div>
            </form>
        </div>
    </Overlay>

</template>

<script setup lang="ts">
import axios from 'axios';
import { inject, ref, watch } from 'vue';
import { Button } from '../ui/button';
import Overlay from '@/shared/Overlay.vue';
import { Location } from '@/pages/master_data/locations/Locations.vue';

const props = defineProps<{
    open: boolean
    location: Location
}>()

const emit = defineEmits([
    'close'
])

const loadLocations = inject<() => void>('LoadLocations');

const locationForm = ref<Location>({ ...props.location })

watch(() => props.location, () => {
    locationForm.value = { ...props.location }
}, {
    immediate: true
})

const handleUpdateLocation = async () => {
    await axios.put(`/api/v1/master-data/locations/${locationForm.value.id}/update`, locationForm.value);
    emit('close')
    loadLocations!()
}

</script>