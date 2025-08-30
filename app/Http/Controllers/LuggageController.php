<?php

namespace App\Http\Controllers;

use App\Models\Luggage;
use Illuminate\Http\Request;

class LuggageController extends Controller
{
    public function index()
    {
        $luggage = Luggage::all();
        return view('luggage.index', compact('luggage'));
    }

    public function create()
    {
        return view('luggage.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bag_type' => 'required|string|max:255',
            'size' => 'required|string|max:255',
            'price' => 'required|numeric',
            'color' => 'required|string|max:255',
        ]);

        Luggage::create($request->all());

        return redirect()->route('luggage.index')->with('success', 'Luggage item created successfully!');
    }

    public function show(Luggage $luggage)
    {
        return view('luggage.show', compact('luggage'));
    }

    public function edit(Luggage $luggage)
    {
        return view('luggage.edit', compact('luggage'));
    }

    public function update(Request $request, Luggage $luggage)
    {
        $request->validate([
            'bag_type' => 'required|string|max:255',
            'size' => 'required|string|max:255',
            'price' => 'required|numeric',
            'color' => 'required|string|max:255',
        ]);

        $luggage->update($request->all());

        return redirect()->route('luggage.index')->with('success', 'Luggage item updated successfully!');
    }

    public function destroy(Luggage $luggage)
    {
        $luggage->delete();

        return redirect()->route('luggage.index')->with('success', 'Luggage item deleted successfully!');
    }
}