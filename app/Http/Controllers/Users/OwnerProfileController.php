<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\OwnerProfileRequest;
use App\Models\BirForm;
use App\Models\OwnerProfile;

class OwnerProfileController extends Controller
{
    /**
     * Display the resource.
     */
    public function index()
    {
        return view('users.owner.index');
    }

    /**
     * Update owner's personal Information
     */
    public function updateDetails(OwnerProfileRequest $request)
    {
        $data = $request->validated();
        $owner = OwnerProfile::first();

        if($data['tab'] === 'personal-information') {
            if(array_key_exists('logo', $data)) {
                foreach($data['logo'] as $index => $item) {
                    $fileName = str_replace(' ', '-', $data['clinic'][$index]).'.'.$item->getClientOriginalExtension();
                    $path = $item->storeAs('clinic-logo', $fileName, 'public');
                    $data['logo'][$index] = $path;
                }
            }
            if($owner) {
                $owner->update($data);
            } else {
                OwnerProfile::create($data);
            }
            return redirect()->back()->with('status', 'details saved');

        } elseif($data['tab'] === 'bir-form') {
            if($owner) {
                if (array_key_exists('certificate_of_registration', $data)) {
                    $fileName = 'owner-bir-form.'.$data['certificate_of_registration']->getClientOriginalExtension();
                    $path = $data['certificate_of_registration']->storeAs('bir-form', $fileName, 'public');
                    $data['certificate_of_registration'] = $path;
                }
                if($owner->birForm()->exists()) {   
                    $owner->birForm()->update($data);
                } else{
                    $owner->birForm()->create($data);
                }
                return redirect()->back()->with('status', 'bir saved');
            } else {
                return redirect()->back()->with('status', 'no details');
            }
        }

    }
}
