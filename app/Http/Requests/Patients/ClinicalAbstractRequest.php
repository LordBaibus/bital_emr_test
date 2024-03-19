<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class ClinicalAbstractRequest extends FormRequest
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
        if ($this->method() === 'POST') {
            return [
                'date_of_admission' => 'required|string',
                'date_of_discharge' => 'required|string',
                'attending_physician' => 'required|string',
                'chief_complaint' => 'required|string',
                'admitting_diagnosis' => 'required|string',
                'medical_history' => 'required|string',
                'physical_findings' => 'required|string',
                'laboratory_and_diagnostic_findings' => 'required|string',
                'medications' => 'required|string',
                'final_diagnosis' => 'required|string',
                'final_disposition' => 'required|string',
                'physician' => 'required|string',
                'license_number' => 'required|string',
                'ptr' => 'required|string'
            ];
        } else if ($this->method() === 'PUT') {      
            return [
                'date_of_admission' => 'required|string',
                'date_of_discharge' => 'required|string',
                'attending_physician' => 'required|string',
                'chief_complaint' => 'required|string',
                'admitting_diagnosis' => 'required|string',
                'medical_history' => 'required|string',
                'physical_findings' => 'required|string',
                'laboratory_and_diagnostic_findings' => 'required|string',
                'medications' => 'required|string',
                'final_diagnosis' => 'required|string',
                'final_disposition' => 'required|string',
                'physician' => 'required|string',
                'license_number' => 'required|string',
                'ptr' => 'required|string'
            ];
        }
    }

    protected function failedValidation(Validator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'This request is using post method'
            );
        } else if($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->clinicalAbstract->id
            );
        }
    }
}
