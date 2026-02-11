<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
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
            'reference' => 'required',
            'first_name' => 'required|alpha:ascii',
            'last_name' => 'required|alpha:ascii',
            'nic' => 'nullable',
            'age' =>  'nullable|numeric:strict',
            'gender' => 'required',
            'phone' => 'required|min:8',
            'email' => 'nullable|email',
            'address' => 'nullable|max:200',
            'nationality' => 'alpha:ascii|nullable',
            'remarks' => 'max:1000|nullable'
        ];
    }
}
