<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class BillingRequest extends FormRequest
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
                'clinic' => 'required',
                'date_of_transaction' => 'required',
                'particulars' => 'sometimes|nullable',
                'diagnosis' => 'sometimes|nullable',
                'remarks' => 'sometimes|nullable',
                'attending_physician' => 'required'
            ];
        } else if($this->method() === "PUT") {
            return [
                'clinic' => 'required',
                'date_of_transaction' => 'required',
                'particulars' => 'sometimes|nullable',
                'diagnosis' => 'sometimes|nullable',
                'remarks' => 'sometimes|nullable',
                'attending_physician' => 'required'
            ];
        }
    }

    /**
     * turn particulars data into an array
     */
    public function prepareForValidation()
    {
        $this->merge([
            'particulars' => json_decode($this->particulars, true)
        ]);
    }

    /**
     * When validation fails
     */
    protected function failedValidation(Validator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'This request is using post method'
            );
        } else if($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->billing->id
            );
        }
    }
}
