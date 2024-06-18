<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\VisitingRecordRequest;
use App\Models\Patients\Patient;
use App\Models\Patients\VisitingRecord;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitingRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.visiting-records.index', compact('patients'));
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
    public function store(VisitingRecordRequest $request)
    {
        $year = Carbon::now()->format('Y');

        $validated = $request->validated();

        $patient = Patient::findOrFail($request->patient);

        $count = $patient->documentCount->visiting_record_count;

        $validated['visit_number'] = 'VR'. $year. str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        $latest = $patient->visitingRecords()->create($validated);

        $patient->documentCount()->update([
            'visiting_record_count' => $count + 1
        ]);

        session(['latest' => $latest]);

        return back()->with('newly-saved', 'saved succesful');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $settings = Setting::first();
        $visitingRecords = $patient->visitingRecords()->latest()->get();
        return view('patients.visiting-records.show', compact('visitingRecords', 'patient', 'settings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VisitingRecord $visitingRecord)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VisitingRecordRequest $request, VisitingRecord $visitingRecord)
    {
        $validated = $request->validated();

        if($request->saving_option === 'new') {
            $this->store($request);
        } else {
            $visitingRecord->update($validated);
        }

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VisitingRecord $visitingRecord)
    {
        $visitingRecord->delete();

        return back();
    }

    public function getIcd10Codes(Request $request)
    {
        $searchResult = [];

        if($request->has('q')) {
            $search = $request->q;
            $searchResult = DB::table('icd10_codes')
                                ->select('id', 'code')
                                ->where('code', 'LIKE', "%$search")
                                ->get();
        }

        return response()->json($searchResult);
    }

    public function getIcd10Descriptions(Request $request)
    {
        $searchResult = [];

        if($request->has('q')) {
            $search = $request->q;
            $searchResult = DB::table('icd10_codes')
                                ->select('id', 'description')
                                ->where('description', 'LIKE', "%$search")
                                ->get();
        }

        return response()->json($searchResult);
    }

    /**
     * Set session if yes is selected in billing
     */
    public function newBilling($data)
    {
        session(['billing' => $data]);
    }
}
