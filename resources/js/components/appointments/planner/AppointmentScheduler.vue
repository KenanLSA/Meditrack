<template>
    <div class="space-y-6">
        <!-- Legend -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap gap-4 text-sm text-slate-700">
                <div v-for="status in legendItems" :key="status.label" class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full" :class="status.dotClass" />
                    <span class="font-medium">{{ status.label }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-slate-400" />
                    <span class="font-medium">Not Available</span>
                </div>
            </div>
        </section>

        <!-- Planner Grid -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-auto p-4">
                <div
                    class="relative m-auto grid min-w-full auto-cols-[minmax(160px,1fr)] grid-flow-col grid-cols-[110px] grid-rows-[repeat(22,56px)] gap-2 bg-slate-50 p-2 rounded-xl">
                    <!-- Top-left -->
                    <div class="col-start-1 row-start-1 rounded-xl border bg-white"></div>

                    <!-- Location headers -->
                    <div v-for="(location, idx) in locations" :key="location.id"
                        class="row-start-1 flex items-center rounded-xl bg-deep-sea px-4 text-sm font-semibold text-white"
                        :style="{ gridColumnStart: idx + 2 }">
                        {{ location.name }}
                    </div>

                    <!-- Time column -->
                    <div v-for="(time, idx) in times" :key="time"
                        class="col-start-1 rounded-xl border bg-white px-3 py-2 text-sm"
                        :style="{ gridRowStart: idx + 2 }">
                        {{ time }}
                    </div>

                    <!-- Cells -->
                    <template v-for="(c, idx) in cells" :key="idx">
                        <div v-for="(a, cnt) in c.appointments" :key="`${idx}-${cnt}`"
                            class="flex items-center rounded-xl border px-3 py-2 text-xs font-semibold cursor-pointer"
                            :class="[
                                a.appointment
                                    ? statusStyle.get(a.appointment.status)
                                    : (isTimePassed(times[Number(cnt)]) && isToday()) || isDatePassed()
                                        ? 'cursor-not-allowed! bg-slate-200 text-slate-500'
                                        : 'cursor-pointer bg-white hover:bg-slate-100 text-slate-600',
                            ]" :style="{ gridColumnStart: idx + 2, gridRowStart: Number(cnt) + 2 }"
                            @contextmenu.prevent="
                                handle_right_click(
                                    $event,
                                    times[Number(cnt)],
                                    locations[idx].id,
                                    a.appointment,
                                )
                                ">
                            <span v-if="a.appointment">
                                {{ a.appointment.patient_name }}
                            </span>

                            <!-- 👇 THIS IS THE MAIN CHANGE -->
                            <span v-else>
                                {{
                                    ((isTimePassed(times[Number(cnt)]) && isToday()) || isDatePassed())
                                        ? 'Not Available'
                                        : 'Available'
                                }}
                            </span>
                        </div>
                    </template>
                </div>
            </div>
        </section>
    </div>

    <!-- Modals -->
    <AppointmentDetailView v-if="aptToDetail" :open="detail" :appointment="aptToDetail" @close="detail = false" />

    <AppointmentCreationForm :create="create" @cancel="handleCloseCreate" :form="creationForm" />

    <!-- Context Menu -->
    <ul v-if="visible" ref="contextMenuRef"
        class="absolute z-50 w-52 space-y-1 rounded-xl border bg-white p-2 shadow-xl"
        :style="{ top: y + 'px', left: x + 'px' }">
        <li class="p-2 hover:bg-gray-100 rounded-md cursor-pointer" @click="showStatusDropdown = true">
            <span>Set Status</span>
            <ChevronRight class="h-4" />
        </li>
        <ul v-if="showStatusDropdown"
            class="absolute top-0 left-51 w-50 rounded-sm p-2 cursor-pointer bg-white shadow-xl shadow-gray-200 *:py-2 *:pl-2">
            <li v-for="(s, idx) in statusList" class="not-disabled:hover:bg-gray-100 rounded-md" :key="s + '-' + idx"
                @click="updateStatus(s)" :class="aptToDetail!.status === s
                    ? 'cursor-not-allowed bg-deep-sea/20'
                    : ''
                    ">
                {{ s }}
            </li>
        </ul>
        <li @click="handleOpenDetail" class="p-2 hover:bg-gray-100 rounded-md cursor-pointer">
            Detail View
        </li>
        <li @click="handleOpenInvoiceModal" class="p-2 hover:bg-gray-100 rounded-md cursor-pointer">
            Generate Invoice
        </li>
    </ul>

    <InvoiceGenerationModal v-if="aptToDetail" :open="generateInvoice" :appointment="aptToDetail"
        @close="generateInvoice = false" />
</template>

<script setup lang="ts">
import { onClickOutside } from '@vueuse/core';
import axios from 'axios';
import dayjs from 'dayjs';
import { onMounted, provide, ref, watch, computed } from 'vue';

import InvoiceGenerationModal from '@/components/appointments/invoice/InvoiceGenerationModal.vue';
import AppointmentCreationForm from '../AppointmentCreationForm.vue';
import AppointmentDetailView from '../AppointmentDetailView.vue';

import type { Location } from '@/pages/master_data/locations/Locations.vue';
import type { Appointment, AppointmentForm } from '@/types/appointments';
import { initialAppointmentCreationForm } from '@/types/appointments';

const locations = ref<Location[]>([]);
const appointments = ref<Appointment[]>([]);
const visible = ref(false);
const contextMenuRef = ref<HTMLElement | null>(null);

const create = ref(false);
const detail = ref(false);
const generateInvoice = ref(false);
const aptToDetail = ref<Appointment | null>(null);

const showStatusDropdown = ref(false);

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

const props = defineProps<{ date: string }>();

const cells = ref<any[]>([]);
const creationForm = ref<AppointmentForm>();

const refresh = async () => {
    appointments.value = (await axios.get(`/api/v1/appointments`, {
        params: { date: props.date }
    })).data;

    appointments.value = appointments.value.filter(a => a.date === props.date);
    cells.value = initializeCells();
};

provide('RefreshAppointmentTable', refresh);

watch(() => props.date, refresh);

onMounted(async () => {
    locations.value = (await axios.get('/api/v1/master-data/locations')).data;
    await refresh();
});

const times = generateTimes();

function generateTimes(from = '09:00', to = '19:00', interval = 30) {
    const result: string[] = [];
    let [h, m] = from.split(':').map(Number);
    const [eh, em] = to.split(':').map(Number);

    while (h < eh || (h === eh && m <= em)) {
        result.push(`${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`);
        m += interval;
        if (m === 60) { m = 0; h++; }
    }
    return result;
}

const handle_right_click = (e: MouseEvent, time: string, location: number, appointment?: Appointment) => {
    if (appointment) {
        visible.value = true;
        aptToDetail.value = appointment;
        x.value = e.clientX;
        y.value = e.clientY;
    } else {
        if ((isTimePassed(time) && isToday()) || isDatePassed()) return;

        creationForm.value = { ...initialAppointmentCreationForm };
        creationForm.value.date = props.date;
        creationForm.value.location_id = location;
        creationForm.value.start_time = time;
        create.value = true;
    }
};

const isTimePassed = (time: string) => {
    const now = new Date();
    const [h, m] = time.split(':').map(Number);
    return h < now.getHours() || (h === now.getHours() && m < now.getMinutes());
};

const isDatePassed = () => dayjs(props.date).isBefore(dayjs(), 'day');
const isToday = () => dayjs(props.date).isSame(dayjs(), 'day');

const handleCloseCreate = () => create.value = false;
const handleOpenDetail = () => { visible.value = false; detail.value = true; };
const handleOpenInvoiceModal = () => { visible.value = false; generateInvoice.value = true; };

const close = () => {
    visible.value = false
    showStatusDropdown.value = false;
};
onClickOutside(contextMenuRef, close);

const initializeCells = () => {
    return locations.value.map(location => {
        const row: any = { appointments: [] };

        for (const t of times) {
            const found = appointments.value.find(
                a => a.location === location.name && t === a.time_slot.substring(0, 5)
            );
            row.appointments.push({ time: t, appointment: found });
        }

        return row;
    });
};

const statusStyle = new Map<string, string>([
    ['Scheduled', 'bg-blue-100 text-blue-800'],
    ['Checked-in', 'bg-purple-100 text-purple-800'],
    ['Progress', 'bg-amber-100 text-amber-800'],
    ['Completed', 'bg-green-100 text-green-800'],
    ['Cancelled', 'bg-orange-100 text-orange-800'],
    ['No-Show', 'bg-red-100 text-red-800'],
]);

const legendItems = computed(() => [
    { label: 'Scheduled', dotClass: 'bg-blue-500' },
    { label: 'Checked-in', dotClass: 'bg-purple-500' },
    { label: 'Progress', dotClass: 'bg-amber-500' },
    { label: 'Completed', dotClass: 'bg-green-500' },
    { label: 'Cancelled', dotClass: 'bg-orange-500' },
    { label: 'No-Show', dotClass: 'bg-red-500' },
]);

const x = ref(0);
const y = ref(0);

const statusList: string[] = [
    // 'Scheduled',
    // 'Checked-in',
    // 'Progress',
    // 'Completed',
    'Cancelled',
    'No-Show',
];
</script>