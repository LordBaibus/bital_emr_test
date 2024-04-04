<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class ReferralFormRequest extends FormRequest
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
                'date_of_referral' => 'required',
                'name_of_doctor' => 'required',
                'specialty_of_doctor' => 'required',
                'symptoms' => 'sometimes|nullable|string',
                'impression' => 'sometimes|nullable|string',
                'remarks' => 'sometimes|nullable|string',
                'physician' => 'required',
                'license' => 'required',
                'ptr' => 'required'
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'date_of_referral' => 'required',
                'name_of_doctor' => 'required',
                'specialty_of_doctor' => 'required',
                'symptoms' => 'sometimes|nullable|string',
                'impression' => 'sometimes|nullable|string',
                'remarks' => 'sometimes|nullable|string',
                'physician' => 'required',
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
                'add error'
            );
        } else if ($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->referralForm->id
            );
        }
    }
}
