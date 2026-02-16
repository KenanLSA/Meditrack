<template>
    <form method="post" @submit.prevent="handleCreateLocation" class="h-full flex flex-col space-y-6">
        <h2>Add New Location</h2>

        <div class="form-group">
            <label for="locationName">Name</label>
            <input type="text" v-model="locationForm.name" id="locationName" placeholder="Name"
                class="border border-gray-400">
        </div>

        <div class="mt-auto flex gap-2 justify-end">
            <Button variant="outline" @click="$emit('cancel')">Cancel</Button>
            <Button type="submit">Add</Button>
        </div>
    </form>
</template>

<script setup lang="ts">
import axios from 'axios';
import { inject, reactive } from 'vue';
import { Button } from '../ui/button';

const loadLocations = inject<() => void>('LoadLocations');

const locationForm = reactive({
    name: ''
})

const handleCreateLocation = async () => {
    await axios.post('/api/v1/master-data/locations/store', locationForm);
    locationForm.name = ''
    loadLocations!()
}
</script>