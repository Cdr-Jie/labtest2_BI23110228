<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // Show the order form
    public function create()
    {
        return view('order');
    }

    // Handle order submission
    public function store(Request $request)
    {
        $request->validate([
            'size' => 'required',
            'toppings' => 'array',
            'toppings.*' => 'nullable|string',
            'customer_name' => 'required|string',
            'customer_email' => 'required|email',
        ]);

        $toppings = array_filter($request->toppings); // remove empty selections

        // Base prices
        $prices = [
            'small' => 15,
            'medium' => 25,
            'large' => 35,
        ];

        $total = $prices[$request->size] ?? 0;

        // Extra RM 5 if more than 3 toppings
        if (count($toppings) > 3) {
            $total += 5;
        }

        // Save order
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'size' => $request->size,
            'toppings' => $toppings,
            'total' => $total,
        ]);

        return redirect()->back()->with('success', 'Order placed successfully! Total: RM ' . $total);
    }
}
