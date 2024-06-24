<?php

namespace App\Http\Requests\Patients;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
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
        if($this->method() === "POST") {
            return [
                'clinic' => 'required|string',
                'appointment_for' => 'required|string',
                'appointment_date' => 'required|string',
                'appointment_start' => 'required|string',
                'appointment_end' => 'required|string'
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'clinic' => 'required|string',
                'appointment_for' => 'required|string',
                'appointment_date' => 'required|string',
                'appointment_start' => 'required|string',
                'appointment_end' => 'required|string'
            ];
        }
    }

    protected function failedValidation(Validator $validator)
    {
        if($this->method() === 'POST') {
            $validator->errors()->add(
                'store',
                'error storing'
            );
        } else if($this->method() === 'PUT') {
            $validator->errors()->add(
                'update',
                $this->appointment->id
            );
        }
    }
}
