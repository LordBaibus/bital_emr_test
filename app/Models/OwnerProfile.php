<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OwnerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'sex',
        'nationality',
        'title',
        'mobile_number',
        'email',
        'specialty',
        'specialty_residency',
        'specialty_year_completed',
        'specialty_fellowship',
        'specialty_fellowship_residency',
        'specialty_fellowship_year_completed',
        'clinic',
        'schedule',
        'room_number',
        // 'logo',
        'in_patient_clinic',
        'medical_school',
        'board_certification',
        'others',
        'medical_organization',
        'prc_license',
        'prc_date_of_issuance',
        'prc_date_of_validity',
        'philhealth_accreditation_number',
        'philhealth_date_of_issuance',
        'philhealth_date_of_validity',
        'ptr_license',
        'ptr_date_of_issuance',
        'ptr_date_of_validity',
        's2_license',
        's2_date_of_issuance',
        's2_date_of_validity',
        'hmo_accreditation',
        'list_of_hmo_accreditation',
        'left_logo',
        'right_logo',
        'tag-name',
        'background'
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'clinic' => 'array',
            'schedule' => 'array',
            'room_number' => 'array',
            // 'logo' => 'array',
            'in_patient_clinic' => 'array',
            'prc_date_of_issuance' => 'date',
            'prc_date_of_validity' => 'date',
            'philhealth_date_of_issuance' => 'date',
            'philhealth_date_of_validity' => 'date',
            'ptr_date_of_issuance' => 'date',
            'ptr_date_of_validity' => 'date',
            's2_date_of_issuance' => 'date',
            's2_date_of_validity' => 'date',
            'list_of_hmo_accreditation' => 'array',
            'left_logo' => 'array',
            'right_logo' => 'array',
            
        ];
    }

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attribute) => $attribute['first_name'] . ' ' . $attribute['middle_name'] . ' ' . $attribute['last_name']
        );
    }

    public function birForm(): HasOne
    {
        return $this->hasOne(BirForm::class);
    }
}
