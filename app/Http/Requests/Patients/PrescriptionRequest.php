<?php

namespace App\Http\Requests\Patients;

use Illuminate\Foundation\Http\FormRequest;

class PrescriptionRequest extends FormRequest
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
                'date_prescribed' => 'required|string',
                'appointment_date' => 'sometimes|nullable|string',
                'medication' => 'sometimes|nullable',
                'quantity' => 'sometimes|nullable',
                'am' => 'sometimes|nullable',
                'nn' => 'sometimes|nullable',
                'pm' => 'sometimes|nullable',
                'bedtime' => 'sometimes|nullable',
                'remarks' => 'sometimes|nullable',
            ];
        } else if ($this->method() === 'PUT') {
            return [
                'date_prescribed' => 'required|string',
                'appointment_date' => 'sometimes|nullable|string',
                'medication' => 'sometimes|nullable',
                'quantity' => 'sometimes|nullable',
                'am' => 'sometimes|nullable',
                'nn' => 'sometimes|nullable',
                'pm' => 'sometimes|nullable',
                'bedtime' => 'sometimes|nullable',
                'remarks' => 'sometimes|nullable',
            ];
        }
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'medication' => json_decode($this->medication),
            'quantity' => json_decode($this->quantity),
            'am' => json_decode($this->am),
            'nn' => json_decode($this->nn),
            'pm' => json_decode($this->pm),
            'bedtime' => json_decode($this->bedtime),
            'remarks' => json_decode($this->remarks)
        ]);
    }
}
