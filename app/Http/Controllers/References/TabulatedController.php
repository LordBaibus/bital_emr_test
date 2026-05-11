<?php

namespace App\Http\Controllers\References;

use App\Http\Controllers\Controller;

use App\Http\Requests\References\TabulatedRequest;
use App\Models\References\Tabulated;

class TabulatedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tabulated = Tabulated::latest()->get();

        return view('references.tabulated-list.index', compact('tabulated'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TabulatedRequest $request)
    {
        // Validate the request data
        $validated = $request->validated();
    
        // Check if 'list' is an array and not empty
        if (is_array($validated['list']) && !empty($validated['list'])) {
            
            // Create the new record
            Tabulated::create([
          
                'list' => json_encode($validated['list']),      // Store the 'list' field as a JSON string
                'dosage' => $validated['dosage'] ?? null,       // Same with dosage
            ]);
    
            // Return back with success status
            return back()->with('status', 'Saved successfully!');
        } else {
            // If 'list' is not an array or is empty, return with an error
            return back()->withErrors(['list' => 'The list field must contain valid data.']);
        }
    }

    


    /**
     * Update the specified resource in storage.
     */
    public function update(TabulatedRequest $request, Tabulated $tabulated)
    {
        // Validate the request data
        $validated = $request->validated();
    
        // Update the existing Tabulated record
        $tabulated->update([
          
            'dosage' => $validated['dosage'] ?? null,      // If 'dosage' is not provided, use null
        ]);
    
        // Check if 'list' is an array and is not empty
        if (is_array($validated['list']) && !empty($validated['list'])) {
            // Update the 'list' field with the JSON encoded array
            $tabulated->update([
                'list' => json_encode($validated['list']),
            ]);
        } else {
            // If 'list' is not valid, return back with an error message
            return back()->withErrors(['list' => 'The list field must contain valid data.']);
        }
    
        // Return back with a success status message
        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tabulated $tabulated)
    {
        $tabulated->delete();

        return back()->with('status', 'deleted');
    }
}
