<template>
    <div
        class="flex size-full max-w-full flex-col gap-6 [&_h5]:text-sm [&_h5]:font-semibold [&_h5]:text-mirage"
    >
        <h4 class="text-lg font-semibold">Prescriptions</h4>
        <div class="size-full">
            <h4 v-if="prescriptions.length === 0">
                No Prescription for the moment
            </h4>

            <table
                v-else
                class="border border-gray-300! text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
            >
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Doctor</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="pres in prescriptions" :key="pres.id">
                        <td>{{ pres.appointment.reference }}</td>
                        <td>{{ pres.appointment.date }}</td>
                        <td>{{ pres.appointment.owner.name }}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { onMounted, ref } from 'vue';

const props = defineProps<{
    id: number;
}>();

const prescriptions = ref([]);

const load = async () => {
    prescriptions.value = (
        await axios.get(`/api/v1/patients/${props.id}/prescriptions`)
    ).data;
};

onMounted(async () => {
    await load();
});
</script>
