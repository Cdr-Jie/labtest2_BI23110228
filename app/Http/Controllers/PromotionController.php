<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promotion;

class PromotionController extends Controller
{
    // Display all promotions
    public function index()
    {
        $promotions = Promotion::orderBy('valid_until', 'asc')->get();
        return view('promotions', compact('promotions'));
    }

    // Optional: Show a single promotion
    public function show(Promotion $promotion)
    {
        return view('promotion-detail', compact('promotion'));
    }

    // Optional: For admin to create promotion
    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'valid_until' => 'required|date',
        ]);

        Promotion::create($request->only(['title','description','valid_until']));

        return redirect()->route('promotions.index')->with('success', 'Promotion added!');
    }
}
