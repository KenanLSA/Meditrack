<script setup lang="ts">
import { Patient } from '@/pages/patients/types';
import Overlay from '@/shared/Overlay.vue';
import { inject, ref, Ref } from 'vue';
import PatientDetailTab from './tabs/PatientDetailTab.vue';
import AppointmentsTab from './tabs/AppointmentsTab.vue';
import PrescriptionsTab from './tabs/PrescriptionsTab.vue';
import TestsTab from './tabs/TestsTab.vue';
import MedicalCertificatesTab from './tabs/MedicalCertificatesTab.vue';
import InvestigationFormsTab from './tabs/InvestigationFormsTab.vue';
import AttachmentsTab from './tabs/AttachmentsTab.vue';

defineProps<{
    patient?: Patient
}>();

const modalState = inject<Ref<string>>('ModalState');

const currentTab = ref<number>(0)
const openTabHighlight = ref<string>('bg-mirage text-white');

const close = () => {
    currentTab.value = 0; // re-initialize tab
    modalState!.value = '';
}

const tabs: string[] = ['Patient Details', 'Appointments', 'Prescriptions', 'Tests', 'Medical Certificates', 'Investigation Forms', 'Attachments'];

</script>

<template>
    <Overlay :open="modalState === 'detail'" @close="close">
        <div class="size-full flex justify-center items-center">
            <div @click.stop class="bg-white text-gray-500 aspect-13/8 w-[75%] flex flex-col py-12 px-8 gap-6">
                <h1 class="text-mirage">
                    <span class="font-semibold text-lg">Patient {{ patient?.reference }}</span>
                </h1>
                <div class="h-full flex">
                    <nav
                        class="border-r h-full w-[25%] flex flex-col *:cursor-pointer *:not-last:border-b *:h-10 *:pl-2 *:flex *:items-center *:duration-300">
                        <div v-for="(tab, index) in tabs" @click="currentTab = index"
                            :class="[currentTab === index ? openTabHighlight : 'hover:text-mirage hover:bg-mirage/20 ']">
                            {{ tab }}
                        </div>
                    </nav>
                    <div class="size-full py-2 px-8 relative">
                        <TransitionGroup name="fade">
                            <PatientDetailTab v-if="currentTab === 0" :patient="patient!" />
                            <AppointmentsTab v-if="currentTab === 1" />
                            <PrescriptionsTab v-if="currentTab === 2" />
                            <TestsTab v-if="currentTab === 3" />
                            <MedicalCertificatesTab v-if="currentTab === 4" />
                            <InvestigationFormsTab v-if="currentTab === 5" />
                            <AttachmentsTab v-if="currentTab === 6" :patientId="patient?.['id']" />
                        </TransitionGroup>
                    </div>
                </div>

            </div>
        </div>
    </Overlay>
</template>

<style lang="css" scoped>
.fade-leave-active {
    position: absolute;
    z-index: -1;
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 150ms ease-in-out;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>