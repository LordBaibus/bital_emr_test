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
        $services = Service::latest()->get();
        return view('references.services.index', compact('services'));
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
        $serviceDescription = ServiceDescription::findOrFail($request->service_description);
        $validated = $request->validated();
        $count = DB::table('service_counts')->pluck('count')->first();

        $validated['service_number'] = 'SERVICE-'.$year.'-'.str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $serviceDescription->services()->create($validated);

        DB::table('service_counts')->first()->update([
            'count' => $count + 1
        ]);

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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        //
    }
}
