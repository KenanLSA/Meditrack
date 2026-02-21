<template>
    <Overlay :open="create" @close="$emit('cancel')">
        <div class="size-full flex">
            <form @click.stop method="post" @submit.prevent="handleCreateMedicalTest"
                class="m-auto bg-white w-[30%] rounded-2xl p-6 flex flex-col space-y-6">
                <h2 class="font-semibold">Add New Medical Test</h2>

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
                    <Button variant="outline" @click="$emit('cancel')">Cancel</Button>
                    <Button type="submit">Add</Button>
                </div>
            </form>
        </div>
    </Overlay>

</template>

<script setup lang="ts">
import axios from 'axios'
import { inject, onMounted, ref } from 'vue'
import { Button } from '../ui/button';
import Overlay from '@/shared/Overlay.vue';

const emit = defineEmits(['cancel'])

defineProps<{
    create: boolean
}>()

const loadTests = inject<() => void>('LoadTests');

const initialTestForm = () => ({
    name: '',
    applicable_to: 'Both'
})

const medicalTestForm = ref(initialTestForm());

const testSections = ['Obstetrics', 'Gynaecology', 'Both']

const handleCreateMedicalTest = async () => {
    await axios.post('/api/v1/master-data/medical-tests/store', medicalTestForm.value)
    medicalTestForm.value = initialTestForm()
    emit('cancel');
    loadTests!();
}

</script>