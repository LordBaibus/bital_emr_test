<?php

namespace App\Http\Controllers;

use App\Models\Patients\Appointment;
use App\Models\Patients\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //

    public function index()
    {
        $patients = Patient::latest()->get();
        return view('dashboard', compact('patients'));
    }

    public function getAppointments()
    {
        $appointments = Appointment::latest()->get();
        $today = Carbon::now();

        $jsonData = [];

        foreach($appointments as $appointment) {
            $patient = Patient::findOrFail($appointment->patient_id);
            $endOfAppointment = $appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->appointment_end;

            if (Carbon::parse($endOfAppointment)->lessThanOrEqualTo($today)) {
                $color = '#4f4f4f';
            } else {
                $color = '#bb2124';
            }

            $jsonData[] = [
                'title' => $appointment->appointment_for . ' - ' . $patient->full_name,
                'start' => $appointment->appointment_date->format('Y-m-d') . 'T' . $appointment->appointment_start,
                'end' => $appointment->appointment_date->format('Y-m-d') . 'T' . $appointment->appointment_end,
                'color' => $color,
                'display' => 'block',
                'url' => '/patients/visiting-records/view/' . $patient->id,
                'patient' => $patient->id
            ];
        }

        return response()->json($jsonData);
    }

    public function setPatient($id)
    {
        $patient = Patient::findOrFail($id);

        session(['patient' => $patient]);
    }

}
