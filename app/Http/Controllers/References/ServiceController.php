<?php

namespace App\Http\Controllers\References;

use App\Http\Controllers\Controller;
use App\Http\Requests\References\ServiceRequest;
use App\Models\References\Service;
use App\Models\References\ServiceDescription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $serviceDescriptions = ServiceDescription::latest()->get();
        $services = Service::latest()->get();
        return view('references.services.index', compact('services', 'serviceDescriptions'));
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
    public function store(ServiceRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $validated = $request->validated();
        $serviceDescription = ServiceDescription::findOrFail($validated['service_description']);
        $count = DB::table('service_counts')->pluck('count')->first();

        $validated['service_number'] = 'SERVICE-'.$year.'-'.str_pad($count + 1, 6, '0', STR_PAD_LEFT);
        
        foreach($validated as $key => $value) {
            if($value === null) {
                $validated[$key] = '';
            }
        }

        $serviceDescription->services()->create($validated);

        DB::table('service_counts')->update(['count' => $count + 1]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ServiceRequest $request, Service $service)
    {
        $validated = $request->validated();
        $serviceDescription = ServiceDescription::findOrFail($validated['service_description']);
        
        foreach($validated as $key => $value) {
            if($value === null) {
                $validated[$key] = '';
            }
        }

        $service->serviceDescription()->dissociate();
        $service->serviceDescription()->associate($serviceDescription);
        $service->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();
        return back();
    }
}
