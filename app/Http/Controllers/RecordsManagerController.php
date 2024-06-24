<?php

namespace App\Http\Controllers;

use App\Models\OwnerProfile;
use App\Models\Patients\Appointment;
use App\Models\Patients\Billing;
use App\Models\Patients\Patient;
use App\Models\Patients\Prescription;
use App\Models\Patients\VisitingRecord;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecordsManagerController extends Controller
{
    public function index(Request $request)
    {
        $path = $request->path();

        $billingRecords = Billing::latest()->get();
        $patients = Patient::latest()->get();
        $addresses = Patient::distinct()->pluck('address');
        $typeOfAssessment = VisitingRecord::distinct()->pluck('assessment')->filter();
        $typeOfTransaction = DB::table('type_of_transactions')->pluck('name');
        $medicationData = Prescription::distinct()->pluck('medication');
        $medications = [];

        foreach ($medicationData as $meds) {
            foreach ($meds as $item) {
                if(!in_array($item, $medications)) {
                    array_push($medications, $item);
                }
            }
        }

        $patientData = [
            'patients' => $patients,
            'addresses' => $addresses,
            'typeOfTransaction' => $typeOfTransaction,
            'typeOfAssessment' => $typeOfAssessment,
            'medications' => $medications
        ];

        if (str_contains($path, 'patients-report')) {

            return view('records-manager.patients-report', compact('patientData'));

        } elseif (str_contains($path, 'medications-report')) {

            return view('records-manager.medications-report', compact('patientData'));

        } elseif (str_contains($path, 'billings-report')) {

            return view('records-manager.billings-report', compact('patientData'));

        }
    }

    public function filterPatients(Request $request)
    {

        if ($request->form === 'patient-general-information')
        {
            $patientRecords = Patient::filterGeneralInformation($request);

            return redirect()->back()->with(['status' => 'patient-information', 'patientRecords' => $patientRecords])->withInput();

        }
        elseif ($request->form === 'patient-per-clinic')
        {
            $patientRecords = Appointment::filterPatientPerClinic($request);

            return redirect()->back()->with(['status' => 'patient-per-clinic', 'patientRecords' => $patientRecords])->withInput();
        }
        elseif ($request->form === 'hmo-patient-per-clinic')
        {
            $patientRecords = Appointment::filterHmoPerClinic($request);

            return redirect()->back()->with(['status' => 'hmo-per-clinic', 'patientRecords' => $patientRecords])->withInput();
        }
        
    }

    public function filterMedications(Request $request)
    {
        if ($request->form === 'general-medications')
        {
            $patientRecords = Prescription::filterGeneralMedications($request);

            return redirect()->back()->with(['status' => 'general-medications', 'patientRecords' => $patientRecords]);
        }
        elseif ($request->form === 'patient-per-medication')
        {
            $data = Prescription::filterPatientPerMedication($request);

            $patientRecords[$request->medication] = $data->all();

            return redirect()->back()->with(['status' => 'patient-per-medication', 'patientRecords' => $patientRecords]);
        }
    }

    public function filterBillings(Request $request)
    {
        $billingRecords = Billing::when($request->patient_first_name, function(Builder $firstname) use ($request) {
            $firstname->whereHas('patient', function(Builder $query) use ($request) {
                $query->where('first_name', 'LIKE', "%{$request->patient_first_name}%");
            });
        })
        ->when($request->patient_last_name, function(Builder $lastname) use ($request) {
            $lastname->whereHas('patient', function(Builder $query) use ($request) {
                $query->where('last_name', 'LIKE', "%{$request->patient_last_name}%");
            });
        })
        ->when($request->clinic, function(Builder $clinic) use ($request) {
            $clinic->where('clinic', $request->clinic);
        })
        ->when($request->name_of_physician, function(Builder $physician) use ($request) {
            $physician->where('attending_physician', $request->name_of_physician);
        })
        ->when($request->type_of_transaction, function(Builder $transaction) use ($request) {
            $transaction->whereHas('patient', function(Builder $query) use ($request) {
                $query->where('type_of_transaction', $request->type_of_transaction);
            });
        })
        ->when($request->date_from, function(Builder $from) use ($request) {
            $from->whereDate('date_of_transaction', '>=', Carbon::parse($request->date_from)->format('Y-m-d'));
        })
        ->when($request->date_to, function(Builder $to) use ($request) {
            $to->whereDate('date_of_transaction', '<=', Carbon::parse($request->date_to)->format('Y-m-d'));
        })
        ->latest()->get();

        return redirect()->back()->with('billingRecords', $billingRecords)->withInput();
    }
}
