<?php

namespace App\Http\Controllers\References;

use App\Http\Controllers\Controller;
use App\Http\Requests\References\ServiceDescriptionRequest;
use App\Models\References\ServiceDescription;

class ServiceDescriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $serviceDescriptions = ServiceDescription::latest()->get();

        return view('references.service-description.index', compact('serviceDescriptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceDescriptionRequest $request)
    {
        $validated = $request->validated();

        ServiceDescription::create($validated);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(ServiceDescription $serviceDescription)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceDescription $serviceDescription)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ServiceDescriptionRequest $request, ServiceDescription $serviceDescription)
    {
        $validated = $request->validated();

        $serviceDescription->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceDescription $serviceDescription)
    {
        $serviceDescription->delete();

        return back();
    }
}
