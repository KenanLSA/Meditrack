<script setup lang="ts">
import { Patient } from '@/pages/patients/types';
import Overlay from '@/shared/Overlay.vue';
import { inject, InjectionKey, provide, ref, Ref, toRef } from 'vue';
import PatientDetailTab from './tabs/PatientDetailTab.vue';
import AppointmentsTab from './tabs/AppointmentsTab.vue';
import PrescriptionsTab from './tabs/PrescriptionsTab.vue';
import TestsTab from './tabs/TestsTab.vue';
import MedicalCertificatesTab from './tabs/MedicalCertificatesTab.vue';
import InvestigationFormsTab from './tabs/InvestigationFormsTab.vue';
import AttachmentsTab from './tabs/AttachmentsTab.vue';
import { X } from 'lucide-vue-next';
import Button from '../ui/button/Button.vue';
import Icon, { IconName } from '../ui/Icon.vue';

const props = defineProps<{
    patient?: Patient
}>();

provide('CurrentPatient', toRef(props.patient))

const modalState = inject<Ref<string>>('ModalState');

const currentTab = ref<number>(0)
const openTabHighlight = ref<string>('bg-white text-deep-sea');

const close = () => {
    currentTab.value = 0; // re-initialize tab
    modalState!.value = '';
}

const tabs: { title: string, icon: IconName }[] = [
    { title: 'Patient Details', icon: 'User' },
    { title: 'Appointments', icon: 'CalendarClock' },
    { title: 'Prescriptions', icon: 'Bandage' },
    { title: 'Tests', icon: 'FlaskConical' },
    { title: 'Medical Certificates', icon: 'FileText' },
    { title: 'Investigation Forms', icon: 'NotepadText' },
    { title: 'Attachments', icon: 'Paperclip' },
];

</script>

<template>
    <Overlay :open="modalState === 'detail'" @close="close">
        <div class="size-full flex justify-center items-center">
            <div @click.stop class="bg-white text-gray-500 aspect-video w-[75%] grid grid-cols-[25%_auto] grid-rows-[10%_auto] rounded-2xl overflow-hidden">
                <header class="flex justify-between items-center border-b col-span-2 px-8 bg-deep-sea">
                    <h1 class="text-white">
                        <span class="font-semibold text-lg">Patient {{ patient?.reference }}</span>
                    </h1>
                    <Button variant="destructive" @click="close">
                        <X />
                    </Button>
                </header>

                    <nav
                        class="border-r size-full flex flex-col *:cursor-pointer *:h-10 *:pl-2 *:flex *:items-center *:duration-300 gap-2 px-4 pt-16 text-sm bg-deep-sea">
                        <div v-for="(tab, index) in tabs" :key="`PAT-${tab}-${index}`" @click="currentTab = index" class="rounded-md pr-2 space-x-2"
                            :class="[currentTab === index ? openTabHighlight : 'hover:text-white text-white/25 hover:bg-white/20 ']">
                            <Icon :name="tab.icon" />
                            <span>{{ tab.title }}</span>
                        </div>
                    </nav>
                    <div class="size-full py-8 px-8 relative">
                        <TransitionGroup name="fade">
                            <PatientDetailTab v-if="currentTab === 0" :patient="patient!" />
                            <AppointmentsTab v-if="currentTab === 1" :id="patient!.id" />
                            <PrescriptionsTab v-if="currentTab === 2" />
                            <TestsTab v-if="currentTab === 3" />
                            <MedicalCertificatesTab v-if="currentTab === 4" />
                            <InvestigationFormsTab v-if="currentTab === 5" />
                            <AttachmentsTab v-if="currentTab === 6" :patientId="patient?.['id']" />
                        </TransitionGroup>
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
