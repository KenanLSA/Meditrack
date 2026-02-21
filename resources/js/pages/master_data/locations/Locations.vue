<template>
    <h1>Locations</h1>
    <LocationList />
</template>

<script setup lang="ts">
import LocationList from '@/components/master_data/LocationList.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';

defineOptions({
    layout: MeditrackLayout
})
</script>