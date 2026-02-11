<template>
    <div class="size-full max-w-full [&_h5]:text-mirage [&_h5]:text-sm [&_h5]:font-semibold flex flex-col gap-6">
        <h4 class="font-semibold text-lg">Attachments</h4>
        <div class="size-full">
            <h4 v-if="attachments.length === 0">No Attachment for the moment</h4>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';

const attachments = ref([])
</script>