<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\OwnerProfileRequest;
use App\Models\BirForm;
use App\Models\OwnerProfile;
use Illuminate\Support\Facades\File;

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
        
        // Exclude 'tab' from the data array
        $tab = $data['tab'];
        unset($data['tab']);

        if ($tab === 'personal-information') {
            // Handle logos separately (you can create a helper function for reusability)
            $data = $this->handleLogos($request, $data);

            if ($owner) {
                $owner->update($data);
            } else {
                OwnerProfile::create($data);
            }

            return redirect()->back()->with('status', 'Details saved');
        
        } elseif ($tab === 'bir-form') {
            if ($owner) {
                // Handle certificate of registration file upload
                if ($request->hasFile('certificate_of_registration')) {
                    $fileName = 'owner-bir-form.' . $data['certificate_of_registration']->getClientOriginalExtension();
                    $path = $data['certificate_of_registration']->storeAs('bir-form', $fileName, 'public');
                    $data['certificate_of_registration'] = $path;
                }

                // Create or update the related BirForm model
                if ($owner->birForm()->exists()) {
                    $owner->birForm()->update($data);
                } else {
                    $owner->birForm()->create($data);
                }

                return redirect()->back()->with('status', 'BIR form saved');
            } else {
                return redirect()->back()->with('status', 'No owner details found');
            }
        }

        return redirect()->back()->with('status', 'Invalid tab');
    }

    /**
     * Handle logo file uploads.
     */
    private function handleLogos($request, $data)
    {
        // Handle left_logo file upload
        if ($request->hasFile('left_logo')) {
            $data['left_logo'] = $this->uploadLogo($request->file('left_logo'), 'left_logo');
        }

        // Handle right_logo file upload
        if ($request->hasFile('right_logo')) {
            $data['right_logo'] = $this->uploadLogo($request->file('right_logo'), 'right_logo');
        }

        return $data;
    }

    /**
     * Upload logo and return the file path.
     */
    private function uploadLogo($file, $fileNamePrefix)
    {
        $fileName = str_replace(' ', '-', $fileNamePrefix) . '.' . $file->getClientOriginalExtension();

        // Delete existing file if it exists
        $existingPath = public_path('storage/clinic-logo/' . $fileName);
        if (File::exists($existingPath)) {
            File::delete($existingPath);
        }

        // Store the new file and return the file path
        return $file->storeAs('clinic-logo', $fileName, 'public');
    }
}