<?php

namespace App\Http\Controllers;
use App\Models\Bus;
use App\Models\BusRoute;
use App\Models\Trip;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    //
    public function profile()
{
    return view('company.profile');
}

public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
    ]);

    $user = auth()->user();

    $data = [
        'name' => $request->name,
        'email' => $request->email,
    ];

    // Update password only if user entered new password
    if ($request->filled('new_password')) {

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $request->validate([
            'new_password' => 'confirmed|min:8'
        ]);

        $data['password'] = Hash::make($request->new_password);
    }

    $user->update($data);

    return back()->with('success', 'Profile updated successfully!');
}
}
