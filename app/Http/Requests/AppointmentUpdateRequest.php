<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppointmentUpdateRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id' => 'required',
            'date' => [
                'required',
                Rule::date()->todayOrAfter()
            ],
            'start_time' => ['required'],
            'location_id' => ['required'],
            'consultation_type' => ['required'],
            'assigned_to' => ['required'],
            'remarks' => ['nullable'],
            'status' => ['required'],
        ];
    }
}
