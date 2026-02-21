<template>
    <Overlay :open="update" @close="close">
        <div class="size-full flex">
            <form @click.stop method="post" @submit.prevent="handleCreateMedicalTest"
                class="m-auto bg-white w-[30%] rounded-2xl p-6 flex flex-col space-y-6">
                <h2 class="font-semibold">Update Medical Test</h2>

                <div class="form-group">
                    <label for="medicalTestName">Name</label>
                    <input type="text" v-model="medicalTestForm.name" id="medicalTestName" placeholder="Name"
                        class="border border-gray-400">
                </div>

                <div class="form-group">
                    <label for="applicableTo" class="block">Applicable To</label>
                    <select v-model="medicalTestForm.applicable_to" id="applicableTo" class="border border-gray-400">
                        <option v-for="section in testSections" :value="section">
                            {{ section }}
                        </option>
                    </select>

                </div>

                <div class="mt-auto flex gap-2 justify-end">
                    <Button variant="outline" @click="close" type="button">Cancel</Button>
                    <Button type="submit">Update</Button>
                </div>
            </form>
        </div>
    </Overlay>

</template>

<script setup lang="ts">
import axios from 'axios'
import { inject, onMounted, ref, watch } from 'vue'
import { Button } from '../ui/button';
import Overlay from '@/shared/Overlay.vue';
import { MedicalTest } from '@/pages/master_data/medical_tests/MedicalTests.vue';
import { useTimeout } from '@vueuse/core';

const emit = defineEmits(['cancel'])

const props = defineProps<{
    test: MedicalTest
}>()

const loadTests = inject<() => void>('LoadTests');

const medicalTestForm = ref({ ...props.test });
const update = ref(false)

const initialise = () => {
    medicalTestForm.value = { ...props.test }
}

const testSections = ['Obstetrics', 'Gynaecology', 'Both']

const handleCreateMedicalTest = async () => {
    await axios.put(`/api/v1/master-data/medical-tests/${props.test.id}/update`, medicalTestForm.value)
    loadTests!();
    close()
}

const close = () => {
    update.value = false
    useTimeout(200, {
        callback: () => {
            emit('cancel')
        }
    })
}

onMounted(() => {
    initialise();
    update.value = true
})

</script>