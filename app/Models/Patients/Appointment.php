<?php

namespace App\Models\Patients;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_number',
        'clinic',
        'appointment_for',
        'appointment_date',
        'appointment_start',
        'appointment_end'
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date'
        ];
    }

    protected function appointmentTime(): Attribute
    {
        return Attribute::make(
            get: function(mixed $value, array $attribute) {
                $appointmentStart = Carbon::parse($attribute['appointment_start']);
                $appointmentEnd = carbon::parse($attribute['appointment_end']);

                return $appointmentStart->format('h:i A') . ' - ' . $appointmentEnd->format('h:i A');
            }
        );
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public static function filterPatientPerClinic(Request $request)
    {
        $patientRecords = Appointment::when($request->patient_per_clinic_from, function(Builder $fromdate) use ($request) {
            $fromdate->whereDate('appointment_date', '>=', Carbon::parse($request->patient_per_clinic_from)->format('Y-m-d'));
        })
        ->when($request->patient_per_clinic_to, function(Builder $todate) use ($request) {
            $todate->whereDate('appointment_date', '<=', Carbon::parse($request->patient_per_clinic_to)->format('Y-m-d'));
        })
        ->when($request->patient_per_clinic, function(Builder $clinic) use ($request) {
            $clinic->where('clinic', $request->patient_per_clinic);
        })->get()->groupBy('clinic');

        foreach ($patientRecords as $key => $data) {
            $data->groupBy(function($item) {
                return $item->created_at?->format('m/d/Y');
            });
        }

        foreach($patientRecords as $key => $item) {
            $patientRecords[$key] = $item->groupBy(function($item) {
                return $item->created_at?->format('m/d/Y');
            })->collect();

            foreach($patientRecords[$key] as $date => $value) {
                $patientRecords[$key][$date] = $value->groupBy(function($item) {
                    return $item->patient_id;
                })->collect();

                foreach($patientRecords[$key][$date] as $id => $count) {
                    $patientRecords[$key][$date][$id] = $count->count();
                }
            }
        }

        return $patientRecords;
    }

    public static function filterHmoPerClinic(Request $request)
    {
        $patientRecords = Appointment::when($request->patient_per_clinic_from, function(Builder $fromdate) use ($request) {
            $fromdate->whereDate('appointment_date', '>=', Carbon::parse($request->patient_per_clinic_from)->format('Y-m-d'));
        })
        ->when($request->patient_per_clinic_to, function(Builder $todate) use ($request) {
            $todate->whereDate('appointment_date', '<=', Carbon::parse($request->patient_per_clinic_to)->format('Y-m-d'));
        })
        ->when($request->patient_per_clinic, function(Builder $clinic) use ($request) {
            $clinic->where('clinic', $request->patient_per_clinic);
        })->get()->groupBy('clinic');

        foreach($patientRecords as $key => $item) {
            $patientRecords[$key] = $item->groupBy(function($item) {
                return $item->patient?->type_of_transaction;
            })->collect()->except(['Cash', 'GCash', 'NC']);

            foreach($patientRecords[$key] as $date => $value) {
                $patientRecords[$key][$date] = $value->groupBy(function($item) {
                    return $item->created_at?->format('m/d/Y');
                })->collect();

                foreach($patientRecords[$key][$date] as $id => $count) {
                    $patientRecords[$key][$date][$id] = $count->count();
                }
            }
        }

        foreach($patientRecords as $key => $value) {
            if($value->isEmpty()) {
                unset($patientRecords[$key]);
            }
        }

        return $patientRecords;
    }
}
