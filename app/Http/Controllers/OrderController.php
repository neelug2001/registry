<?php

namespace App\Http\Controllers;

use App\Models\Order; 
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'offer'])->orderBy('id', 'desc')->get();
        
        return view('admin.orders.index', compact('orders'));
    }


   public function showUserOrders()
    {
        $orders = auth()->user()->orders()->with('offer')->orderBy('id', 'desc')->get();  

        return view('user.orders.index', compact('orders'));
    }




}
