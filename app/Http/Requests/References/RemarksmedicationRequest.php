<?php

namespace App\Http\Requests\References;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class RemarksmedicationRequest extends FormRequest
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
               'name.*' => 'required|string|max:255', // Handle each item in the array
        'description' => 'nullable|string|max:255', // Adjust if needed
            
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'name.*' => 'required|string|max:255', // Handle each item in the array
        'description' => 'nullable|string|max:255', // Adjust if needed
            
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
                $this->remarksDescription->id
            );
        }
    }
    
}
