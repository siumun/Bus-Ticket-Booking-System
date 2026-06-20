<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusRoute;

class RouteController extends Controller
{
    public function index()
    {
        $routes = BusRoute::all();
        return view('company.route.index', compact('routes'));
    }

    public function create()
    {
        return view('company.route.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'distance' => 'required|numeric|min:0',
        ]);

        BusRoute::create($validated);

        return redirect()
            ->route('company.route.index')
            ->with('success', 'Route created successfully!');
    }

    public function edit($id)
    {
        $route = BusRoute::findOrFail($id);
        return view('company.route.edit', compact('route'));
    }

    public function update(Request $request, $id)
    {
        $route = BusRoute::findOrFail($id);

        $validated = $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'distance' => 'required|numeric|min:0',
        ]);

        $route->update($validated);

        return redirect()
            ->route('company.route.index')
            ->with('success', 'Route updated successfully!');
    }

    public function destroy($id)
    {
        $route = BusRoute::findOrFail($id);
        $route->delete();

        return redirect()
            ->route('company.route.index')
            ->with('success', 'Route deleted successfully!');
    }
}
