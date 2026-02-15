export interface Appointment {
    id: number;
    reference: string;
    patient_name: string;
    date: string;
    time_slot: string;
    doctor: string;
    location: string;
    consultation_type: string;
    remarks: string;
}
