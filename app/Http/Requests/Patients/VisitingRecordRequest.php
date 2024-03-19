<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class VisitingRecordRequest extends FormRequest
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
                'visit_date' => 'required|string',
                'next_visit' => 'sometimes|nullable|string',
                'subjective' => 'required|string',
                'objective' => 'sometimes|nullable|string',
                'assessment' => 'sometimes|nullable|string',
                'plan' => 'sometimes|nullable|string',
                'remarks' => 'sometimes|nullable|string'
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'visit_date' => 'required|string',
                'next_visit' => 'sometimes|nullable|string',
                'subjective' => 'required|string',
                'objective' => 'sometimes|nullable|string',
                'assessment' => 'sometimes|nullable|string',
                'plan' => 'sometimes|nullable|string',
                'remarks' => 'sometimes|nullable|string'
            ];
        }
    }


    protected function failedValidation(Validator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'This request is using store method'
            );
        } else if($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->visitingRecord->id
            );
        }
    }
}
