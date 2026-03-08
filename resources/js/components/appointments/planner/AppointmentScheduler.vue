<template>
    <div
        class="bg-white m-auto min-w-full grid grid-flow-col grid-cols-[100px] auto-cols-[minmax(100px,1fr)] grid-rows-[repeat(22,50px)] *:border relative">
        <div class="col-start-1 row-start-1" :class="baseCellClass"></div>

        <div v-for="(location, idx) in locations" class="row-start-1 flex items-center pl-2 text-sm"
            :class="baseCellClass" :key="`${location.id}-${idx}`">
            {{ location.name }}
        </div>

        <div v-for="(time, idx) in times" :key="`${time}-${idx}`" class="col-start-1  pl-2" :class="baseCellClass">
            <p class="text-sm pt-2">{{ time }}</p>
        </div>

        <template v-for="(c, idx) in cells">
            <div v-for="(a, cnt) in c.appointments" class="pl-2 py-2 text-xs"
                :class="[baseCellClass, a.appointment ? statusStyle.get(a.appointment.status) : 'bg-gray-200 hover:bg-gray-200/50']"
                :style="{ gridColumnStart: idx + 2, gridRowStart: cnt + 2 }"
                @contextmenu.prevent="handle_right_click($event, times[cnt], locations[idx].id, a.appointment)">
                {{ a.appointment?.patient_name }}
            </div>
        </template>
    </div>

    <AppointmentDetailView :open="detail" :appointment="aptToDetail!" @close="detail = false" />
    <AppointmentCreationForm :create="create" @cancel="handleCloseCreate" :form="creationForm" />

    <ul v-if="visible"
        class="absolute w-50 bg-white z-100 shadow-xl shadow-gray-200  p-2 space-y-2 [&_li]:rounded-sm rounded-sm [&_li]:hover:bg-gray-100 *:p-2 *:cursor-pointer *:text-sm "
        ref="contextMenuRef""
            :style="{ top: y + 'px', left: x + 'px' }">
        <li class="flex items-center justify-between" @click="showStatusDropdown = true">
            <span>Set Status</span>
            <ChevronRight class="h-4" />
        </li>
        <ul v-if="showStatusDropdown"
            class="w-50 absolute top-0 left-51 bg-white shadow-xl shadow-gray-200 *:py-2 *:pl-2 rounded-sm">
            <li @click="updateStatus('Scheduled')">Scheduled</li>
            <li @click="updateStatus('Checked-in')">Checked-in</li>
            <li @click="updateStatus('Progress')">Progress</li>
            <li @click="updateStatus('Completed')">Completed</li>
            <li @click="updateStatus('Cancelled')">Cancelled</li>
            <li @click="updateStatus('No-Show')">No-Show</li>
        </ul>
        <li @click="handleOpenDetail">Detail View</li>
        <li>Generate Invoice</li>
    </ul>
</template>

<script setup lang="ts">
import { Location } from '@/pages/master_data/locations/Locations.vue';
import { onClickOutside } from '@vueuse/core';
import axios from 'axios';
import { onMounted, provide, ref, watch } from 'vue';
import { ChevronRight } from 'lucide-vue-next';
import { Appointment, AppointmentForm, initialAppointmentCreationForm } from '@/types/appointments';
import AppointmentCreationForm from '../AppointmentCreationForm.vue';
import AppointmentDetailView from '../AppointmentDetailView.vue';

const locations = ref<Location[]>([]) // ---
const appointments = ref<Appointment[]>([])
const baseCellClass = ref<string>('col-span-1 row-span-1')
const visible = ref(false)
const contextMenuRef = ref<HTMLElement | null>(null)

const create = ref<boolean>(false);
const detail = ref<boolean>(false);
const aptToDetail = ref<Appointment>();

const showStatusDropdown = ref(false)

const updateStatus = async (status: string) => {
    await axios.patch(`/api/v1/appointments/${aptToDetail.value?.id}/set_status`, {
        status: status
    })
    await refresh()
    close()
}

const handleOpenDetail = () => {
    close()
    detail.value = true
}

const cells = ref<Cell[]>()
const creationForm = ref<AppointmentForm>();

const props = defineProps<{
    date: string
}>()

const refresh = async () => {
    appointments.value = (await axios.get(`/api/v1/appointments`, {
        params: {
            'date': props.date
        }
    })).data;
    appointments.value = appointments.value.filter(a => a.date === props.date)
    cells.value = initializeCells()
}
provide('RefreshAppointmentTable', refresh);



interface Cell {
    location: string
    appointments: {
        time: string;
        appointment?: Appointment
    }[]
}

watch(() => props.date, async () => {
    await refresh()
})

onMounted(async () => {
    locations.value = (await axios.get('/api/v1/master-data/locations')).data
    await refresh();
})

const generateTimes = (from: string = "09:00", to: string = "19:00", minutesInterval: number = 30): string[] => {
    const times: string[] = []

    let [h, m] = from.split(':').map(Number)
    const [eh, em] = to.split(':').map(Number)

    while (h < eh || (h === eh && m <= em)) {
        times.push(`${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`)

        m += minutesInterval
        if (m === 60) {
            m %= 60
            h++;
        }
    }

    return times
}

const x = ref(0)
const y = ref(0)

const times = generateTimes()

const handle_right_click = (e: MouseEvent, time: string, location: number, appointment?: Appointment) => {
    if (appointment) {
        visible.value = true
        aptToDetail.value = appointment
        y.value = e.clientY
        x.value = e.clientX

        document.getElementById('layoutBody')?.addEventListener(
            'scroll', close, { once: true }
        )
    } else {
        creationForm.value = { ...initialAppointmentCreationForm }
        creationForm.value.date = props.date
        creationForm.value.location_id = location
        creationForm.value.start_time = time
        create.value = true
    }
}

const handleCloseCreate = () => {
    create.value = false;
}

const close = () => {
    visible.value = false
    showStatusDropdown.value = false

    document.getElementById('layoutBody')?.removeEventListener(
        'scroll', close
    )
}

onClickOutside(contextMenuRef, close)

const initializeCells = () => {
    return locations.value.map(location => {
        let c: Cell = {
            location: '',
            appointments: []
        }

        c.location = location.name

        times: for (const t of times) {
            apt: for (const a of appointments.value) {
                if (location.name === a.location && t === a.time_slot.substring(0, 5)) {
                    c.appointments.push({
                        time: t,
                        appointment: a
                    })
                    continue times
                }
            }

            c.appointments.push({
                time: t
            })
        }

        return c
    })
}

const statusStyle = new Map<string, string>()
statusStyle.set('Scheduled', 'bg-blue-200')
statusStyle.set('Checked-in', 'bg-amber-200')
statusStyle.set('Progress', 'bg-purple-400')
statusStyle.set('Completed', 'bg-green-400')
statusStyle.set('Cancelled', 'bg-red-200')
statusStyle.set('No-Show', 'bg-red-400')

</script>