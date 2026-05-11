<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class LaboratoryFormRequest extends FormRequest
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
                'packages' => 'nullable',
                'hematology' => 'nullable',
                'chemistry' => 'nullable',
                'imaging_studies' => 'nullable',
                'renal_function_test' => 'nullable',
                'urine_exam' => 'nullable',
                'diagnostic_date' => 'nullable',
                'diagnostic_at' => 'nullable',
                'instruction' => 'nullable'
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'packages' => 'nullable',
                'hematology' => 'nullable',
                'chemistry' => 'nullable',
                'imaging_studies' => 'nullable',
                'renal_function_test' => 'nullable',
                'urine_exam' => 'nullable',
                'diagnostic_date' => 'nullable',
                'diagnostic_at' => 'nullable',
                'instruction' => 'nullable'
            ];
        }
    }

    public function prepareForValidation()
    {
        $this->merge([
            'packages' => json_decode($this->packages, true),
            'hematology' => json_decode($this->hematology),
            'chemistry' => json_decode($this->chemistry, true),
            'imaging_studies' => json_decode($this->imaging_studies, true),
            'renal_function_test' => json_decode($this->renal_function_test),
            'urine_exam' => json_decode($this->urine_exam)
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
                $this->laboratoryRequest->id
            );
        }
    }
}
