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
                'hematology' => 'sometimes|nullable',
                'chemistry' => 'sometimes|nullable',
                'imaging_studies' => 'sometimes|nullable',
                'renal_function_test' => 'sometimes|nullable',
                'urine_exam' => 'sometimes|nullable',
                'therapeutic' => 'sometimes|nullable',
                'iv_fluid' => 'sometimes|nullable',
                'oral_medications' => 'sometimes|nullable',
                'doctor_referral' => 'sometimes|nullable',
                'emergency_dialysis' => 'sometimes|nullable',
                'anticoagulant' => 'sometimes|nullable',
                'lowflux_dialyzer' => 'sometimes|nullable',
                'hiflux_dialyzer' => 'sometimes|nullable',
                'comanagement' => 'sometimes|nullable',
            ];
        } else if($this->method() === 'PUT') {
            return [
                'hematology' => 'sometimes|nullable',
                'chemistry' => 'sometimes|nullable',
                'imaging_studies' => 'sometimes|nullable',
                'renal_function_test' => 'sometimes|nullable',
                'urine_exam' => 'sometimes|nullable',
                'therapeutic' => 'sometimes|nullable',
                'iv_fluid' => 'sometimes|nullable',
                'oral_medications' => 'sometimes|nullable',
                'doctor_referral' => 'sometimes|nullable',
                'emergency_dialysis' => 'sometimes|nullable',
                'anticoagulant' => 'sometimes|nullable',
                'lowflux_dialyzer' => 'sometimes|nullable',
                'hiflux_dialyzer' => 'sometimes|nullable',
                'comanagement' => 'sometimes|nullable',
            ];
        }
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'hematology' => json_decode($this->hematology),
            'chemistry' => json_decode($this->chemistry, true),
            'imaging_studies' => json_decode($this->imaging_studies, true),
            'renal_function_test' => json_decode($this->renal_function_test),
            'urine_exam' => json_decode($this->urine_exam),
            'therapeutic' => json_decode($this->therapeutic, true),
            'iv_fluid' => json_decode($this->iv_fluid, true),
            'oral_medications' => json_decode($this->oral_medications, true),
            'doctor_referral' => json_decode($this->doctor_referral),
            'emergency_dialysis' => json_decode($this->emergency_dialysis, true),
            'anticoagulant' => json_decode($this->anticoagulant, true),
            'lowflux_dialyzer' => json_decode($this->lowflux_dialyzer, true),
            'hiflux_dialyzer' => json_decode($this->hiflux_dialyzer, true),
            'comanagement' => json_decode($this->comanagement, true)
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
