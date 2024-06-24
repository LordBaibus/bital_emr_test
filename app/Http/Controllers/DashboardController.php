<?php

namespace App\Http\Controllers;

use App\Models\OwnerProfile;
use App\Models\Patients\Appointment;
use App\Models\Patients\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //

    public function index()
    {
        $today =  Carbon::now()->format('Y-m-d');

        $patients = Patient::latest()->get();
        $owner = OwnerProfile::first();
        $outPatientAppointmentsToday = Appointment::where('appointment_for', 'Out-Patient')
            ->whereDate('appointment_date', $today)
            ->get();
        $outPatientAppointments = $outPatientAppointmentsToday->groupBy('clinic');

        $inPatientAppointmentsToday = Appointment::where('appointment_for', 'In-Patient')
            ->whereDate('appointment_date', $today)
            ->get();
        $inPatientAppointments = $inPatientAppointmentsToday->groupBy('clinic');

        foreach($outPatientAppointments as $key => $item) {
            $outPatientAppointments[$key] = $outPatientAppointments[$key]->count();
        }

        foreach($inPatientAppointments as $key => $item) {
            $inPatientAppointments[$key] = $inPatientAppointments[$key]->count();
        }

        return view('dashboard', compact('patients', 'outPatientAppointmentsToday', 'inPatientAppointmentsToday', 'outPatientAppointments', 'inPatientAppointments'));
    }

    public function getOutPatientAppointments()
    {
        $appointments = Appointment::where('appointment_for', 'Out-Patient')->latest()->get();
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
                'title' => "{$patient->full_name} - {$appointment->clinic}",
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

    public function getInPatientAppointments()
    {
        $appointments = Appointment::where('appointment_for', 'In-Patient')->latest()->get();
        $today = Carbon::now();

        $jsonData = [];

        foreach($appointments as $appointment) {
            $patient = Patient::findOrFail($appointment->patient_id);
            $endOfAppointment = $appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->appointment_end;

            if (Carbon::parse($endOfAppointment)->lessThanOrEqualTo($today)) {
                $color = '#4f4f4f';
            } else {
                $color = '#28a745';
            }

            $jsonData[] = [
                'title' => "{$appointment->appointment_for} - {$patient->full_name} - {$appointment->clinic}",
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
