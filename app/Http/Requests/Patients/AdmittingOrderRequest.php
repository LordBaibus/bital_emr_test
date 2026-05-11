<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class AdmittingOrderRequest extends FormRequest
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
                'date_created' => 'required|date',
                'diet' => 'sometimes|nullable',
                'monitor' => 'sometimes|nullable',
                'iv_fluid' => 'sometimes|nullable',
                'hematology' => 'sometimes|nullable',
                'chemistry' => 'sometimes|nullable',
                'imaging_studies' => 'sometimes|nullable',
                'microscopy' => 'sometimes|nullable',
                'others' => 'sometimes|nullable',
                'second_others' => 'sometimes|nullable',
                'medications' => 'sometimes|nullable',
                'medicationremark' => 'sometimes|nullable',
                'oxygenation' => 'sometimes|nullable',
                'procedures' => 'sometimes|nullable',
                'referral_for_consult' => 'sometimes|nullable',
                'referral_for_comanagement' => 'sometimes|nullable',
            ];
        } else if($this->method() === 'PUT') {
            return [
                'date_created' => 'required|date',
                'diet' => 'sometimes|nullable',
                'monitor' => 'sometimes|nullable',
                'iv_fluid' => 'sometimes|nullable',
                'hematology' => 'sometimes|nullable',
                'chemistry' => 'sometimes|nullable',
                'imaging_studies' => 'sometimes|nullable',
                'microscopy' => 'sometimes|nullable',
                'others' => 'sometimes|nullable',
                'second_others' => 'sometimes|nullable',
                'medications' => 'sometimes|nullable',
                'medicationremark' => 'sometimes|nullable',
                'oxygenation' => 'sometimes|nullable',
                'procedures' => 'sometimes|nullable',
                'referral_for_consult' => 'sometimes|nullable',
                'referral_for_comanagement' => 'sometimes|nullable',
            ];
        }
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'diet' => json_decode($this->diet, true),
            'monitor' => json_decode($this->monitor, true),
            'iv_fluid' => json_decode($this->iv_fluid, true),
            'hematology' => json_decode($this->hematology, true),
            'chemistry' => json_decode($this->chemistry, true),
            'imaging_studies' => json_decode($this->imaging_studies, true),
            'microscopy' => json_decode($this->microscopy, true),
            'others' => json_decode($this->others, true),
            'second_others' => json_decode($this->second_others, true),
            'medications' => json_decode($this->medications, true),
            'medicationremark' => json_decode($this->medicationremark, true),
            'oxygenation' => json_decode($this->oxygenation, true),
            'procedures' => json_decode($this->procedures, true),
            'referral_for_consult' => json_decode($this->referral_for_consult, true),
            'referral_for_comanagement' => json_decode($this->referral_for_comanagement, true),
        ]);
    }

    protected function failedValidation(Validator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'add error'
            );
        } else if($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->admittingOrder->id
            );
        }
    }
}
