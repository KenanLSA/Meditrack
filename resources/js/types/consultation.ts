export interface Consultation {
    id: number;
    appointment_id: number;

    gravida_parity: string;
    lmp: string;

    surgical_history: string;
    allergy: string;
    menarche: string;
    cycle: MenstrualCycle;
    cycle_length: string;
    duration: string;
    flow: string;
    dysmenorrhea: string;
    menopause: string;

    contraception: string;
    pap_smear: string;
    fm_fibroid: string;
    fm_malignancy: string;
    fm_menopause: string;

    presenting_complaint: string;

    weight: number;
    height: number;
    bmi: number;
    blood_pressure: number;
    pulse: number;
    blood_glucose: number;
    dental_care: string;
    breast: string;
    thyroid_examination: string;
    cardiovascular_system: string;
    respiratory_system: string;
    cns: string;

    abdominal_examination: string;
    vaginal_examination: string;

    blood_group: string;
    hb: string;
    vdrl: string;
    hiv: string;
    hepatitis: string;
    others: string;

    ultrasound: string;
    diagnosis: string;
    treatment_plan: string;
}

type MenstrualCycle = 'Regular' | 'Irregular';
