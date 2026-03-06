<template>
    <Overlay :open="open" @close="handleClose">
        <div class="size-full flex">
            <div @click.stop class="w-[75%] aspect-5/3 m-auto bg-white py-16 px-8 rounded-3xl flex gap-8">
                <div class="w-[25%] pt-16">
                    <ul class="w-full h-full *:h-8 space-y-2">
                        <li v-for="(tab, idx) in tabs" :key="`APT-${tab}-${idx}`" @click="activeTab = tab"
                            :class="tab === activeTab ? activeTabStyle : 'text-gray-500 hover:bg-gray-100'"
                            class="flex items-center pl-2 rounded-sm text-sm cursor-pointer">
                            {{ tab }}
                        </li>
                    </ul>
                </div>
                <div class="w-full size-full overflow-auto">
                    <AppointmentDetailTab v-if="activeTab === tabs[0]" :appointment="appointment" />
                    <AppointmentInvoiceTab v-if="activeTab === tabs[4]" :appointment="appointment" />
                    <AppointmentMedicalCertificateTab v-if="activeTab === 'Medical Certificate'"
                        :appointment="appointment" />
                    <AppointmentMedicalReportTab v-if="activeTab === 'Medical Report'" :appointment="appointment" />
                    <AppointmentPrescriptionTab v-if="activeTab === 'Prescription'" :appointment="appointment" />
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

defineProps<{
    open: boolean
    appointment: Appointment
}>()

const emits = defineEmits(['close'])

const activeTab = ref<string>('Details');
const activeTabStyle = ref('bg-gray-100 text-gray-700')

const tabs = [
    'Details',
    'Prescription',
    'Medical Report',
    'Medical Certificate',
    'Invoice(s)'
]

const handleClose = () => {
    activeTab.value = 'Details'
    emits('close')
}

</script>