export type Patient = {
    id: number,
    reference: string,
    last_name: string,
    first_name: string,
    nic: string,
    age: number|undefined,
    gender: string,
    phone: string,
    email: string,
    nationality: string,
    remarks: string,
    address: string
}

export const initialPatientForm = () => (
    {
        'first_name': '',
        'last_name': '',
        'gender': 'female',
        'phone': '',
        'nic': '',
        'age': undefined,
        'email': '',
        'nationality': 'Mauritius',
        'remarks': '',
        'address': ''
    }
);