<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class ProcedureFormRequest extends FormRequest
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
                'type_of_procedure' => 'sometimes|nullable|string',
                'date' => 'required',
                'attending_physician' => 'sometimes|nullable|string',
                'indication' => 'sometimes|nullable|string',
                'findings' => 'sometimes|nullable|string',
                'diagnosis' => 'sometimes|nullable|string',
                'medications' => 'sometimes|nullable|string',
                'image' => 'nullable',
                'image.*' => File::image()->max(16 * 1024)
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'type_of_procedure' => 'sometimes|nullable|string',
                'date' => 'required',
                'attending_physician' => 'sometimes|nullable|string',
                'indication' => 'sometimes|nullable|string',
                'findings' => 'sometimes|nullable|string',
                'diagnosis' => 'sometimes|nullable|string',
                'medications' => 'sometimes|nullable|string',
                'image' => 'nullable',
                'image.*' => File::image()->max(16 * 1024)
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
                $this->procedureForm->id
            );
        }
    }
}
