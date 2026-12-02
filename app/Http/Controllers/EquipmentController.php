<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EquipmentController extends Controller
{
    public function index()
    {
        // Only show equipment created by the logged-in user
        $equipment = Equipment::where('user_id', Auth::id())->latest()->paginate(10);
        return view('equipment.index', compact('equipment'));
    }

    public function create()
    {
        return view('equipment.create');
    }

    public function store(Request $request)
    {
        // Server-side validation
        $validated = $request->validate([
            'equipment_name' => 'required|string|max:255',
            'category' => 'required|in:paddles,balls,nets,accessories', 
            'unit_price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availability_status' => 'required|in:available,unavailable', 
        ]);

        $validated['user_id'] = Auth::id();
        Equipment::create($validated);

        return redirect()->route('equipment.index')->with('success', 'Equipment added successfully.');
    }

    public function show(Equipment $equipment)
    {
        if ($equipment->user_id !== Auth::id()) abort(403);
        return view('equipment.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        if ($equipment->user_id !== Auth::id()) abort(403);
        return view('equipment.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        if ($equipment->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'equipment_name' => 'required|string|max:255',
            'category' => 'required|in:paddles,balls,nets,accessories',
            'unit_price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'availability_status' => 'required|in:available,unavailable',
        ]);

        $equipment->update($validated);

        return redirect()->route('equipment.index')->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment)
    {
        if ($equipment->user_id !== Auth::id()) abort(403);
        
        $equipment->delete();
        return redirect()->route('equipment.index')->with('success', 'Equipment deleted successfully.');
    }
}