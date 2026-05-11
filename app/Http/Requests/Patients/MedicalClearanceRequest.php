<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class MedicalClearanceRequest extends FormRequest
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
                'date_of_clearance' => 'required|string',
                'symptoms' => 'sometimes|nullable|string',
                'salient_features' => 'sometimes|nullable|string',
                'diagnosis' => 'sometimes|nullable|string',
                'recommendation' => 'sometimes|nullable|string',
                'physician' => 'required|string',
                'license_number' => 'required|string',
                'ptr' => 'required|string',
                'others' => 'sometimes|nullable|string',
            ];
        } else if($this->method() === 'PUT') {
            return [
                'date_of_clearance' => 'required|string',
                'symptoms' => 'sometimes|nullable|string',
                'salient_features' => 'sometimes|nullable|string',
                'diagnosis' => 'sometimes|nullable|string',
                'recommendation' => 'sometimes|nullable|string',
                'physician' => 'required|string',
                'license_number' => 'required|string',
                'ptr' => 'required|string',
                'others' => 'sometimes|nullable|string',
            ];
        }
    }

    protected function failedValidation(Validator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'Storing error'
            );
        } else if ($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->medicalClearance->id
            );
        }
    }
}
