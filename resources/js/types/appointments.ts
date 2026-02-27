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
    status: string;
}

export interface AppointmentDetails {
    assigned_to: number;
    consultation_type: string;
    date: string;
    end_time: string;
    id: number;
    location_id: number;
    patient_id: number;
    reference: string;
    remarks: string;
    start_time: string;
    status: string;
}
