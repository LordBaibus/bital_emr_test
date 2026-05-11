<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\Prescription;
use App\Http\Requests\Patients\PrescriptionRequest;
use App\Models\Patients\Patient;

use Illuminate\Http\Request;
use App\Models\OwnerProfile;
use App\Models\Prescriptions;
use App\Models\References\Medications;
use App\Models\Remarks;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $patients = Patient::all()->unique('full_name'); // Ensure uniqueness by patient ID
        return view('patients.prescriptions.index', compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PrescriptionRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();
        $patient = Patient::findOrFail($request->patient);
        $count = $patient->documentCount->prescription_count;

        $validated['prescription_number'] = 'PR'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $patient->prescriptions()->create($validated);

        $patient->documentCount()->update([
            'prescription_count' => $count + 1
        ]);

        return back()->with('newly-saved', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient,Request $request)
    {
        $prescription = DB::table('prescriptions')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results
        $owner = OwnerProfile::first();
        $items = Remarks::all();
        $medications = Medications::all();
     
      

        $prescriptions = $patient->prescriptions()->latest()->get();
// dd($prescriptions);


        return view('patients.prescriptions.show', compact('prescriptions','prescription', 'patient', 'owner','medications','items'));

    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(PrescriptionRequest $request, Prescription $prescription)
    {
        $validated = $request->validated();

        if($request->update_option === 'new') {
            $this->store($request);
        } else {
            $prescription->update($validated);
        }

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return back()->with('status', 'deleted');
    }
}
