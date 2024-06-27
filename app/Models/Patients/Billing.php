<?php

namespace App\Models\Patients;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class Billing extends Model
{
    use HasFactory;

    protected $fillable = [
        'billing_number',
        'date_of_transaction',
        'clinic',
        'particulars',
        'diagnosis',
        'remarks',
        'attending_physician'
    ];

    protected function casts(): array
    {
        return [
            'date_of_transaction' => 'date',
            'particulars' => 'array'
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public static function filterBillings(Request $request)
    {
        // $patientRecords = Billing::when($request->first_name, function(Builder $firstname) use ($request) {
        //     $firstname->whereHas('patient', function(Builder $patient) use ($request) {
        //         $patient->where('first_name', 'LIKE', "%{$request->first_name}%");
        //     });
        // })
        // ->when($request->last_name, function(Builder $lastname) use ($request) {
        //     $lastname->whereHas('patient', function(Builder $patient) use ($request) {
        //         $patient->where('last_name', 'LIKE', "%{$request->last_name}%");
        //     });
        // })
        // ->when($request->type_of_transaction, function(Builder $transaction) use ($request) {
        //     $transaction->whereHas('patient');
        // })
        // ->latest()->get();

        $patientRecords = Billing::whereHas('patient', function(Builder $patient) use ($request) {
            $patient->when($request->first_name, function(Builder $firstname) use ($request) {
                $firstname->where('first_name', 'LIKE', "%{$request->first_name}%");
            })
            ->when($request->last_name, function(Builder $lastname) use ($request) {
                $lastname->where('last_name', 'LIKE', "%{$request->last_name}%");
            })
            ->when($request->type_of_transaction, function(Builder $transaction) use ($request) {
                $transaction->where('type_of_transaction', 'LIKE', "%{$request->type_of_transaction}%");
            });
        })
        ->when($request->from, function(Builder $fromdate) use ($request) {
            $fromdate->whereDate('date_of_transaction', '>=', $request->from);
        })
        ->when($request->to, function(Builder $todate) use ($request) {
            $todate->whereDate('date_of_transaction', '<=', $request->to);
        })
        ->latest()->get();

        return $patientRecords;
    }
}
