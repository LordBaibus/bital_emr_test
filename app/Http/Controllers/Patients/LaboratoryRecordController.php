<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Models\Patients\LaboratoryRecord;
use App\Http\Requests\Patients\LaboratoryRecordRequest;

use App\Models\Patients\Patient;

use App\Models\Patients\TabulatedRecord;
use App\Models\References\Diagnosis;
use App\Models\References\Remarks;
use App\Models\References\Tabulated;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaboratoryRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::all()->unique('full_name');
        
        return view('patients.laboratory-records.index', compact('patients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LaboratoryRecordRequest $request)
{
    $year = Carbon::now()->format('Y');
    $validated = $request->validated();
    $patient = Patient::findOrFail($request->input('patient'));
    $count = $patient->documentCount->laboratory_record_count;

    // Generate record number
    $validated['record_number'] = 'LR' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

    // Initialize an empty string to hold base64 encoded images
    $images = '';

    // Check if 'laboratory_image' exists and process each image
    if ($request->hasFile('laboratory_image')) {
        foreach ($request->file('laboratory_image') as $image) {
            $path = $image->getRealPath();
            $mimeType = $image->getMimeType();
            $imageToSave = file_get_contents($path);
            $base64 = base64_encode($imageToSave);
            $images .= 'data:' . $mimeType . ';base64,' . $base64 . '(ending)';
        }
        $validated['laboratory_image'] = $images;
    }

    // Add rotation information to validated data
    $validated['image_rotation'] = $request->input('image_rotation', 0);

    // Create the laboratory record
    $patient->laboratoryRecords()->create($validated);

    // Update document count
    $patient->documentCount()->update([
        'laboratory_record_count' => $count + 1
    ]);

    // Redirect back with a success message
    return back()->with('status', 'saved');
}


    public function show(Patient $patient)

    {
        $laboratoryrecord = DB::table('laboratory_records')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results

        $tabulatedrecord = DB::table('tabulated')
        ->orderBy('id', 'desc') // Sort by 'id' in descending order
        ->first(); // Retrieve the first record from the sorted results

        $laboratoryRecords = $patient->laboratoryRecords()->latest()->get();
        // $tabulated = DB::table('tabulated')->get();
        $tabulated = TabulatedRecord::latest()->get();
  
        $items = Tabulated::all();
    
        $items1 = Tabulated::all();
        // dd( $items1);

        return view('patients.laboratory-records.show', compact('laboratoryRecords','laboratoryrecord','items','items1', 'patient', 'tabulated', 'tabulatedrecord'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LaboratoryRecordRequest $request, LaboratoryRecord $laboratoryRecord)
    {
        // Validate the incoming request
        $validated = $request->validated();
    
        // Process images if any are provided
        if (array_key_exists('laboratory_image', $validated) && is_array($validated['laboratory_image'])) {
            $images = '';
    
            foreach ($validated['laboratory_image'] as $image) {
                $path = $image->getRealPath();
                $mimeType = $image->getMimeType();
                $imageToSave = file_get_contents($path);
                $base64 = base64_encode($imageToSave);
                $images .= 'data:' . $mimeType . ';base64,' . $base64 . '(ending)';
            }
    
            // Store the concatenated image data string
            $validated['laboratory_image'] = $images;
        }
    
        // Ensure image_rotation has a valid default value if not present
        $validated['image_rotation'] = $request->input('image_rotation', 0);
    
        // Update the laboratory record with validated data
        $laboratoryRecord->update($validated);
    
        // Redirect back with a status message
        return back()->with('status', 'Record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaboratoryRecord $laboratoryRecord)
    {
        $laboratoryRecord->delete();

        return back()->with('status', 'deleted');
    }
}
