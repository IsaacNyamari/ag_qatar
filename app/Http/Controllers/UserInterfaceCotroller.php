<?php

namespace App\Http\Controllers;

use App\Models\Sermon;
use Illuminate\Http\Request;

class UserInterfaceCotroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function contact()
    {
        return view('layouts.contact');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function sermons()
    {
        $sermons = Sermon::with('series')->get();
        return view('layouts.sermons', compact('sermons'));
    }
    public function showSermon(string $slug)
    {
        $sermon = Sermon::with('series')->where('slug', $slug)->first();
        return view('layouts.sermons.show', compact('sermon'));
    }

    /**
     * Display the specified resource.
     */
    public function about()

    {
        return view('layouts.about');
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function events()
    {
        return view('layouts.events');
        //
    }
    public function give()
    {
        return view('layouts.give');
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
