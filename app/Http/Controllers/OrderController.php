<?php

namespace App\Http\Controllers;

use App\Models\Chocolate;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('chocolate')->get();
        return response()->json($orders,options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'address' => 'required|string',
            'chocolate_id' => 'required|integer|exists:chocolates,id',
            'count' => 'required|integer|min:1|max:40'
        ]);

        $osszAr = Chocolate::find($request->chocolate_id)->price * $request->count;

        Order::create([
            ...$validated, 'all_price' => $osszAr
        ]);

        return response()->json(["uzenet" => "Sikeres rendelés!"],201,options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'count' => 'required|integer|min:1|max:40'
        ]);

        $order->count = $request->count;
        $order->all_price = $order->chocolate->price * $request->count;

        $order->save();

        return response()->json(["uzenet" => "Rendelés mennyisége frissítve!"],options:JSON_UNESCAPED_UNICODE);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(["uzenet" => "Rendelés törölve"],204,options:JSON_UNESCAPED_UNICODE);
    }
}
