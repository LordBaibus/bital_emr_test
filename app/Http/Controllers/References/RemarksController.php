<?php

namespace App\Http\Controllers\References;

use App\Http\Controllers\Controller;
use App\Http\Requests\References\RemarksRequest;
use App\Models\References\Remarks;

class RemarksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $remarks = remarks::latest()->get();

        return view('references.remarks.index', compact('remarks'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(RemarksRequest $request)
{
    $validated = $request->validated();

    // Make sure the 'name' is an array and contains valid values
    if (is_array($validated['name']) && !empty($validated['name'])) {
        // Optionally log or debug the data
        // \Log::info($validated['name']); // For debugging
        
        Remarks::create([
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
    public function update(RemarksRequest $request, Remarks $remarks)
    {
        $validated = $request->validated();

        if (isset($validated['name']) && is_array($validated['name']) && !empty($validated['name'])) {
        // Optionally log the data for debugging
        // \Log::info($validated['name']); // Uncomment for debugging

        // Update the diagnosis record
        try {
            $remarks->update([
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
    public function destroy(Remarks $remarks)
    {
        $remarks->delete();

        return back()->with('status', 'deleted');
    }
}
