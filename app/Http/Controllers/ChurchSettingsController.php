<?php

namespace App\Http\Controllers;

use App\Models\ChurchSettings;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class ChurchSettingsController extends Controller
{
    public function index()
    {
        $settings = ChurchSettings::paginate(10);
        return view('layouts.admin.settings', compact('settings'));
    }
    public function create()
    {
        return view('layouts.admin.settings.edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => "required|string",
            'value' => "required",
            'description' => "required",
        ]);
        $data['value'] = json_encode($data['value']);
        ChurchSettings::create($data);
        return back()->with('success', 'Setting added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
