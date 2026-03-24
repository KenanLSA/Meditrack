<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ConsultationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'appointment_id' => ['required'],
            'gravida_parity' => ['nullable'],
            'lmp' => ['nullable'],

            'surgical_history' => ['nullable'],
            'allergy' => ['nullable'],

            'menarche' => ['nullable'],
            'cycle' => ['nullable'],
            'cycle_length' => ['nullable'],
            'duration' => ['nullable'],
            'flow' => ['nullable'],
            'dysmenorrhea' => ['nullable'],
            'menopause' => ['nullable'],

            'contraception' => ['nullable'],
            'pap_smear' => ['nullable'],
            'fm_fibroid' => ['nullable'],
            'fm_malignancy' => ['nullable'],
            'fm_menopause' => ['nullable'],
            
            'presenting_complaint' => ['nullable'],

            'weight' => ['nullable'],
            'height' => ['nullable'],
            'bmi' => ['nullable'],
            'blood_pressure' => ['nullable'],
            'pulse' => ['nullable'],
            'blood_glucose' => ['nullable'],
            'dental_care' => ['nullable'],
            'breast' => ['nullable'],
            'thyroid_examination' => ['nullable'],
            'cardiovascular_system' => ['nullable'],
            'respiratory_system' => ['nullable'],
            'cns' => ['nullable'],

            'abdominal_examination' => ['nullable'],
            'vaginal_examination' => ['nullable'],

            'blood_group' => ['nullable'],
            'hb' => ['nullable'],
            'vdrl' => ['nullable'],
            'hiv' => ['nullable'],
            'hepatitis' => ['nullable'],
            'others' => ['nullable'],

            'ultrasound' => ['nullable'],
            'diagnosis' => ['nullable'],
            'treatment_plan' => ['nullable'],
        ];
    }
}
