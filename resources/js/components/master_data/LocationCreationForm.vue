<template>
    <Overlay :open="open" @close="$emit('close')">
        <div class="size-full flex justify-center items-center">
            <form @click.stop method="post" @submit.prevent="handleCreateLocation"
                class="w-[25%] bg-white p-6 flex flex-col space-y-6 rounded-2xl">
                <h2>Add New Location</h2>

                <div class="form-group">
                    <label for="locationName">Name</label>
                    <input type="text" v-model="locationForm.name" id="locationName" placeholder="Name"
                        class="border border-gray-400">
                </div>

                <div class="mt-auto flex gap-2 justify-end">
                    <Button variant="outline" @click="$emit('close')" type="button">Cancel</Button>
                    <Button type="submit">Add</Button>
                </div>
            </form>
        </div>
    </Overlay>

</template>

<script setup lang="ts">
import axios from 'axios';
import { inject, reactive } from 'vue';
import { Button } from '../ui/button';
import Overlay from '@/shared/Overlay.vue';

const props = defineProps<{
    open: boolean
}>()

const emit = defineEmits([
    'close'
])

const loadLocations = inject<() => void>('LoadLocations');

const locationForm = reactive({
    name: ''
})

const handleCreateLocation = async () => {
    await axios.post('/api/v1/master-data/locations/store', locationForm);
    locationForm.name = ''
    emit('close')
    loadLocations!()
}

</script>