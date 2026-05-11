<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class LaboratoryRecordRequest extends FormRequest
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
                'entry_date' => 'required|string',
                'result' => 'sometimes|nullable|string',
                'laboratory_image' => ['nullable'],
                'laboratory_image.*' => File::image()->max(16 * 1024)
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'entry_date' => 'required|string',
                'result' => 'sometimes|nullable|string',
                'laboratory_image' => ['nullable'],
                'laboratory_image.*' => File::image()->max(16 * 1024)
            ];
        }
    }

    protected function failedValidation(Validator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'error saving'
            );
        } else if($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->laboratoryRecord->id
            );
        }
    }

}
