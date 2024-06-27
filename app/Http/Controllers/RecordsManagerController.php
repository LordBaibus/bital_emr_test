<?php

namespace App\Http\Controllers;

use App\Models\Patients\Appointment;
use App\Models\Patients\Billing;
use App\Models\Patients\Patient;
use App\Models\Patients\Prescription;
use App\Models\Patients\VisitingRecord;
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

        } else {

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
        $patientRecords = Billing::filterBillings($request);

        return redirect()->back()->with(['status' => 'billing-information', 'patientRecords' => $patientRecords])->withInput();
    }
}
