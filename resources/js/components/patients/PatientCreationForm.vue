<script setup lang="ts">
import { initialPatientForm } from '@/pages/patients/types';
import axios from 'axios';
import { inject, Ref, ref } from 'vue';
import Button from '../ui/button/Button.vue';
import Overlay from '@/shared/Overlay.vue';
import { countries, genders } from '@/data/dropdowns';

const refresh = inject<() => void>('RefreshPatientTable');
const modalState = inject<Ref<string>>('ModalState');

if (!refresh) {
    throw new Error('Refresh not provided');
}

if (!modalState) {
    throw new Error('modalState not provided');
}

const form = ref(initialPatientForm());

const handleSubmit = async () => {
    await axios.post('/api/v1/patients/store', form.value);
    refresh();
    form.value = initialPatientForm();
    modalState.value = '';
}

const isOpen = () => {
    return modalState.value === 'add-patient'
}

const close = () => {
    modalState.value = ''
}

</script>

<template>
    <Overlay :open="isOpen()" @close="close">
        <div class="size-full flex justify-center items-center">
            <form method="post" class="min-h-100 h-[80%] aspect-4/3 bg-white text-mirage flex flex-col px-12 py-12"
                @click.stop @submit.prevent>

                <h1 class="border-none mb-6 text-xl font-semibold">Add New Patient</h1>

                <div
                    class="h-[80%] flex justify-between [&_input]:h-8 [&_input]:px-2 [&_input]:border [&_input]:border-gray-400">

                    <div class="w-[48%] h-full space-y-4 [&>div]:flex [&>div]:flex-col">
                        <div>
                            <label for="first_name">First Name</label>
                            <input name="first_name" placeholder="First Name" type="text" v-model="form.first_name">
                        </div>

                        <div>
                            <label for="last_name">Last Name</label>
                            <input name="last_name" placeholder="Last Name" type="text" v-model="form.last_name">
                        </div>

                        <div>
                            <label>Gender</label>
                            <select v-model="form.gender" class="h-8 border border-gray-400 pl-2">
                                <option v-for="gender in genders" :value="gender">
                                    {{ gender }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="phone">Phone Number</label>
                            <input name="phone" placeholder="e.g. +230 5123 4567" type="text" v-model="form.phone">
                        </div>

                        <div>
                            <label for="nic">NIC(optional)</label>
                            <input name="nic" placeholder="NIC" type="text" v-model="form.nic">
                        </div>

                        <div>
                            <label for="email">Email(optional)</label>
                            <input name="email" placeholder="e.g. john.doe@example.com" type="text"
                                v-model="form.email">
                        </div>

                    </div>

                    <div class="w-[48%] h-full [&_div]:flex [&_div]:flex-col flex flex-col gap-4">
                        <div>
                            <label for="address">Address(optional)</label>
                            <input name="address" placeholder="Address" type="text" v-model="form.address">
                        </div>

                        <div>
                            <label for="nationality">Nationality</label>
                            <select name="nationality" id="nationality" class="h-8 border border-gray-400 pl-2"
                                v-model="form.nationality">
                                <option v-for="country in countries" :value="country">
                                    {{ country }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="age">Age(optional)</label>
                            <input name="age" placeholder="Age" type="number" v-model="form.age">
                        </div>

                        <div>
                            <label for="remarks">Remarks(optional)</label>
                            <textarea name="remarks" placeholder="Remarks" v-model="form.remarks"
                                class="p-2 border border-gray-400 resize-none" rows="5" />
                        </div>
                    </div>

                </div>

                <div class="flex justify-end gap-2 border-none">
                    <Button @click="close" variant="secondary">Cancel</Button>
                    <Button @click="handleSubmit">Create</Button>
                </div>

            </form>
        </div>
    </Overlay>
</template>