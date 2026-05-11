<?php

namespace App\Models;

use App\Models\Patients\Patient;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentCount extends Model
{
    use HasFactory;

    protected $fillable = [
        'tabulated_record_count',
        'visiting_record_count',
        'laboratory_record_count',
        'prescription_count',
        'laboratory_request_count',
        'medical_certificate_out_patient_count',
        'medical_certificate_in_patient_count',
        'referral_forms_count',
        'admitting_orders_count',
        'procedure_forms_count',
        'operative_technique_count',
        'medical_clearance_count',
        'clinical_abstract_count',
        'billing_count',
        'appointment_count'
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
