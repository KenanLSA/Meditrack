<template>
    <form method="post" @submit.prevent="handleCreate" class="w-3/5 space-y-8">
        <div class="flex flex-col">
            <label for="prescription_diagnosis">Diagnosis</label>
            <input id="prescription_diagnosis" type="text" placeholder="Diagnosis" v-model="form.diagnosis">
        </div>

        <div>
            <p>Medicine</p>
            <template v-for="(med, idx) in form.medicines">
                <p>Medecine {{ idx + 1 }}</p>
                <div class="flex">
                    <div>
                        <input type="text" v-model="med.name" placeholder="Name">
                        <input type="text" v-model="med.dosage" placeholder="Dosage">
                    </div>
                    <div>
                        <input type="text" v-model="med.frequency" placeholder="Frequency">
                        <input type="text" v-model="med.duration" placeholder="Duration">
                    </div>
                </div>

            </template>

            <a class="text-deep-sea text-xs cursor-pointer underline decoration-dotted decoration-deep-sea"
                @click="addMedicine">Add
                Medicine</a>
        </div>

        <div class="flex flex-col">
            <label for="prescription-doctor-notes">Doctor Notes(optional)</label>
            <input id="prescription-doctor-notes" type="text" placeholder="Notes" v-model="form.doctor_notes">
        </div>

        <div>
            <p>Medical Tests</p>
            <ul class="grid grid-cols-2 auto-rows-auto">
                <li v-for="test in medical_tests" class="flex items-center gap-2">
                    <input type="checkbox" :value="test.id" v-model="form.medical_tests">
                    <label>{{ test.name }}</label>
                </li>
            </ul>
        </div>



        <Button type="submit">Save</Button>
    </form>
</template>

<script setup lang="ts">
import { MedicalTest } from '@/pages/master_data/medical_tests/MedicalTests.vue';
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';


const props = defineProps<{
    id: number
    consultation_type: string
}>()

const emits = defineEmits(['saved'])

interface Medicine {
    name: string;
    dosage: string;
    frequency: string;
    duration: string
}

interface PrescriptionForm {
    appointment_id: number;
    diagnosis: string;
    medicines: Medicine[]
    doctor_notes: string;
    medical_tests: number[]
}

const initialForm: () => PrescriptionForm = () => ({
    appointment_id: props.id,
    diagnosis: '',
    medicines: [],
    doctor_notes: '',
    medical_tests: []
})

const addMedicine = () => {
    form.medicines.push({
        name: '',
        dosage: '',
        frequency: '',
        duration: ''
    })
}

const form = reactive<PrescriptionForm>(initialForm())
const medical_tests = ref<MedicalTest[]>([])

const handleCreate = async () => {
    await axios.post(`/api/v1/prescriptions/store`, form, {
        headers: {
            'Content-Type': 'application/json'
        }
    });
    emits('saved');
}

onMounted(async () => {
    medical_tests.value = (await axios.get('/api/v1/master-data/medical-tests', {
        params: {
            filter_by: props.consultation_type
        }
    })).data;
});
</script>