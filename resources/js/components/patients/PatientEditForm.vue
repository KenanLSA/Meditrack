<template>
    <Overlay :open="modalState === 'edit'" @close="close">
        <div class="size-full flex justify-center items-center">
            <form method="post" class="min-h-100 h-[80%] aspect-5/3 bg-white text-mirage flex flex-col px-8 py-12"
                @click.stop @submit.prevent>

                <h1 class="border-none mb-6 text-xl font-semibold">Edit Patient - {{ localPatient.reference }}</h1>

                <div
                    class="h-[80%] flex justify-between [&_input]:h-8 [&_input]:px-2 [&_input]:border [&_input]:border-gray-400">

                    <div class="w-[45%] h-full space-y-4 [&>div]:flex [&>div]:flex-col">
                        <div>
                            <label for="first_name">First Name</label>
                            <input name="first_name" placeholder="First Name" type="text"
                                v-model="localPatient.first_name">
                        </div>

                        <div>
                            <label for="last_name">Last Name</label>
                            <input name="last_name" placeholder="Last Name" type="text"
                                v-model="localPatient.last_name">
                        </div>

                        <div>
                            <label>Gender</label>
                            <div class="flex *:gap-2">
                                <div class="w-1/2 flex items-center">
                                    <label for="gender-male">Male</label>
                                    <input type="radio" name="gender-male" v-model="localPatient.gender" value="male" />
                                </div>

                                <div class="w-1/2 flex items-center">
                                    <label for="gender-female  w-20">Female</label>
                                    <input type="radio" name="gender-female" v-model="localPatient.gender"
                                        value="female" />
                                </div>
                            </div>

                        </div>

                        <div>
                            <label for="phone">Phone Number</label>
                            <input name="phone" placeholder="e.g. +230 5123 4567" type="text"
                                v-model="localPatient.phone">
                        </div>

                        <div>
                            <label for="nic">NIC(optional)</label>
                            <input name="nic" placeholder="NIC" type="text" v-model="localPatient.nic">
                        </div>

                        <div>
                            <label for="email">Email(optional)</label>
                            <input name="email" placeholder="e.g. john.doe@example.com" type="text"
                                v-model="localPatient.email">
                        </div>

                    </div>

                    <div class="w-[45%] h-full [&_div]:flex [&_div]:flex-col flex flex-col gap-4">
                        <div>
                            <label for="address">Address(optional)</label>
                            <input name="address" placeholder="Address" type="text" v-model="localPatient.address">
                        </div>

                        <div>
                            <label for="nationality">Nationality</label>
                            <input name="nationality" placeholder="Nationality" type="text"
                                v-model="localPatient.nationality">
                        </div>

                        <div>
                            <label for="age">Age(optional)</label>
                            <input name="age" placeholder="Age" type="number" v-model="localPatient.age">
                        </div>

                        <div>
                            <label for="remarks">Remarks(optional)</label>
                            <textarea name="remarks" placeholder="Remarks" v-model="localPatient.remarks"
                                class="p-2 border border-gray-400 resize-none" rows="5" />
                        </div>
                    </div>

                </div>

                <div class="flex justify-end gap-2 border-none">
                    <Button @click="modalState! = ''" variant="secondary">Cancel</Button>
                    <Button @click="handleSubmit">Update</Button>
                </div>

            </form>
        </div>
    </Overlay>

</template>

<script setup lang="ts">
import { Patient } from '@/pages/patients/types';
import Overlay from '@/shared/Overlay.vue';
import axios from 'axios';
import { inject, ref, Ref, watch } from 'vue';
import Button from '../ui/button/Button.vue';

const props = defineProps<{
    patient: Patient
}>()

const localPatient = ref<Patient>({ ...props.patient });

watch(() => props.patient, () => {
    localPatient.value = { ...props.patient };
}, {
    immediate: true
})

const modalState = inject<Ref<string>>('ModalState');
const refresh = inject<() => void>('RefreshPatientTable');

const handleSubmit = async () => {
    await axios.patch(`/api/v1/patients/${localPatient.value.id}/update`, localPatient.value);
    refresh!();
    modalState!.value = '';
}

const close = () => {
    modalState!.value = ''
}
</script>