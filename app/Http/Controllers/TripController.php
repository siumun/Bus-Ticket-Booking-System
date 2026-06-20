<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Bus;
use App\Models\BusRoute;


class TripController extends Controller
{

public function index()
{
    $trips = Trip::with(['bus', 'route'])->get();
    return view('company.trip.manage', compact('trips'));
}

    public function create()
    {
        $buses = Bus::all();
        $routes = BusRoute::all();
        return view('company.trip.create', compact('buses', 'routes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'route_id' => 'required|exists:bus_routes,id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'total_seats' => 'required|integer|min:1',
        ]);

        Trip::create($validated);

        return redirect()->route('company.trip.index')
            ->with('success', 'Trip created successfully!');
    }

    public function edit($id)
    {
        $trip = Trip::findOrFail($id);
        $buses = Bus::all();
        $routes = BusRoute::all();
        return view('company.trip.edit', compact('trip', 'buses', 'routes'));
    }

    public function update(Request $request, $id)
    {
        $trip = Trip::findOrFail($id);

        $validated = $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'route_id' => 'required|exists:bus_routes,id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'price' => 'required|numeric|min:0',
            'total_seats' => 'required|integer|min:1',
        ]);

        $trip->update($validated);

        return redirect()->route('company.trip.index')
            ->with('success', 'Trip updated successfully!');
    }

    public function destroy($id)
    {
        $trip = Trip::findOrFail($id);
        $trip->delete();

        return redirect()->route('company.trip.index')
            ->with('success', 'Trip deleted successfully!');
    }

    public function manage()
    {
    $trips = Trip::with(['bus', 'route'])->get();
    return view('company.trip.manage', compact('trips'));
    }

    public function show($id)
{
    $trip = Trip::with(['bus', 'route'])->findOrFail($id);
    return view('company.trip.show', compact('trip'));
}

}