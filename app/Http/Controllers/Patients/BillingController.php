<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\BillingRequest;
use App\Models\Patients\Billing;
use App\Models\Patients\Patient;
use App\Models\References\Good;
use App\Models\References\Service;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.billings.index', compact('patients'));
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
    public function store(BillingRequest $request)
    {
        $year = Carbon::now()->format('Y');

        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->billing_count;

        $validated['billing_number'] = 'BILL' . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $patient->billings()->create($validated);

        $patient->documentCount()->update([
            'billing_count' => $count + 1
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $settings = Setting::first();
        $billings = $patient->billings()->latest()->get();
        return view('patients.billings.show', compact('billings', 'patient', 'settings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Billing $billing)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BillingRequest $request, Billing $billing)
    {
        $validated = $request->validated();

        $billing->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Billing $billing)
    {
        $billing->delete();

        return back();
    }

    /**
     * Get all services data
     */
    public function getServices()
    {
        $services = Service::get(['id', 'name', 'amount']);

        return response()->json($services);
    }

    /**
     * Get all goods data
     */
    public function getGoods()
    {
        $goods = Good::get(['id', 'name', 'amount']);

        return response()->json($goods);
    }

    /**
     * Get all selected services and goods from particulars
     */
    public function getParticulars(Request $request)
    {
        if(array_key_exists('services', $request->all())) {
            $services = Service::whereIn('id', $request['services'])->get(['name', 'description', 'amount']);
            
            if(array_key_exists('goods', $request->all())) {
                $goods = Good::whereIn('id', $request['goods'])->get(['name', 'description', 'amount']);
                $particulars = $services->toBase()->merge($goods->toBase());
            } else {
                $particulars = $services->toBase();
            }
        } else {
            if(array_key_exists('goods', $request->all())) {
                $goods = Good::whereIn('id', $request['goods'])->get(['name', 'description', 'amount']);
                $particulars = $goods->toBase();
            }
        }

        return response()->json($particulars);
    }

    /**
     * Getting all particulars of specific billing record
     */
    public function getBillingRecordParticulars($id)
    {
        $billing = Billing::findOrFail($id);

        $particulars = $billing->particulars;

        return response()->json($particulars);
    }
}
