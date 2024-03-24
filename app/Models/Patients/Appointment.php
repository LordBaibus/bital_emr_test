<?php

namespace App\Models\Patients;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_number',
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
}
