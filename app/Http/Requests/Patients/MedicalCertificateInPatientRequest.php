<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class MedicalCertificateInPatientRequest extends FormRequest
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
        if($this->method() === 'POST') {
            return [
                'date_of_admission' => 'required',
                'date_of_discharge' => 'required',
                'diagnosis' => 'required',
                'confine' => 'sometimes|nullable|string',
                'operation' => 'sometimes|nullable|string',
                'remarks' => 'sometimes|nullable|string',
                'disclaimer' => 'sometimes|nullable|string',
                'attending_physician' => 'required',
                'license' => 'required',
                'ptr' => 'required'
                
            ];
        } else if($this->method() === 'PUT') {
            return [
                'date_of_admission' => 'required',
                'date_of_discharge' => 'required',
                'diagnosis' => 'required',
                'confine' => 'sometimes|nullable|string',
                'operation' => 'sometimes|nullable|string',
                'remarks' => 'sometimes|nullable|string',
                'disclaimer' => 'sometimes|nullable|string',
                'attending_physician' => 'required',
                'license' => 'required',
                'ptr' => 'required'
            ];
        }
    }

    protected function failedValidation(Validator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'error adding'
            );
        } else if ($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->medicalCertificateInPatient->id
            );
        }
    }
}
