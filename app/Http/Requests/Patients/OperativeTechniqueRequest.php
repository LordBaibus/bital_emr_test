<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class OperativeTechniqueRequest extends FormRequest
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
                'surgeon' => 'required|string',
                'first_assistant_surgeon' => 'sometimes|nullable|string',
                'second_assistant_surgeon' => 'sometimes|nullable|string',
                'anesthesiologist' => 'sometimes|nullable|string',
                'anesthesia' => 'sometimes|nullable|string',
                'anesthesia_started' => 'sometimes|nullable|string',
                'anesthesia_ended' => 'sometimes|nullable|string',
                'scrub_nurse' => 'sometimes|nullable|string',
                'circulating_nurse' => 'sometimes|nullable|string',
                'operation_started' => 'sometimes|nullable|string',
                'operation_ended' => 'sometimes|nullable|string',
                'initial_operative_diagnosis' => 'sometimes|nullable|string',
                'final_operative_diagnosis' => 'sometimes|nullable|string',
                'operation_performed' => 'sometimes|nullable|string',
                'specimen' => 'sometimes|nullable|string',
                'histopath' => 'sometimes|nullable|string',
                'operative_technique_and_findings' => 'sometimes|nullable|string',
                'date_performed' => 'sometimes|nullable|string',
                'option' => 'sometimes|nullable|string'
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'surgeon' => 'required|string',
                'first_assistant_surgeon' => 'sometimes|nullable|string',
                'second_assistant_surgeon' => 'sometimes|nullable|string',
                'anesthesiologist' => 'sometimes|nullable|string',
                'anesthesia' => 'sometimes|nullable|string',
                'anesthesia_started' => 'sometimes|nullable|string',
                'anesthesia_ended' => 'sometimes|nullable|string',
                'scrub_nurse' => 'sometimes|nullable|string',
                'circulating_nurse' => 'sometimes|nullable|string',
                'operation_started' => 'sometimes|nullable|string',
                'operation_ended' => 'sometimes|nullable|string',
                'initial_operative_diagnosis' => 'sometimes|nullable|string',
                'final_operative_diagnosis' => 'sometimes|nullable|string',
                'operation_performed' => 'sometimes|nullable|string',
                'specimen' => 'sometimes|nullable|string',
                'histopath' => 'sometimes|nullable|string',
                'operative_technique_and_findings' => 'sometimes|nullable|string',
                'date_performed' => 'sometimes|nullable|string',
                'option' => 'sometimes|nullable|string'
            ];
        }
    }

    protected function failedValidation(Validator $validator)
    {
        if ($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'This request is using post method'
            );
        } else if ($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->operativeTechnique->id
            );
        }
    }
}
