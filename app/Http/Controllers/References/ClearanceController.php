<?php

namespace App\Http\Controllers\References;

use App\Http\Controllers\Controller;
use App\Http\Requests\References\ClearanceRequest;
use App\Models\References\Clearance;

class ClearanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clearance = Clearance::latest()->get();

        return view('references.clearance.index', compact('clearance'));
    }

    /**
     * Store a newly created resource in storage.
     */

     public function store(ClearanceRequest $request)
     {
         $validated = $request->validated();
 
         Clearance::create($validated);
 
         return back()->with('status', 'saved');
     }
    /**
     * Update the specified resource in storage.
     */

    
    
     public function update(ClearanceRequest $request, Clearance $clearance)
     {
         $validated = $request->validated();
 
         $clearance->update($validated);
 
         return back()->with('status', 'updated');
     }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Clearance $clearance)
    {
        $clearance->delete();

        return back()->with('status', 'deleted');
    }
}
