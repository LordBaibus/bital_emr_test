<?php

namespace App\Http\Requests\Users;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class OwnerProfileRequest extends FormRequest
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
        if($this->tab == 'personal-information') {
            return [
                'tab' => ['string'],
                'first_name' => ['required', 'string', 'max:255'],
                'middle_name' => ['sometimes', 'nullable', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'date_of_birth' => ['required', 'date'],
                'sex' => ['required', 'string'],
                'nationality' => ['sometimes', 'nullable', 'string', 'max:255'],
                'title' => ['sometimes', 'nullable', 'string', 'max:255'],
                'mobile_number' => ['sometimes', 'nullable', 'numeric'],
                'email' => ['sometimes', 'nullable', 'email', 'max:255'],
                'specialty' => ['required', 'string', 'max:255'],
                'specialty_residency' => ['sometimes', 'nullable', 'string', 'max:255'],
                'specialty_year_completed' => ['sometimes', 'nullable', 'string', 'max:255'],
                'specialty_fellowship' => ['required', 'string', 'max:255'],
                'specialty_fellowship_residency' => ['sometimes', 'nullable', 'string', 'max:255'],
                'specialty_fellowship_year_completed' => ['sometimes', 'nullable', 'string', 'max:255'],
                'clinic' => ['required'],
                'schedule' => ['required'],
                'room_number' => ['required'],
                // 'logo' => ['required'],
                // 'logo.*' => ['file'],
                'in_patient_clinic' => ['required'],
                'medical_school' => ['sometimes', 'nullable', 'string', 'max:255'],
                'board_certification' => ['sometimes', 'nullable'],
                'others' => ['sometimes', 'nullable'],
                'medical_organization' => ['sometimes', 'nullable'],
                'prc_license' => ['required', 'string', 'max:255'],
                'prc_date_of_issuance' => ['required', 'date'],
                'prc_date_of_validity' => ['required', 'date'],
                'philhealth_accreditation_number' => ['required', 'string', 'max:255'],
                'philhealth_date_of_issuance' => ['required', 'date'],
                'philhealth_date_of_validity' => ['required', 'date'],
                'ptr_license' => ['required', 'string', 'max:255'],
                'ptr_date_of_issuance' => ['required', 'date'],
                'ptr_date_of_validity' => ['required', 'date'],
                's2_license' => ['sometimes', 'nullable', 'string', 'max:255'],
                's2_date_of_issuance' => ['sometimes', 'nullable', 'date'],
                's2_date_of_validity' => ['sometimes', 'nullable', 'date'],
                'hmo_accreditation' => ['sometimes', 'nullable', 'string', 'max:255'],
                'list_of_hmo_accreditation' => ['sometimes', 'nullable'],
                'left_logo' => ['sometimes', 'nullable'],
                'left_logo.*' => ['file'],
                'right_logo' => ['sometimes', 'nullable'],
                'right_logo.*' => ['file'],
                'tag-name' => ['sometimes', 'nullable', 'string', 'max:255'],
                'background' => ['sometimes', 'nullable', 'string', 'max:255'],
            ];
        } else if($this->tab == 'bir-form') {
            return [
                'tab' => ['string'],
                'registered_name' => ['required', 'string', 'max:255'],
                'tin' => ['required', 'numeric'],
                'registered_address' => ['required', 'string', 'max:255'],
                'classification' => ['required', 'string', 'max:255'],
                'certificate_of_registration' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048']
            ];
        }
    }

    /**
     * Prepare request data for validation.
     * Convert all fields that needs to be array
     */
    public function prepareForValidation()
    {
        if($this->tab === 'personal-information') {
            return $this->merge([
                'clinic' => json_decode($this->clinic, true),
                'schedule' => json_decode($this->schedule, true),
                'room_number' => json_decode($this->room_number, true),
                'in_patient_clinic' => json_decode($this->in_patient_clinic),
                'list_of_hmo_accreditation' => json_decode($this->list_of_hmo_accreditation, true)
            ]);
        }
    }
}
