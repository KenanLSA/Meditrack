<template>
    <Overlay :open="open" @close="handleClose">
        <div class="flex size-full">
            <div
                @click.stop
                class="m-auto grid aspect-5/3 w-[75%] grid-cols-[25%_auto] grid-rows-[10%_auto] overflow-hidden rounded-xl bg-white"
            >
                <div
                    class="col-span-2 flex items-center justify-between border-b border-white bg-deep-sea px-4"
                >
                    <h1 class="text-lg font-semibold text-white">
                        {{ appointment.reference }} -
                        {{ appointment.patient_name }}
                    </h1>
                    <Button variant="destructive" @click="handleClose">
                        <X />
                    </Button>
                </div>
                <div class="size-full bg-deep-sea px-4 pt-24">
                    <ul class="h-full w-full space-y-2">
                        <li
                            v-for="(tab, idx) in tabs"
                            :key="`APT-${tab}-${idx}`"
                            @click="activeTab = tab.title"
                            :class="
                                tab.title === activeTab
                                    ? activeTabStyle
                                    : 'text-gray-400 hover:bg-white/20 hover:text-gray-200'
                            "
                            class="flex h-10 cursor-pointer items-center gap-2 rounded-sm pl-2 text-sm"
                        >
                            <Icon :name="tab.icon" />
                            <span>{{ tab.title }}</span>
                        </li>
                    </ul>
                </div>
                <div class="size-full overflow-scroll px-8 py-12">
                    <AppointmentDetailTab
                        v-if="activeTab === tabs[0].title"
                        :appointment="appointment"
                    />
                    <AppointmentInvoiceTab
                        v-if="activeTab === tabs[4].title"
                        :appointment="appointment"
                    />
                    <AppointmentMedicalCertificateTab
                        v-if="activeTab === 'Medical Certificate'"
                        :appointment="appointment"
                    />
                    <AppointmentMedicalReportTab
                        v-if="activeTab === 'Medical Report'"
                        :appointment="appointment"
                    />
                    <AppointmentPrescriptionTab
                        v-if="activeTab === 'Prescription'"
                        :appointment="appointment"
                    />
                </div>
            </div>
        </div>
    </Overlay>
</template>

<script setup lang="ts">
import Overlay from '@/shared/Overlay.vue';
import { Appointment } from '@/types/appointments';
import { ref } from 'vue';
import AppointmentDetailTab from './tabs/AppointmentDetailTab.vue';
import AppointmentInvoiceTab from './tabs/AppointmentInvoiceTab.vue';
import AppointmentPrescriptionTab from './tabs/AppointmentPrescriptionTab.vue';
import AppointmentMedicalCertificateTab from './tabs/AppointmentMedicalCertificateTab.vue';
import AppointmentMedicalReportTab from './tabs/AppointmentMedicalReportTab.vue';
import Icon, { IconName } from '../ui/Icon.vue';

import { X } from 'lucide-vue-next';
import { Button } from '../ui/button';

defineProps<{
    open: boolean;
    appointment: Appointment;
}>();

const emits = defineEmits(['close']);

const tabs: { title: string; icon: IconName }[] = [
    { title: 'Appointment Details', icon: 'User' },
    { title: 'Prescription', icon: 'Bandage' },
    { title: 'Medical Report', icon: 'FlaskConical' },
    { title: 'Medical Certificate', icon: 'FileText' },
    { title: 'Invoice', icon: 'Newspaper' },
];

const activeTab = ref<string>(tabs[0].title);
const activeTabStyle = ref('bg-gray-100 text-gray-700');

const handleClose = () => {
    activeTab.value = tabs[0].title;
    emits('close');
};
</script>
