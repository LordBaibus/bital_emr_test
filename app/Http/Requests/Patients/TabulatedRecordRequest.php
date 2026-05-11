<?php

namespace App\Http\Requests;
namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\ValidationException;

class TabulatedRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->method() === 'POST') {
            return [
                'date_of_tabulated' => 'required|array', 
                'date_of_tabulated.*' => 'string',
                'result_of_tabulated' => 'nullable|array',
                'result_of_tabulated.*' => 'array',
                'result_of_tabulated.*.*' => 'string',
                'list' => 'sometimes|nullable|array',
                'list.*' => 'string',
                'dosage' => 'sometimes|nullable|array',
                'dosage.*' => 'string',
            ];
        } elseif ($this->method() === 'PUT') {
            return [
                'date_of_tabulated' => 'sometimes|nullable|array', 
                'date_of_tabulated.*' => 'string',
                'result_of_tabulated' => 'nullable|array',
                'result_of_tabulated.*' => 'array',
                'result_of_tabulated.*.*' => 'string',
                'list' => 'sometimes|nullable|array',
                'list.*' => 'string',
                'dosage' => 'sometimes|nullable|array',
                'dosage.*' => 'string',
            ];
        }
        return [];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            // Example: Decode JSON inputs if needed
            // 'general_chemistry' => json_decode($this->general_chemistry, true),
            // 'advanced_chemistry' => json_decode($this->advanced_chemistry, true),
        ]);
    }

    protected function failedValidation(Validator $validator)
    {
        if ($this->method() === 'POST') {
            $validator->errors()->add('store', 'Validation error occurred while storing.');
        } elseif ($this->method() === 'PUT') {
            $validator->errors()->add('update', 'Validation error occurred while updating.');
        }
        throw new ValidationException($validator);
    }
}
