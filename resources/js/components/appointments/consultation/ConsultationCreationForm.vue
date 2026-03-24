<template>
    <h1>Consultation</h1>
    <form @submit.prevent="handleSubmit"
        class="w-full space-y-16 [&_label]:font-semibold [&_label]:text-sm [&_h3]:font-semibold [&_h2]:text-sm">
        <div class="*:flex *:flex-col flex *:w-1/2 gap-4">
            <div class="">
                <label for="gravida">Gravida/Parity</label>
                <input type="text" id="gravida" v-model="form.gravida_parity">
            </div>
            <div>
                <label for="imp">LMP</label>
                <input type="text" id="lmp" placeholder="LMP" v-model="form.lmp">
            </div>
        </div>

        <div class="*:flex *:flex-col flex *:w-1/2 gap-4">
            <div class="">
                <label for="surgical_history">Surgical history/ Previous Obstetric history</label>
                <textarea id="surgical_history" placeholder="Surgican History/ Previous Obstetric History"
                    class="border border-gray-300" v-model="form.surgical_history" />
            </div>
            <div>
                <label for="allergy">Medical / Drug history / Allergy</label>
                <textarea id="allergy" placeholder="Medical / Drug history / Allergy" class="border border-gray-300"
                    v-model="form.allergy" />
            </div>
        </div>

        <div class="w-full *:w-1/2 *:h-auto flex gap-4 *:space-y-4">
            <div class="*:flex *:flex-col">
                <h2>Menstrual History</h2>
                <div>
                    <label for="menarche">Menarche</label>
                    <input type="text" id="menarche" placeholder="Menarche" v-model="form.menarche">
                </div>
                <div>
                    <label>Cycle</label>
                    <div class="*:flex *:items-center *:gap-2 *:w-1/2 flex">
                        <span>
                            <input type="radio" name="" id="regular" v-model="form.cycle" value="Regular">
                            <label for="regular">Regular</label>
                        </span>
                        <span>
                            <input type="radio" name="" id="irregular" v-model="form.cycle" value="Irregular">
                            <label for="irregular">Irregular</label>
                        </span>
                    </div>

                </div>
                <div>
                    <label for="cycle-length">Cycle Length</label>
                    <input type="text" id="cycle-length" placeholder="Cycle Length" v-model="form.cycle_length">
                </div>
                <div>
                    <label for="duration">Duration</label>
                    <input type="text" id="duration" placeholder="Duration" v-model="form.duration">
                </div>
                <div>
                    <label for="flow">Flow</label>
                    <input type="text" id="flow" placeholder="Flow" v-model="form.flow">
                </div>
                <div>
                    <label for="Dysmenorrhea">Dysmenorrhea</label>
                    <input type="text" id="Dysmenorrhea" placeholder="Dysmenorrhea" v-model="form.dysmenorrhea">
                </div>

                <div>
                    <label for="menopause">Menopause</label>
                    <input type="text" id="menopause" placeholder="Menopause" v-model="form.menopause">
                </div>
            </div>
            <div class="[&_div]:flex [&_div]:flex-col">
                <h2>Gynaecology history</h2>
                <div>
                    <label for="contraception">Contraception</label>
                    <input type="text" id="contraception" placeholder="Contraception" v-model="form.contraception">
                </div>
                <div>
                    <label for="pap-smear">Pap Smear</label>
                    <input type="text" id="pap-smear" placeholder="Pap Smear" v-model="form.pap_smear">
                </div>

                <div class="h-8">

                </div>

                <h3 class="mt-auto">Family History</h3>
                <div>
                    <label for="fm-fibroid">Fibroid</label>
                    <input type="text" id="f,-fibroid" placeholder="Fibroid" v-model="form.fm_fibroid">
                </div>
                <div>
                    <label for="fm-malignancy">Malignancy</label>
                    <input type="text" id="fm-malignancy" placeholder="Malignancy" v-model="form.fm_malignancy">
                </div>
                <div>
                    <label for="fm-menopause">Menopause</label>
                    <input type="text" id="fm-menopause" placeholder="Menopause" v-model="form.fm_menopause">
                </div>
            </div>
        </div>

        <div class="flex flex-col">
            <label for="complaint">Presenting Complaint</label>
            <textarea name="" id="complaint" placeholder="Presenting Complaint" class="border border-gray-300"
                v-model="form.presenting_complaint" />
        </div>

        <div class="grid grid-cols-3 grid-rows-4 [&_input]:w-full gap-4">
            <div>
                <label for="weight">Weight</label>
                <input type="text" id="weight" placeholder="Weight" v-model="form.weight">
            </div>
            <div>
                <label for="height">Height</label>
                <input type="text" id="height" placeholder="Height" v-model="form.height">
            </div>
            <div>
                <label for="bmi">BMI</label>
                <input type="text" id="bmi" placeholder="BMI" v-model="form.bmi">
            </div>
            <div>
                <label for="bp">Blood Pressure</label>
                <input type="text" id="bp" placeholder="Blood Pressure" v-model="form.blood_pressure">
            </div>
            <div>
                <label for="pulse">Pulse</label>
                <input type="text" id="pulse" placeholder="Pulse" v-model="form.pulse">
            </div>
            <div>
                <label for="bg">Blood Glucose</label>
                <input type="text" id="bg" placeholder="Blood Glucose" v-model="form.blood_glucose">
            </div>
            <div>
                <label for="dc">Dental Care</label>
                <input type="text" id="dc" placeholder="Dental Care" v-model="form.dental_care">
            </div>
            <div>
                <label for="breast">Breast</label>
                <input type="text" id="breast" placeholder="Breast" v-model="form.breast">
            </div>
            <div>
                <label for="te">Thyroid Examination</label>
                <input type="text" id="te" placeholder="Thyroid Examination" v-model="form.thyroid_examination">
            </div>
            <div>
                <label for="cs">Cardiovascular system</label>
                <input type="text" id="cs" placeholder="Cardiovascular system" v-model="form.cardiovascular_system">
            </div>
            <div>
                <label for="rs">Respiratory system</label>
                <input type="text" id="rs" placeholder="Respiratory system" v-model="form.respiratory_system">
            </div>
            <div>
                <label for="cns">CNS</label>
                <input type="text" id="cns" placeholder="CNS" v-model="form.cns">
            </div>
        </div>

        <div class="*:flex *:flex-col flex *:w-1/2 gap-4">
            <div class="flex flex-col">
                <label for="ae">Abdominal Examination</label>
                <textarea name="" id="ae" placeholder="Abdominal Examination" class="border border-gray-300"
                    v-model="form.abdominal_examination" />
            </div>
            <div class="flex flex-col">
                <label for="psve">Per Speculum / Vaginal examination</label>
                <textarea name="" id="psve" placeholder="Per Speculum / Vaginal examination"
                    class="border border-gray-300" v-model="form.vaginal_examination" />
            </div>
        </div>

        <div class="grid grid-cols-3 grid-rows-2 [&_input]:w-full gap-4">
            <div>
                <label for="bgroup">Blood Group</label>
                <input type="text" id="lmp" placeholder="Blood Group" v-model="form.blood_group">
            </div>
            <div>
                <label for="hb">Hb</label>
                <input type="text" id="lmp" placeholder="Hb" v-model="form.hb">
            </div>
            <div>
                <label for="vdrl">VDRL/TPHA</label>
                <input type="text" id="vdrl" placeholder="VDRL/TPHA" v-model="form.vdrl">
            </div>
            <div>
                <label for="hiv">HIV</label>
                <input type="text" id="hiv" placeholder="HIV" v-model="form.hiv">
            </div>
            <div>
                <label for="hbc">Hepatitis B/C</label>
                <input type="text" id="hbc" placeholder="Hepatitis B/C" v-model="form.hepatitis">
            </div>
            <div>
                <label for="others">Others</label>
                <input type="text" id="others" placeholder="Others" v-model="form.others">
            </div>
        </div>

        <div class="*:flex *:flex-col flex *:w-1/2 gap-4">
            <div class="flex flex-col">
                <label for="ultrasound">Ultrasound</label>
                <textarea name="" id="ultrasound" placeholder="Ultrasound" class="border border-gray-300"
                    v-model="form.ultrasound" />
            </div>
            <div class="flex flex-col">
                <label for="diagnosis">Diagnosis</label>
                <textarea name="" id="diagnosis" placeholder="Diagnosis" class="border border-gray-300"
                    v-model="form.diagnosis" />
            </div>
        </div>

        <div class="flex flex-col">
            <label for="tp">Treatment Plan</label>
            <textarea name="" id="tp" placeholder="Treatment Plan" class="border border-gray-300"
                v-model="form.treatment_plan" />
        </div>

        <button type="submit">
            Save
        </button>
    </form>
</template>

<script setup lang="ts">
import type { Consultation } from '@/types/consultation';
import axios from 'axios';
import { ref } from 'vue';

const props = defineProps<{
    appointment_id: number
}>()

type ConsultationForm = Omit<Consultation, 'id'>;

const form = ref<ConsultationForm>({
    appointment_id: props.appointment_id,
    gravida_parity: '',
    lmp: '',
    surgical_history: '',
    allergy: '',
    menarche: '',
    cycle: 'Regular',
    cycle_length: '',
    duration: '',
    flow: '',
    dysmenorrhea: '',
    menopause: '',
    contraception: '',
    pap_smear: '',
    fm_fibroid: '',
    fm_malignancy: '',
    fm_menopause: '',
    presenting_complaint: '',
    weight: 0,
    height: 0,
    bmi: 0,
    blood_pressure: 0,
    pulse: 0,
    blood_glucose: 0,
    dental_care: '',
    breast: '',
    thyroid_examination: '',
    cardiovascular_system: '',
    respiratory_system: '',
    cns: '',
    abdominal_examination: '',
    vaginal_examination: '',
    blood_group: '',
    hb: '',
    vdrl: '',
    hiv: '',
    hepatitis: '',
    others: '',
    ultrasound: '',
    diagnosis: '',
    treatment_plan: ''
})

const handleSubmit = async () => {
    await axios.post(`/api/v1/consultations`, form.value)
}

</script>