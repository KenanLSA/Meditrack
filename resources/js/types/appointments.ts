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
    patient_id?: number;
    invoice_generated: string;
}

export interface AppointmentForm {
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
    status?: string;
}

export const initialAppointmentCreationForm: AppointmentForm = {
    assigned_to: 0,
    consultation_type: '',
    date: '',
    end_time: '',
    id: 0,
    location_id: 0,
    patient_id: 0,
    reference: '',
    remarks: '',
    start_time: '',
};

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
