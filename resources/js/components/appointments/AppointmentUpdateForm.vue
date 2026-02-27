<script setup lang="ts">
import Overlay from '@/shared/Overlay.vue';
import axios from 'axios';
import { inject, onMounted, ref } from 'vue';
import { Button } from '../ui/button';
import type { AppointmentDetails } from '@/types/appointments';

const props = defineProps<{
    update: boolean
    id: number
}>()

const emit = defineEmits([
    'cancel'
])

const refresh = inject<() => void>('RefreshAppointmentTable');

if (!refresh)
    throw new Error('Refresh appointment table function not found');

const patients = ref([])
const locations = ref<{ id: number, name: string }[]>([])
const doctors = ref([])
const errors = ref();
const appointment = ref<AppointmentDetails>({
    assigned_to: 0,
    consultation_type: '',
    date: '',
    end_time: '',
    id: 0,
    location_id: 0,
    patient_id: 0,
    reference: '',
    remarks: '',
    start_time: '',
    status: ''
})

onMounted(async () => {
    appointment.value = (await axios.get(`api/v1/appointments/${props.id}`)).data
    patients.value = (await axios.get('/api/v1/patients?dropdown=true')).data
    locations.value = (await axios.get('/api/v1/master-data/locations')).data
    doctors.value = (await axios.get('/api/v1/users?role=Doctor')).data
    console.log(appointment.value)
})

const handleUpdate: () => Promise<void> = async (): Promise<void> => {
    try {
        await axios.put(`/api/v1/appointments/${appointment.value.id}/update`, appointment.value);
        refresh();
        emit('cancel')
    } catch (err: any) {
        if (err.response?.status === 422 || err.response?.status === 400) {
            errors.value = err.response?.data.message
        }
    }
};
</script>

<template>
    <Overlay :open="update" @close="$emit('cancel')">
        <div class="size-full flex">
            <form @submit.prevent="handleUpdate" @click.stop
                class="m-auto bg-white flex flex-col px-6 py-8 w-[50%] rounded-2xl space-y-6">
                <h2 class="font-semibold text-lg">Update Appointment</h2>

                <div class="flex space-y-6 *:w-1/2 space-x-4">
                    <div class="[&>div]:flex [&>div]:flex-col space-y-4">
                        <div>
                            <label for="apt-patient">Patient</label>
                            <select id="apt-patient" v-model="appointment.patient_id" placeholder="Patient">
                                <option v-for="pat in patients" :value="pat['id']">
                                    {{ `${pat['first_name']} ${pat['last_name']}` }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="start_time">Time</label>
                            <input type="time" v-model="appointment.start_time" id="start_time" min="08:30" max="18:30">
                        </div>

                        <div>
                            <label for="apt-date">Date</label>
                            <input type="date" v-model="appointment.date" id="apt-date">
                        </div>

                        <div>
                            <label for="apt-location">Location</label>
                            <select id="apt-location" v-model="appointment.location_id">
                                <option v-for="loc in locations" :value="loc.id">
                                    {{ loc.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="[&>div]:flex [&>div]:flex-col space-y-4">
                        <div>
                            <label for="apt-doc">Assign To</label>
                            <select id="apt-doc" v-model="appointment.assigned_to">
                                <option v-for="doc in doctors" :value="doc['id']">
                                    {{ doc['name'] }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="apt-type">Consultation Type</label>
                            <select id="apt-type" v-model="appointment.consultation_type">
                                <option value="Obstetrics">Obstetrics</option>
                                <option value="Gynaecology">Gynaecology</option>
                            </select>
                        </div>

                        <div>
                            <label for="apt-remarks">Remarks</label>
                            <textarea name="" id="apt-remarks" v-model="appointment.remarks"
                                class="border border-gray-400 resize-none rounded-md" rows="5" />
                        </div>

                        <div>
                            <label for="update-apt-type">Status</label>
                            <select id="update-apt-type" v-model="appointment.status">
                                <option value="Scheduled">Scheduled</option>
                                <option value="Checked-in">Checked-in</option>
                                <option value="Progress">Progress</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                                <option value="No-Show">No-Show</option>
                            </select>
                        </div>
                    </div>
                </div>

                <p v-if="errors" class="text-red-500">
                    {{ errors }}
                </p>

                <div class="flex flex-row! items-center justify-end gap-2">
                    <Button size="sm" type="button" variant="secondary" @click="$emit('cancel')">Cancel</Button>
                    <Button size="sm" type="submit">Update</Button>
                </div>
            </form>
        </div>
    </Overlay>
</template>