<template>
    <form method="post" @submit.prevent="handleCreateMedicalTest" class="h-full flex flex-col space-y-6">
        <h2>Add New Medical Test</h2>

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
</template>

<script setup lang="ts">
import axios from 'axios'
import { inject, ref } from 'vue'
import { Button } from '../ui/button';

defineEmits(['cancel'])

const loadTests = inject<() => void>('LoadTests');

const initialTestForm = {
    name: '',
    applicable_to: 'Both'
}

const medicalTestForm = ref(initialTestForm);

const testSections = ['Obstetrics', 'Gynaecology', 'Both']

const handleCreateMedicalTest = async () => {
    await axios.post('/api/v1/master-data/medical-tests/store', medicalTestForm.value)
    medicalTestForm.value = initialTestForm;
    loadTests!();
}
</script>