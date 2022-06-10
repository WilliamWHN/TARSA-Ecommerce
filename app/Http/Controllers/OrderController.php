<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', '=', Auth::user()->id);
        return view('orders.index')->with('orders', $orders);
    }

    public function store(Request $request)
    {
        if(!Auth::user()->getDeliveryAddress()){
            return redirect()->route('addresses.create');
        }
    }
}
