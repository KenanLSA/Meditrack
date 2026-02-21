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
        <div class="size-full flex justify-center items-center gap-x-2">
            <form @submit.prevent @click.stop
                class="bg-white w-[50%] aspect-5/4 rounded-3xl grid grid-cols-1 grid-rows-[15%_auto_15%] gap-2 px-8">
                <h1 class="h-full text-xl font-semibold flex items-center border-b border-gray-300">Add
                    New Patient
                </h1>
                <div class="grid grid-cols-2 grid-rows-[40%_60%] gap-4 mt-2">

                    <!-- Basic Info -->
                    <div class="col-span-2 grid grid-cols-1 grid-rows-[20%_auto] gap-0">
                        <h2 class="font-semibold text-gray-600 col-span-2">Basic Info</h2>
                        <div class="*:w-1/2 *:h-full flex gap-4">
                            <div class="[&>div]:flex [&>div]:flex-col space-y-4">
                                <div>
                                    <label for="first_name">First Name</label>
                                    <input name="first_name" placeholder="First Name" type="text"
                                        v-model="form.first_name">
                                </div>
                                <div>
                                    <label for="last_name">Last Name</label>
                                    <input name="last_name" placeholder="Last Name" type="text"
                                        v-model="form.last_name">
                                </div>
                            </div>
                            <div class="[&>div]:flex [&>div]:flex-col space-y-4">
                                <div>
                                    <label>Gender</label>
                                    <select v-model="form.gender" class="h-8 border border-gray-400 pl-2">
                                        <option v-for="gender in genders" :value="gender">
                                            {{ gender }}
                                        </option>
                                    </select>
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
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="[&>div]:flex [&>div]:flex-col space-y-4">
                        <h2 class="font-semibold text-gray-600">Contact Info</h2>
                        <div>
                            <label for="phone">Phone Number</label>
                            <input name="phone" placeholder="e.g. +230 5123 4567" type="text" v-model="form.phone">
                        </div>
                        <div>
                            <label for="email">Email(optional)</label>
                            <input name="email" placeholder="e.g. john.doe@example.com" type="text"
                                v-model="form.email">
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="grid grid-cols-2 grid-rows-[15%_auto_auto] gap-x-4">
                        <h2 class="font-semibold text-gray-600 col-span-2">Additional Info</h2>
                        <div>
                            <label for="age">Age(optional)</label>
                            <input name="age" placeholder="Age" type="number" v-model="form.age" class="w-full">
                        </div>
                        <div>
                            <label for="nic">NIC(optional)</label>
                            <input name="nic" placeholder="NIC" type="text" v-model="form.nic" class="w-full">
                        </div>
                        <div>
                            <label for="address">Address(optional)</label>
                            <textarea name="address" placeholder="Address" type="text" v-model="form.address"
                                class="p-2 border border-gray-400 resize-none w-full rounded-md" />
                        </div>
                        <div>
                            <label for="remarks">Remarks(optional)</label>
                            <textarea name="remarks" placeholder="Remarks" v-model="form.remarks"
                                class="p-2 border border-gray-400 resize-none w-full rounded-md" />
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-2 border-t border-gray-300 items-center">
                    <Button @click="close" variant="secondary">Cancel</Button>
                    <Button @click="handleSubmit">Save</Button>
                </div>
            </form>
        </div>
    </Overlay>
</template>