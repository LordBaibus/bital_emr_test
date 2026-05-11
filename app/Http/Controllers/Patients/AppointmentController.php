<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\Appointment;
use App\Http\Requests\Patients\AppointmentRequest;
use App\Models\Patients\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if(str_contains($request->path(), 'out-patients')) {

            $outPatientAppointments = Appointment::where('appointment_for', 'Out-Patient')->latest()->get();
            
            return view('patients.appointments.out-patients.index', compact('outPatientAppointments'));

        } else if(str_contains($request->path(), 'in-patients')) {

            $inPatientAppointments = Appointment::where('appointment_for', 'In-Patient')->latest()->get();

            return view('patients.appointments.in-patients.index', compact('inPatientAppointments'));
        } else {

            $patients = Patient::latest()->get();

            return view('patients.appointments.index', compact('patients'));
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AppointmentRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->appointment_count;

        $validated['appointment_number'] = 'APT'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $patient->appointments()->create($validated);

        $patient->documentCount()->update([
            'appointment_count' => $count + 1
        ]);

        return back()->with('status', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $appointments = $patient->appointments()->latest()->get();
        return view('patients.appointments.show', compact('appointments', 'patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AppointmentRequest $request, Appointment $appointment)
    {
        $validated = $request->validated();

        $appointment->update($validated);

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return back()->with('status', 'deleted');
    }

}
