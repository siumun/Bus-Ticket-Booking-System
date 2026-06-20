<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\BusRoute;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
{
    $buses = Bus::with(['user', 'trips.route', 'seats'])->get();

    return view('home', compact('buses'));
}

public function profile()
{
    return view('passenger.profile');
}

public function updateProfile(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
    ]);

    // update name + email
    $user->name = $request->name;
    $user->email = $request->email;

    // password change (ONLY if filled)
    if ($request->filled('new_password')) {

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect');
        }

        if ($request->new_password !== $request->new_password_confirmation) {
            return back()->with('error', 'New password confirmation does not match');
        }

        $user->password = Hash::make($request->new_password);
    }

    $user->save();

    return back()->with('success', 'Profile updated successfully');
}
}
