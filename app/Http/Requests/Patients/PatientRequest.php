<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class PatientRequest extends FormRequest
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
                'first_name' => 'required|string|max:255|',
                'middle_name' => 'sometimes|nullable|string|max:255',
                'last_name' => 'required|string|max:255',
                'birthdate' => 'required',
                'gender' => 'required',
                'civil_status' => 'required',
                'height' => 'sometimes|nullable|string',
                'weight' => 'sometimes|nullable|string',
                'mobile' => 'required',
                'telephone' => 'sometimes|nullable',
                'type_of_transaction' => 'required|string',
                'card_number' => 'sometimes|nullable',
                'address' => 'sometimes|nullable|string',
                'notes' => 'sometimes|nullable|string',
                'occupation' => 'sometimes|nullable|string',
                'company_name' => 'sometimes|nullable|string',
                'guardian_name' => 'sometimes|nullable|string',
                'relationship' => 'sometimes|nullable|string',
                'guardian_address' => 'sometimes|nullable|string',
                'referring_physician' => 'sometimes|nullable|string',
                'primary_care_physician' => 'sometimes|nullable|string',
                'primary_care_physician' => 'sometimes|nullable|string',
                'referring_institution' => 'sometimes|nullable|string'
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'first_name' => 'required|string|max:255|',
                'middle_name' => 'sometimes|nullable|string|max:255',
                'last_name' => 'required|string|max:255',
                'birthdate' => 'required',
                'gender' => 'required',
                'civil_status' => 'required',
                'height' => 'sometimes|nullable|string',
                'weight' => 'sometimes|nullable|string',
                'mobile' => 'required',
                'telephone' => 'sometimes|nullable|integer',
                'type_of_transaction' => 'required|string',
                'card_number' => 'sometimes|nullable',
                'address' => 'sometimes|nullable|string',
                'notes' => 'sometimes|nullable|string',
                'occupation' => 'sometimes|nullable|string',
                'company_name' => 'sometimes|nullable|string',
                'guardian_name' => 'sometimes|nullable|string',
                'relationship' => 'sometimes|nullable|string',
                'guardian_address' => 'sometimes|nullable|string',
                'referring_physician' => 'sometimes|nullable|string',
                'primary_care_physician' => 'sometimes|nullable|string',
                'primary_care_physician' => 'sometimes|nullable|string',
                'referring_institution' => 'sometimes|nullable|string'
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
                $this->patient->id
            );
        }
    }
}
