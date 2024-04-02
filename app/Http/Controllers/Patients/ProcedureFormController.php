<?php

namespace App\Http\Controllers\Patients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patients\ProcedureFormRequest;
use App\Models\Patients\Patient;
use App\Models\Patients\ProcedureForm;
use App\Models\Setting;
use Carbon\Carbon;

class ProcedureFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.procedure-forms.index', compact('patients'));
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
    public function store(ProcedureFormRequest $request)
    {
        $year = Carbon::now()->format('Y');
        $patient = Patient::findOrFail($request->patient);
        $validated = $request->validated();
        $count = $patient->documentCount->procedure_forms_count;
        $images = '';

        if(array_key_exists('image', $validated)) {
            foreach($validated['image'] as $image) {
                $path = $image->getRealPath();
                $mimeType = $image->getMimeType();
                $imageToSave = file_get_contents($path);
                $base64 = base64_encode($imageToSave);
                $images = $images. 'data:'.$mimeType.';base64,'.$base64.'(ending)';
            }
            $validated['images'] = $images;
        }

        $validated['procedure_number'] = 'OR'.$year.str_pad($count + 1, 6, '0', STR_PAD_LEFT);
        $validated['name_of_doctor'] = $validated['attending_physician'];

        foreach($validated as $key => $value) {
            if($value === null) {
                $validated[$key] = '';
            }
        }

        $patient->procedureForms()->create($validated);

        $patient->documentCount()->update([
            'procedure_forms_count' => $count + 1
        ]);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $settings = Setting::first();
        $procedureForms = $patient->procedureForms()->latest()->get();
        return view('patients.procedure-forms.show', compact('procedureForms', 'patient', 'settings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProcedureForm $procedureForm)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProcedureFormRequest $request, ProcedureForm $procedureForm)
    {
        $validated = $request->validated();
        $images = '';

        if(array_key_exists('image', $validated)) {
            foreach($validated['image'] as $image) {
                $path = $image->getRealPath();
                $mimeType = $image->getMimeType();
                $imageToSave = file_get_contents($path);
                $base64 = base64_encode($imageToSave);
                $images = $images. 'data:'.$mimeType.';base64,'.$base64.'(ending)';
            }
            $validated['images'] = $images;
        }

        $validated['name_of_doctor'] = $validated['attending_physician'];

        foreach($validated as $key => $value) {
            if($value === null) {
                $validated[$key] = '';
            }
        }

        $procedureForm->update($validated);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProcedureForm $procedureForm)
    {
        $procedureForm->delete();

        return back();
    }
}
