<?php

namespace App\Http\Controllers\References;

use App\Http\Controllers\Controller;
use App\Http\Requests\References\RemarksmedicationRequest;
use App\Models\References\Remarksmedication;

class RemarksmedicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $remarksmedication = Remarksmedication::latest()->get();

        return view('references.remarkmedication.index', compact('remarksmedication'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(RemarksmedicationRequest $request)
{
    $validated = $request->validated();

    // Make sure the 'name' is an array and contains valid values
    if (is_array($validated['name']) && !empty($validated['name'])) {
        // Optionally log or debug the data
        // \Log::info($validated['name']); // For debugging
        
        Remarksmedication::create([
            'name' => json_encode($validated['name']), // Ensure it's a valid JSON string
            'description' => $validated['description'] ?? null,
        ]);
    } else {
        return back()->withErrors(['name' => 'The name field must contain valid data.']);
    }

    return back()->with('status', 'saved');
}

    /**
     * Update the specified resource in storage.
     */
    public function update(RemarksmedicationRequest $request, Remarksmedication $remarksmedication)
    {
        $validated = $request->validated();

        if (isset($validated['name']) && is_array($validated['name']) && !empty($validated['name'])) {
        // Optionally log the data for debugging
        // \Log::info($validated['name']); // Uncomment for debugging

        // Update the diagnosis record
        try {
            $remarksmedication->update([
                'name' => json_encode($validated['name']), // Ensure it's a valid JSON string
                'description' => $validated['description'] ?? null,
            ]);
        } catch (\Exception $e) {
            return back()->withErrors(['update' => 'Failed to update diagnosis.']);
        }

       return back()->with('status', 'updated');
    } else {
        return back()->withErrors(['name' => 'The name field must contain valid data.']);
    }
    
    }
    
       

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Remarksmedication $remarksmedication)
    {
        $remarksmedication->delete();

        return back()->with('status', 'deleted');
    }
}
