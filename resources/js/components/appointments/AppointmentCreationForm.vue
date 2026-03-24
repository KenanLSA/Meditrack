<template>
    <Overlay :open="create" @close="handleClose">
        <div class="size-full flex">
            <form @submit.prevent="handleCreate" @click.stop
                class="m-auto bg-white flex flex-col px-6 py-8 w-[50%] rounded-2xl space-y-6">
                <h2 class="font-semibold text-lg">Add New Appointment</h2>

                <div class="flex space-y-6 *:w-1/2 space-x-4">
                    <div class="[&>div]:flex [&>div]:flex-col space-y-4">
                        <!-- <div>
                            <label for="apt-patient">Patient</label>
                            <select id="apt-patient" v-model="form.patient_id" placeholder="Patient">
                                <option v-for="pat in patients" :value="pat['id']">
                                    {{ `${pat['first_name']} ${pat['last_name']}` }}
                                </option>
                            </select>
                        </div> -->

                        <div class="relative">
                            <label for="apt-patient">Patient</label>
                            <Combobox v-model="form.patient_id">
                                <ComboboxInput @change="query = $event.target.value" placeholder="Select Patient"
                                    :display-value="id => {
                                        const pat = patients.find(p => p.id === id)
                                        if (!pat) return ''
                                        return `${pat!['first_name']} ${pat!['last_name']}`
                                    }" class="border border-gray-400 h-8 text-black" autocomplete="off" />
                                <ComboboxOptions
                                    class="w-full absolute top-16 bg-white shadow shadow-gray-300 rounded-sm p-2 space-y-2">
                                    <ComboboxOption class="hover:bg-gray-200 pl-1.5 py-2 rounded-sm cursor-pointer"
                                        v-for="pat in filteredPatients" :value="pat.id" :key="pat.id">
                                        {{ `${pat.first_name} ${pat.last_name}` }}
                                    </ComboboxOption>
                                </ComboboxOptions>
                            </Combobox>
                        </div>

                        <div>
                            <label for="start_time">Time</label>
                            <input ref="timeInput" type="text" v-model="form.start_time" placeholder="Select time" />
                        </div>

                        <div>
                            <label for="apt-date">Date</label>
                            <input type="date" v-model="form.date" id="apt-date">
                        </div>

                        <div>
                            <label for="apt-location">Location</label>
                            <select id="apt-location" v-model="form.location_id">
                                <option v-for="loc in locations" :value="loc.id">
                                    {{ loc.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="[&>div]:flex [&>div]:flex-col space-y-4">
                        <div>
                            <label for="apt-doc">Assign To</label>
                            <select id="apt-doc" v-model="form.assigned_to">
                                <option v-for="doc in doctors" :value="doc['id']">
                                    {{ doc['name'] }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="apt-type">Consultation Type</label>
                            <select id="apt-type" v-model="form.consultation_type">
                                <option value="Obstetrics">Obstetrics</option>
                                <option value="Gynaecology">Gynaecology</option>
                            </select>
                        </div>

                        <div>
                            <label for="apt-remarks">Remarks</label>
                            <textarea name="" id="apt-remarks" v-model="form.remarks"
                                class="border border-gray-400 resize-none rounded-md" rows="5" />
                        </div>
                    </div>
                </div>

                <p v-if="errors" class="text-red-500">
                    {{ errors }}
                </p>

                <div class="flex flex-row! items-center justify-end gap-2">
                    <Button size="sm" type="button" variant="secondary" @click="handleClose">Cancel</Button>
                    <Button size="sm" type="submit">Add</Button>
                </div>
            </form>
        </div>
    </Overlay>
</template>

<script setup lang="ts">
import Overlay from '@/shared/Overlay.vue';
import axios from 'axios';
import { computed, ComputedRef, inject, onMounted, onUnmounted, ref, watch } from 'vue';
import { Button } from '../ui/button';
import { AppointmentForm, initialAppointmentCreationForm } from '@/types/appointments';

import flatpickr from 'flatpickr';
import type { Options } from 'flatpickr/dist/types/options';
import type { Instance } from 'flatpickr/dist/types/instance';
import 'flatpickr/dist/flatpickr.css';
import { Combobox, ComboboxInput, ComboboxOption, ComboboxOptions } from '@headlessui/vue';

interface Patient {
    id: number
    reference: string
    first_name: string
    last_name: string
}

const props = defineProps<{
    create: boolean
    form?: AppointmentForm
}>()

const emit = defineEmits([
    'cancel'
])

const refresh = inject<() => void>('RefreshAppointmentTable');

if (!refresh)
    throw new Error('Refresh appointment table function not found');

const patients = ref<Patient[]>([])
const locations = ref<{ id: number, name: string }[]>([])
const doctors = ref([])
const errors = ref();

const form = ref<AppointmentForm>({ ...initialAppointmentCreationForm })

watch(() => props.form, (f) => {
    if (form) {
        form.value = f!
    }
})

const handleCreate: () => Promise<void> = async (): Promise<void> => {
    try {
        await axios.post(`/api/v1/appointments/store`, form.value);
        refresh();
        form.value = initialAppointmentCreationForm
        emit('cancel')
    } catch (err: any) {
        if (err.response?.status === 422 || err.response?.status === 400) {
            errors.value = err.response?.data.message
        }
    }
};

const timeInput = ref<HTMLInputElement | null>(null)
let fp: Instance | null = null;

const fpOptions: Options = {
    enableTime: true,
    noCalendar: true,
    dateFormat: "H:i",
    time_24hr: true,
    minuteIncrement: 30,
    defaultMinute: 0,

    minTime: "09:00",
    maxTime: "19:00",
    allowInput: false,

    onChange: (_, dateStr: string) => {
        form.value.start_time = dateStr;
    },
    onClose: (selectedDates, dateStr, instance) => {
        if (selectedDates.length > 0) {
            const date = selectedDates[0];
            let minutes = date.getMinutes();
            let hours = date.getHours();

            // Logic to snap to nearest 30
            if (minutes !== 0 && minutes !== 30) {
                // Round to 0 or 30
                const roundedMinutes = minutes < 15 ? 0 : minutes < 45 ? 30 : 0;

                // If we rounded up to 60, increment the hour
                if (minutes >= 45) {
                    hours += 1;
                }

                // Apply bounds check for your 09:00 - 19:00 requirement
                if (hours < 9) hours = 9;
                if (hours > 19) hours = 19;
                if (hours === 19) minutes = 0; // Ensure 19:30 isn't possible

                const newDate = new Date(date);
                newDate.setHours(hours);
                newDate.setMinutes(roundedMinutes);

                instance.setDate(newDate, true);
            }
        }
    }
};


onMounted(async () => {
    form.value = { ...initialAppointmentCreationForm }

    patients.value = (await axios.get('/api/v1/patients?dropdown=true')).data
    locations.value = (await axios.get('/api/v1/master-data/locations')).data
    doctors.value = (await axios.get('/api/v1/users?role=Doctor')).data

    errors.value = null;
})

const handleClose = () => {
    form.value = { ...initialAppointmentCreationForm }
    errors.value = null;
    emit('cancel')
}

watch(() => timeInput.value, (newVal, _, onCleanUp) => {
    if (newVal && fp === null) {
        fp = flatpickr(newVal, fpOptions);
    }

    onCleanUp(() => {
        if (fp) {
            fp.destroy();
            fp = null;
        }
    })
}, { immediate: true })

onUnmounted(() => {
    fp?.destroy()
    fp = null
    form.value = { ...initialAppointmentCreationForm }
    errors.value = null;
})

const query = ref('')

const filteredPatients: ComputedRef<Patient[]> = computed(() =>
    query.value === ''
        ? patients.value
        : patients.value.filter((patient) => {
            if (
                patient.first_name.toLowerCase().includes(query.value.toLowerCase()) ||
                patient.last_name.toLowerCase().includes(query.value.toLowerCase())
            )
                return patient
        })
)

</script>