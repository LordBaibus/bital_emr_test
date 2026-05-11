<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\TabulatedRecordRequest;
use App\Http\Requests\Patients\TabulatedRequest;
use App\Models\Patients\Patient;
use App\Models\Patients\TabulatedRecord;
use App\Models\References\Remarks;
use App\Models\References\Tabulated;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TabulatedRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all()->unique('full_name');
        return view('patients.tabulated-record.index', compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TabulatedRecordRequest $request)
    { 
        $validatedData = $request->validate([
          'date_of_tabulated' => 'required|nullable|array', 
          'date_of_tabulated.*' => 'string',
          'result_of_tabulated' => 'nullable|array',
          'result_of_tabulated.*' => 'array',
          'result_of_tabulated.*.*' => 'string',
          'list' => 'sometimes|nullable|array',
          'list.*' => 'string',
          'dosage' => 'sometimes|nullable|array',
          'dosage.*' => 'string',
        ]);
    
   
        if (!empty($validatedData['date_of_tabulated'])) {
            $validatedData['date_of_tabulated'] = json_encode($validatedData['date_of_tabulated']);
        } else {
            $validatedData['date_of_tabulated'] = null; // Handle case where no input is provided
        }
        
        if (!empty($validatedData['result_of_tabulated'])) {
            $validatedData['result_of_tabulated'] = json_encode($validatedData['result_of_tabulated']);
        } else {
            $validatedData['result_of_tabulated'] = null; // Handle case where no input is provided
        }

        if (!empty($validatedData['list'])) {
            $validatedData['list'] = json_encode($validatedData['list']);
        } else {
            $validatedData['list'] = null; // Handle case where no input is provided
        }

        
        if (!empty($validatedData['dosage'])) {
            $validatedData['dosage'] = json_encode($validatedData['dosage']);
        } else {
            $validatedData['dosage'] = null; // Handle case where no input is provided
        }

      
   
    

         
    
        $year = Carbon::now()->format('Y');
        $patient = Patient::findOrFail($request->input('patient'));
        $count = $patient->documentCount->tabulated_record_count;
    
        // Generate record number
         $validatedData['record_number'] = 'TL' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);
    
        // Optionally set entry_date to now if needed
        // $validatedData['entry_date'] = now(); 
    
        // Create the tabulated record
        $patient->tabulated()->create($validatedData);
    
        // Update the document count
        $patient->documentCount()->update([
            'tabulated_record_count' => $count + 1
        ]);
    
        return back()->with('status', 'save');
    }


    // Calculate the amount
 
    public function show(Patient $patient)
    
    {
        $tabulatedRecord = DB::table('tabulated')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results

        $settings = Setting::first();
        $tabulatedRecords = $patient->tabulated()->latest()->get();
        $items = Tabulated::all();

        $items1 = Remarks::all();
        // dd($tabulatedRecords);
        return view('patients.tabulated-record.show' , compact('tabulatedRecords','tabulatedRecord','items','items1', 'patient', 'settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TabulatedRecordRequest $request, TabulatedRecord $tabulated)
    {
        // Validate the incoming request data
        
        $validated = $request->validated(); // ito problema mo ikaw mag check ano problema

        
        $tabulated->update($validated);
     
        return back()->with('status', 'updated');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TabulatedRecord $tabulated)
    {
        $tabulated->delete();

        return back()->with('status', 'deleted');
    }
}
