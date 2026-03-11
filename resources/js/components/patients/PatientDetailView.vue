<script setup lang="ts">
import { Patient } from '@/pages/patients/types';
import Overlay from '@/shared/Overlay.vue';
import { inject, provide, ref, Ref, toRef } from 'vue';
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
    patient?: Patient;
}>();

provide('CurrentPatient', toRef(props.patient));

const modalState = inject<Ref<string>>('ModalState');

const currentTab = ref<number>(0);
const openTabHighlight = ref<string>('bg-white text-deep-sea');

const close = () => {
    currentTab.value = 0; // re-initialize tab
    modalState!.value = '';
};

const tabs: { title: string; icon: IconName }[] = [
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
        <div class="flex size-full items-center justify-center">
            <div
                @click.stop
                class="grid aspect-video w-[75%] grid-cols-[25%_auto] grid-rows-[10%_auto] overflow-hidden rounded-2xl bg-white text-gray-500"
            >
                <header
                    class="col-span-2 flex items-center justify-between border-b bg-deep-sea px-8"
                >
                    <h1 class="text-white">
                        <span class="text-lg font-semibold"
                            >Patient {{ patient?.reference }}</span
                        >
                    </h1>
                    <Button variant="destructive" @click="close">
                        <X />
                    </Button>
                </header>

                <nav
                    class="flex size-full flex-col gap-2 border-r bg-deep-sea px-4 pt-16 text-sm *:flex *:h-10 *:cursor-pointer *:items-center *:pl-2 *:duration-300"
                >
                    <div
                        v-for="(tab, index) in tabs"
                        :key="`PAT-${tab}-${index}`"
                        @click="currentTab = index"
                        class="space-x-2 rounded-md pr-2"
                        :class="[
                            currentTab === index
                                ? openTabHighlight
                                : 'text-white/25 hover:bg-white/20 hover:text-white',
                        ]"
                    >
                        <Icon :name="tab.icon" />
                        <span>{{ tab.title }}</span>
                    </div>
                </nav>
                <div class="relative size-full px-8 py-8">
                    <TransitionGroup name="fade">
                        <PatientDetailTab
                            v-if="currentTab === 0"
                            :patient="patient!"
                        />
                        <AppointmentsTab
                            v-if="currentTab === 1"
                            :id="patient!.id"
                        />
                        <PrescriptionsTab
                            v-if="currentTab === 2"
                            :id="patient!.id"
                        />
                        <TestsTab v-if="currentTab === 3" />
                        <MedicalCertificatesTab
                            v-if="currentTab === 4"
                            :id="patient!.id"
                        />
                        <InvestigationFormsTab v-if="currentTab === 5" />
                        <AttachmentsTab
                            v-if="currentTab === 6"
                            :patientId="patient?.['id']"
                        />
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
