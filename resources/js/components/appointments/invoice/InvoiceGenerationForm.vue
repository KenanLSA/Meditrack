<template>
    <form method="post" @submit.prevent="handleInvoiceCreation"
        class="w-full space-y-4 *:flex *:flex-col [&_label]:text-sm [&_label]:font-semibold">
        <div>
            <label for="invoice_price" class="block">Consultation Fee</label>
            <input type="number" min="0" step="0.01" name="" id="invoice_price" v-model="form.consultation_fee" />
        </div>
        <div>
            <label>Selected Medical Tests</label>
            <ul class="columns-3">
                <li class="flex items-center gap-2" v-for="test in tests" :key="test.id">
                    <input type="checkbox" name="" :id="test.name" :value="test.id" v-model="form.medical_tests" />
                    <label :for="test.name">{{ test.name }}</label>
                </li>
            </ul>
        </div>
        <div>
            <label for="apt-additional-services">Additional Tests</label>
            <textarea id="apt-additional-services" v-model="form.additional_services"
                class="resize-none rounded-sm border border-gray-400 p-4" />
        </div>

        <div class="w-full flex flex-row! items-center justify-end gap-2">
            <Button size="sm" variant="outline" type="button" @click.prevent="$emit('cancel')">Cancel</Button>
            <Button size="sm" type="submit">{{ edit ? 'Save' : 'Create' }}</Button>
        </div>

    </form>
</template>

<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { MedicalTest } from '@/pages/master_data/medical_tests/MedicalTests.vue';
import axios from 'axios';
import { inject, onMounted, Ref, ref } from 'vue';

const props = defineProps<{
    appointment_id: number;
    consultation_type: string;
    edit: boolean
}>();

const emit = defineEmits(['success', 'cancel']);

const invoice = inject<Ref>('CurrentInvoice');

const refreshScheduler = inject<() => Promise<void>>('RefreshAppointmentTable')

if (!refreshScheduler) {
    throw new Error()
}

const initialInvoiceForm = () => ({
    appointment_id: props.appointment_id,
    consultation_fee: 0,
    medical_tests: [],
    additional_services: '',
});

const handleInvoiceCreation = async () => {
    if (props.edit && invoice) {
        await axios.put(`/api/v1/invoices/${invoice.value.id}`, form.value)
        emit('cancel')
    } else {
        await axios.post('/api/v1/invoices', form.value);
        refreshScheduler()
    }
    emit('success');
};

const form = ref(initialInvoiceForm());
const tests = ref<MedicalTest[]>([]);

onMounted(async () => {
    tests.value = (
        await axios.get('/api/v1/master-data/medical-tests', {
            params: {
                filter_by: props.consultation_type,
            },
        })
    ).data;

    if (props.edit && invoice) {
        form.value = invoice.value
        form.value.medical_tests = invoice.value.tests.map((t: { id: number; }) => t.id)
    }
});
</script>
