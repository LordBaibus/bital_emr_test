<?php

namespace App\Http\Controllers\References;

use App\Http\Controllers\Controller;
use App\Http\Requests\References\LaboratoryRequest;
use App\Models\References\Laboratory;

class LaboratoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $laboratory = Laboratory::latest()->get();

        return view('references.laboratory-packages.index', compact('laboratory'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LaboratoryRequest $request)
    {
        $validated = $request->validated();

        Laboratory::create($validated);

        return back()->with('status', 'saved');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LaboratoryRequest $request, Laboratory $laboratory)
    {
        $validated = $request->validated();

        $laboratory->update($validated);

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laboratory $laboratory)
    {
        $laboratory->delete();

        return back()->with('status', 'deleted');
    }
}
