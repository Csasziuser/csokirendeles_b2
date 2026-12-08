<?php

namespace App\Http\Controllers;

use App\Models\Chocolate;
use Illuminate\Http\Request;

class ChocolateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chocolates = Chocolate::all();
        return response()->json($chocolates,200,options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'chocolate_name' => 'required|string|max:255',
            'price' => 'required|integer',
            'expiry_date' => 'required|date|after_or_equal:today'
        ]);

        Chocolate::create($validated);

        return response()->
                json(["uzenet" => "Csokoládé a rendszerben!"],201,options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Display the specified resource.
     */
    public function show(Chocolate $chocolate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chocolate $chocolate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chocolate $chocolate)
    {
        //
    }
}
