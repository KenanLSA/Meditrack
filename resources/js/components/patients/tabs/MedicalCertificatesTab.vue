<template>
    <div
        class="flex size-full max-w-full flex-col gap-4 [&_h5]:text-sm [&_h5]:font-semibold [&_h5]:text-mirage"
    >
        <h4 class="text-lg font-semibold">Medical Certificates</h4>
        <div class="size-full">
            <h4 v-if="medical_certificates.length === 0">
                No Medical Certificate for the moment
            </h4>
            <table
                v-else
                class="border border-gray-300! text-sm [&_td]:border [&_td]:border-gray-200 [&_th]:h-8 [&_th]:border [&_th]:border-gray-200 [&_th]:text-left"
            >
                <thead>
                    <tr>
                        <th>Appointment Reference</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="mc in medical_certificates" :key="mc?.id">
                        <td>{{ mc?.appointment.reference }}</td>
                        <td>{{ mc?.appointment.date }}</td>
                        <td>{{ mc?.appointment.start_time }}</td>
                        <td>
                            <a
                                :href="`/api/v1/medical_certificates/${mc?.id}/export`"
                                target="_blank"
                                >Export</a
                            >
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup lang="ts">
import axios from 'axios';
import { onMounted, ref } from 'vue';

const medical_certificates = ref([]);

const props = defineProps<{
    id: number;
}>();

const load = async () => {
    medical_certificates.value = (
        await axios.get(`/api/v1/patients/${props.id}/medical_certificates`)
    ).data;
    console.log(medical_certificates.value);
};

onMounted(async () => {
    await load();
});
</script>
