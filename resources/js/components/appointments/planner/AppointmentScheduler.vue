<template>

    <div class="w-full *:flex text-xs flex gap-8 *:gap-2">
        <div>
            <div class="size-4 rounded-xs" :class="statusStyle.get('Scheduled')"></div>
            <p>Scheduled</p>
        </div>
        <div>
            <div class="size-4 rounded-xs" :class="statusStyle.get('Checked-in')"></div>
            <p>Checked-in</p>
        </div>
        <div>
            <div class="size-4 rounded-xs" :class="statusStyle.get('Progress')"></div>
            <p>Progress</p>
        </div>
        <div>
            <div class="size-4 rounded-xs" :class="statusStyle.get('Completed')"></div>
            <p>Completed</p>
        </div>
        <div>
            <div class="size-4 rounded-xs" :class="statusStyle.get('Cancelled')"></div>
            <p>Cancelled</p>
        </div>
        <div>
            <div class="size-4 rounded-xs" :class="statusStyle.get('No-Show')"></div>
            <p>No-Show</p>
        </div>
    </div>

    <div
        class="relative m-auto grid min-w-full auto-cols-[minmax(100px,1fr)] grid-flow-col grid-cols-[100px] grid-rows-[repeat(22,50px)] gap-1 bg-white *:border [&_div]:rounded-md">
        <div class="col-start-1 row-start-1" :class="baseCellClass"></div>

        <div v-for="(location, idx) in locations"
            class="row-start-1 flex items-center bg-deep-sea pl-2 text-sm text-white" :class="baseCellClass"
            :key="`${location.id}-${idx}`">
            {{ location.name }}
        </div>

        <div v-for="(time, idx) in times" :key="`${time}-${idx}`" class="col-start-1 pl-2" :class="baseCellClass">
            <p class="pt-2 text-sm">{{ time }}</p>
        </div>

        <template v-for="(c, idx) in cells">
            <div v-for="(a, cnt) in c.appointments" :key="a.appointment?.reference"
                class="flex items-center py-2 pl-2 text-xs font-semibold" :class="[
                    c.style,
                    baseCellClass,
                    a.appointment
                        ? statusStyle.get(a.appointment.status)
                        : (isTimePassed(times[cnt]) && isToday()) ||
                            isDatePassed()
                            ? 'cursor-not-allowed bg-gray-200'
                            : 'hover:bg-gray-100',
                ]" :style="{ gridColumnStart: idx + 2, gridRowStart: cnt + 2 }" @contextmenu.prevent="
                    handle_right_click(
                        $event,
                        times[cnt],
                        locations[idx].id,
                        a.appointment,
                    )
                    ">
                {{ a.appointment?.patient_name }}
            </div>
        </template>
    </div>

    <AppointmentDetailView :open="detail" :appointment="aptToDetail!" @close="detail = false" />
    <AppointmentCreationForm :create="create" @cancel="handleCloseCreate" :form="creationForm" />

    <ul v-if="visible"
        class="absolute z-100 w-50 space-y-2 rounded-sm bg-white p-2 shadow-xl shadow-gray-200 *:cursor-pointer *:p-2 *:text-sm [&_li]:rounded-sm [&_li]:hover:bg-gray-100"
        ref="contextMenuRef" :style="{ top: y + 'px', left: x + 'px' }">
        <li class="flex items-center justify-between" @click="showStatusDropdown = true">
            <span>Set Status</span>
            <ChevronRight class="h-4" />
        </li>
        <ul v-if="showStatusDropdown"
            class="absolute top-0 left-51 w-50 rounded-sm bg-white shadow-xl shadow-gray-200 *:py-2 *:pl-2">
            <li v-for="(s, idx) in statusList" :key="s + '-' + idx" @click="updateStatus(s)" :class="aptToDetail!.status === s
                ? 'cursor-not-allowed bg-deep-sea/20'
                : ''
                ">
                {{ s }}
            </li>
        </ul>
        <li @click="handleOpenDetail">Detail View</li>
        <li @click="handleOpenInvoiceModal">Generate Invoice</li>
    </ul>

    <InvoiceGenerationModal :open="generateInvoice" :appointment="aptToDetail!" @close="generateInvoice = false" />
</template>

<script setup lang="ts">
import { onClickOutside } from '@vueuse/core';
import axios from 'axios';
import dayjs from 'dayjs';
import { ChevronRight } from 'lucide-vue-next';
import { onMounted, provide, ref, watch } from 'vue';
import InvoiceGenerationModal from '@/components/appointments/invoice/InvoiceGenerationModal.vue';
import type { Location } from '@/pages/master_data/locations/Locations.vue';
import type { Appointment, AppointmentForm } from '@/types/appointments';
import { initialAppointmentCreationForm } from '@/types/appointments';
import AppointmentCreationForm from '../AppointmentCreationForm.vue';
import AppointmentDetailView from '../AppointmentDetailView.vue';

const locations = ref<Location[]>([]); // ---
const appointments = ref<Appointment[]>([]);
const baseCellClass = ref<string>('col-span-1 row-span-1');
const visible = ref(false);
const contextMenuRef = ref<HTMLElement | null>(null);

const create = ref<boolean>(false);
const detail = ref<boolean>(false);
const generateInvoice = ref<boolean>(false);
const aptToDetail = ref<Appointment>();

const showStatusDropdown = ref(false);

const handleOpenInvoiceModal = () => {
    visible.value = false;
    generateInvoice.value = true;
};

const updateStatus = async (status: string) => {
    await axios.patch(
        `/api/v1/appointments/${aptToDetail.value?.id}/set_status`,
        {
            status: status,
        },
    );
    await refresh();
    close();
};

const handleOpenDetail = () => {
    close();
    detail.value = true;
};

const cells = ref<Cell[]>();
const creationForm = ref<AppointmentForm>();

const props = defineProps<{
    date: string;
}>();

const refresh = async () => {
    appointments.value = (
        await axios.get(`/api/v1/appointments`, {
            params: {
                date: props.date,
            },
        })
    ).data;
    appointments.value = appointments.value.filter(
        (a) => a.date === props.date,
    );
    cells.value = initializeCells();
};
provide('RefreshAppointmentTable', refresh);

interface Cell {
    location: string;
    appointments: {
        time: string;
        appointment?: Appointment;
    }[];
    style?: string;
}

watch(
    () => props.date,
    async () => {
        await refresh();
    },
);

onMounted(async () => {
    locations.value = (await axios.get('/api/v1/master-data/locations')).data;
    await refresh();
});

const generateTimes = (
    from: string = '09:00',
    to: string = '19:00',
    minutesInterval: number = 30,
): string[] => {
    const times: string[] = [];

    let [h, m] = from.split(':').map(Number);
    const [eh, em] = to.split(':').map(Number);

    while (h < eh || (h === eh && m <= em)) {
        times.push(
            `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`,
        );

        m += minutesInterval;
        if (m === 60) {
            m %= 60;
            h++;
        }
    }

    return times;
};

const x = ref(0);
const y = ref(0);

const times = generateTimes();

const handle_right_click = (
    e: MouseEvent,
    time: string,
    location: number,
    appointment?: Appointment,
) => {
    if (appointment) {
        visible.value = true;
        aptToDetail.value = appointment;
        y.value = e.clientY;
        x.value = e.clientX;

        document
            .getElementById('layoutBody')
            ?.addEventListener('scroll', close, { once: true });
    } else {
        if (
            (isTimePassed(time) &&
                dayjs(props.date).isSame(dayjs().format('YYYY-MM-DD'))) ||
            isDatePassed()
        ) {
            return;
        }

        creationForm.value = { ...initialAppointmentCreationForm };
        creationForm.value.date = props.date;
        creationForm.value.location_id = location;
        creationForm.value.start_time = time;
        create.value = true;
    }
};

const isTimePassed = (time: string) => {
    const now = new Date();
    const h = parseInt(time.split(':')[0]);
    const m = parseInt(time.split(':')[1]);

    return h < now.getHours() || (now.getHours() === h && now.getMinutes() > m);
};

const isDatePassed = () => {
    return dayjs(props.date).isBefore(dayjs().format('YYYY-MM-DD'));
};

const isToday = () => {
    return dayjs(props.date).isSame(dayjs().format('YYYY-MM-DD'));
};

const handleCloseCreate = () => {
    create.value = false;
};

const close = () => {
    visible.value = false;
    showStatusDropdown.value = false;

    document.getElementById('layoutBody')?.removeEventListener('scroll', close);
};

onClickOutside(contextMenuRef, close);

const initializeCells = () => {
    return locations.value.map((location) => {
        const c: Cell = {
            location: '',
            appointments: [],
            style: '',
        };

        c.location = location.name;

        times: for (const t of times) {
            apt: for (const a of appointments.value) {
                if (
                    location.name === a.location &&
                    t === a.time_slot.substring(0, 5)
                ) {
                    c.appointments.push({
                        time: t,
                        appointment: a,
                    });
                    continue times;
                }
            }
            c.appointments.push({
                time: t,
            });
        }

        return c;
    });
};

const statusStyle = new Map<string, string>();
statusStyle.set('Scheduled', 'bg-blue-200 text-blue-900');
statusStyle.set('Checked-in', 'bg-purple-200 text-purple-900');
statusStyle.set('Progress', 'bg-amber-200 text-amber-900');
statusStyle.set('Completed', 'bg-green-200 text-green-900');
statusStyle.set('Cancelled', 'bg-orange-200 text-orange-900');
statusStyle.set('No-Show', 'bg-red-200 text-red-900');

const statusList: string[] = [
    'Scheduled',
    'Checked-in',
    'Progress',
    'Completed',
    'Cancelled',
    'No-Show',
];
</script>
