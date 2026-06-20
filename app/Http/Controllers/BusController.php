<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bus;

class BusController extends Controller
{
    // show all buses
    public function index()
    {
        $buses = Bus::where('user_id', auth()->id())->get();
        return view('company.bus.index', compact('buses'));
    }

    // show create form
    public function create()
    {
        return view('company.bus.create');
    }

    // save bus
    public function store(Request $request)
    {
        $request->validate([
            'bus_name' => 'required|string|max:255',
            'plate_number' => 'required|string|max:255|unique:buses'
        ]);

        Bus::create([
            'user_id' => auth()->id(),
            'bus_name' => $request->bus_name,
            'plate_number' => $request->plate_number
        ]);

        return redirect()
            ->route('company.bus.index')
            ->with('success', 'Bus created successfully');
    }

    public function edit($id)
    {
        $bus = Bus::findOrFail($id);
        return view('company.bus.edit', compact('bus'));
    }

    public function update(Request $request, $id)
    {
        $bus = Bus::findOrFail($id);

        $validated = $request->validate([
            'bus_name' => 'required|string|max:255',
            'plate_number' => 'required|string|max:20|unique:buses,plate_number,' . $id,
        ]);

        $bus->update($validated);

        return redirect()->route('company.bus.index')
            ->with('success', 'Bus updated successfully!');
    }

    public function destroy($id)
    {
        $bus = Bus::findOrFail($id);
        $bus->delete();

        return redirect()->route('company.bus.index')
            ->with('success', 'Bus deleted successfully!');
    }
}