<template>
    <form method="post" @submit.prevent="handleCreate"
        class="space-y-8 [&_textarea]:w-full [&_textarea]:border [&_textarea]:h-24 [&_textarea]:p-2 [&_textarea]:resize-none [&_textarea]:rounded-lg [&_label]:font-semibold [&_label]:text-sm [&_input]:border-gray-200!">
        <div class="flex flex-col">
            <label for="prescription_diagnosis">Diagnosis</label>
            <textarea id="prescription_diagnosis" type="text" placeholder="Diagnosis" v-model="form.diagnosis" />
        </div>

        <div class="w-full">
            <p>Medicine</p>
            <template v-for="(med, idx) in form.medicines">
                <p>Medecine {{ idx + 1 }}</p>
                <div class="flex w-full  justify-between *:w-1/4 gap-2">
                    <input type="text" v-model="med.name" placeholder="Name">
                    <input type="text" v-model="med.dosage" placeholder="Dosage">
                    <input type="text" v-model="med.frequency" placeholder="Frequency">
                    <input type="text" v-model="med.duration" placeholder="Duration">
                </div>
            </template>

            <a class="text-deep-sea text-xs cursor-pointer underline decoration-dotted decoration-deep-sea"
                @click="addMedicine">Add
                Medicine</a>
        </div>

        <div class="flex flex-col">
            <label for="prescription-doctor-notes">Doctor Notes(optional)</label>
            <textarea id="prescription-doctor-notes" type="text" placeholder="Notes" v-model="form.doctor_notes" />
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

        <footer class="flex justify-end gap-2">
            <Button @click.prevent="$emit('cancel')" variant="outline" type="button">Cancel</Button>
            <Button type="submit">{{ edit ? 'Save' : 'Create' }}</Button>
        </footer>
    </form>
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { MedicalTest } from '@/pages/master_data/medical_tests/MedicalTests.vue';
import axios from 'axios';
import { inject, onMounted, reactive, Ref, ref } from 'vue';


const prescription = inject<Ref>('CurrentPrescription');

const props = defineProps<{
    id: number
    consultation_type: string
    edit: boolean
}>()

const emits = defineEmits(['saved', 'cancel'])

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
    if (props.edit) {
        await axios.put(`/api/v1/prescriptions/${prescription?.value.id}`, form, {
            headers: {
                'Content-Type': 'application/json'
            }
        });
    } else {
        await axios.post(`/api/v1/prescriptions/store`, form, {
            headers: {
                'Content-Type': 'application/json'
            }
        });
    }

    emits('saved');
    emits('cancel');
}

onMounted(async () => {
    medical_tests.value = (await axios.get('/api/v1/master-data/medical-tests', {
        params: {
            filter_by: props.consultation_type
        }
    })).data;

    if (props.edit) {
        if (!prescription?.value) return;

        form.diagnosis = prescription.value.diagnosis
        form.appointment_id = prescription.value.appointment_id
        form.doctor_notes = prescription.value.doctor_notes
        form.medicines = prescription.value.medicines
        console.log(prescription.value.tests)
        form.medical_tests = prescription.value.tests.map((m: any) => m.id)
    }
});
</script>