<?php

namespace App\Http\Requests\Patients;

use Illuminate\Foundation\Http\FormRequest;

class MedicalCertificateOutPatientRequest extends FormRequest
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
        //dd($this);
        if($this->method() === 'POST') {
            return [
                'date_of_consult' => 'required',
                'diagnosis' => 'required|string',
                'operation' => 'required|string',
                'remarks' => 'sometimes|nullable|string',
                'physician' => 'required|string',
                'license_number' => 'sometimes|nullable|string',
                'ptr' => 'sometimes|nullable|string'

            ];
        } else if ($this->method() === 'PUT') {
            return [
                'date_of_consult' => 'required',
                'diagnosis' => 'required|string',
                'operation' => 'required|string',
                'remarks' => 'sometimes|nullable|string',
                'physician' => 'required|string',
                'license_number' => 'sometimes|nullable|string',
                'ptr' => 'sometimes|nullable|string'
            ];
        }
    }
}
