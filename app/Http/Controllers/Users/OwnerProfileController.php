<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\OwnerProfileRequest;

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
        
    }
}
