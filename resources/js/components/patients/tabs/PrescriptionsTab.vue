<template>
    <div class="size-full max-w-full [&_h5]:text-mirage [&_h5]:text-sm [&_h5]:font-semibold flex flex-col gap-6">
        <h4 class="font-semibold text-lg">Prescriptions</h4>
        <div class="size-full">
            <h4 v-if="prescriptions.length === 0">No Presctiption for the moment</h4>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';

const prescriptions = ref([])
</script>