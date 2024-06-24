<?php

namespace App\Http\Controllers\References;

use App\Http\Controllers\Controller;
use App\Http\Requests\References\GoodRequest;
use App\Models\References\Good;

class GoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $goods = Good::latest()->get();

        return view('references.goods.index', compact('goods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GoodRequest $request)
    {
        $validated = $request->validated();

        Good::create($validated);

        return back()->with('status', 'saved');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GoodRequest $request, Good $good)
    {
        $validated = $request->validated();

        $good->update($validated);

        return back()->with('status', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Good $good)
    {
        $good->delete();

        return back()->with('status', 'deleted');
    }
}
