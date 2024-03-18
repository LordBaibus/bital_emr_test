<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\UserRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all()->except([1]);
        $users = User::all()->sortBy('id', SORT_DESC)->except([1]);
        return view('users.accounts.index', compact('users', 'roles'));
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
    public function store(UserRequest $request)
    {
        $role = Role::findOrFail($request->validated('role_id'));
        $validated = $request->validated();

        //dd($validated['avatar']);

        if (array_key_exists('avatar', $validated)) {
            $path = $validated['avatar']->getRealPath();
            $mimeType = $validated['avatar']->getMimeType();
            $imageToSave = file_get_contents($path);
            $base64 = base64_encode($imageToSave);
            $validated['avatar'] = 'data:'.$mimeType.';base64,'.$base64;
        }

        $userAccount = User::make($validated);
        $userAccount->role()->associate($role);
        $userAccount->save();

        $userDetails = UserDetail::make($validated);
        $userDetails->user()->associate($userAccount);
        $userDetails->save();

        return redirect(route('user_accounts.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $validated = $request->validated();
        $role = Role::findOrFail($validated['role_id']);

        if (array_key_exists('avatar', $validated)) {
            $path = $validated['avatar']->getRealPath();
            $mimeType = $validated['avatar']->getMimeType();
            $imageToSave = file_get_contents($path);
            $base64 = base64_encode($imageToSave);
            $validated['avatar'] = 'data:'.$mimeType.';base64,'.$base64;
        }

        $user->role()->dissociate();
        $user->role()->associate($role);
        $user->update($validated);
        $user->userDetail->update($validated);

        return redirect(route('user_accounts.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect(route('user_accounts.index'));
    }
}
