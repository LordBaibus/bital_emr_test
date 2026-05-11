<?php

namespace App\Models\Patients;

use App\Models\DocumentCount;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Http\Request;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'birthdate',
        'gender',
        'civil_status',
        'height',
        'weight',
        'mobile',
        'telephone',
        'type_of_transaction',
        'card_number',
        'address',
        'notes',
        'occupation',
        'company_name',
        'guardian_name',
        'relationship',
        'guardian_address',
        'referring_physician',
        'primary_care_physician',
        'primary_care_physician',
        'referring_institution',
        'pastmedical',
        'vaccination',
        'drug',
        'dosage',
        'medical',
        'obgyn',
        'others',

    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'pastmedical' => 'array',
            'vaccination' => 'array',
            'drug' => 'array',
            'dosage' => 'array',
            'medical' => 'array',
            'obgyn' => 'array',
            'others' => 'array'
        ];
    }

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attribute) => $attribute['first_name'] . ' ' . $attribute['middle_name'] . ' ' . $attribute['last_name']
        );
    }

    protected function birthdate(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => Carbon::parse($value)->format('m/d/Y')
        );
    }

    protected function age(): Attribute
    {
        return Attribute::make(
            get: function(mixed $value, array $attribute) {

                $birthdate = Carbon::parse($attribute['birthdate']);

                if ($birthdate->age < 1) {
                    if ($birthdate->diffInMonths() < 1) {
                        if ($birthdate->diffInDays() < 2) {
                            return number_format($birthdate->diffInDays(), 0, '', '') . ' day old';
                        } else {
                            return number_format($birthdate->diffInDays(), 0, '', '') . ' days old';
                        }
                    } else {
                        if ($birthdate->diffInMonths() < 2) {
                            return number_format($birthdate->diffInMonths(), 0, '', '') . ' month old';
                        } else {
                            return number_format($birthdate->diffInMonths(), 0, '', '') . ' months old';
                        }
                    }
                } else {
                    if ($birthdate->age < 2) {
                        return $birthdate->age . ' year old';
                    } else {
                        return $birthdate->age . ' years old';
                    }
                }
            }
        );
    }

    public function documentCount(): HasOne
    {
        return $this->hasOne(DocumentCount::class);
    }

    public function visitingRecords(): HasMany
    {
        return $this->hasMany(VisitingRecord::class);
    }

    public function laboratoryRecords(): HasMany
    {
        return $this->hasMany(LaboratoryRecord::class);
    }
    
    public function tabulated()
    {
        return $this->hasMany(TabulatedRecord::class);
    }
    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function laboratoryRequests(): HasMany
    {
        return $this->hasMany(LaboratoryRequest::class);
    }

    public function medicalCertificateOutPatients(): HasMany
    {
        return $this->hasMany(MedicalCertificateOutPatient::class);
    }

    public function medicalCertificateInPatients(): HasMany
    {
        return $this->hasMany(MedicalCertificateInPatient::class);
    }

    public function referralForms(): HasMany
    {
        return $this->hasMany(ReferralForm::class);
    }

    public function admittingOrders(): HasMany
    {
        return $this->hasMany(AdmittingOrder::class);
    }

    public function procedureForms(): HasMany
    {
        return $this->hasMany(ProcedureForm::class);
    }

    public function operativeTechniques(): HasMany
    {
        return $this->hasMany(OperativeTechnique::class);
    }

    public function medicalClearances(): HasMany
    {
        return $this->hasMany(MedicalClearance::class);
    }

    public function clinicalAbstracts(): HasMany
    {
        return $this->hasMany(ClinicalAbstract::class);
    }

    public function billings(): HasMany
    {
        return $this->hasMany(Billing::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function checkRelations()
    {
        $data = false;

        if ($this->documentCount && $this->documentCount->attributes) {
            foreach ($this->documentCount->attributes as $key => $item) {
                if (str_contains($key, 'count')) {
                    if ($item > 0) {
                        $data = true;
                    }
                }
            }
        }

        return $data;
    }


    public static function filterGeneralInformation(Request $request)
    {
        $patientRecords = Patient::has('visitingRecords')->has('appointments')
        ->when($request->patient_first_name, function(Builder $firstname) use ($request) {
            $firstname->where('first_name', 'LIKE', "%{$request->patient_first_name}%");
        })
        ->when($request->patient_last_name, function(Builder $lastname) use ($request) {
            $lastname->where('last_name', 'LIKE', "%{$request->patient_last_name}%");
        })
        ->when($request->gender, function(Builder $gender) use ($request) {
            if($request->gender !== 'All') {
                $gender->where('gender', $request->gender);
            }
        })
        ->when($request->town, function(Builder $town) use ($request) {
            $town->where('address', $request->town);
        })
        ->when($request->type_of_transaction, function(Builder $transaction) use ($request) {
            $transaction->where('type_of_transaction', $request->type_of_transaction);
        })
        ->when($request->assessment, function(Builder $assessment) use ($request) {
            if($request->assessment !== 'All Assessment') {
                $assessment->has('visitingRecords', function(Builder $visitRecords) use ($request) {
                    $visitRecords->where('assessment', $request->assessment);
                });
            }
        })
        ->when($request->clinic, function(Builder $clinic) use ($request) {
            $clinic->has('appointments', function(Builder $placeOfClinic) use ($request) {
                $placeOfClinic->where('clinic', $request->clinic);
            });
        })
        ->latest()->get();

        return $patientRecords;
    }


}
