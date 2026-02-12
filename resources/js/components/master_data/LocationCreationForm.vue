<template>
    <form method="post" class="" @submit.prevent="handleCreateLocation">
        <h2>Create Location</h2>
        <input type="text" v-model="locationForm.name">
        <button type="submit">Create</button>
    </form>
</template>

<script setup lang="ts">
import axios from 'axios';
import { inject, reactive } from 'vue';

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