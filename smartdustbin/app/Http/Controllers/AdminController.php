<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $devices = Device::all();
        $totalDevices = $devices->count();
        $activeDevices = $devices->where('status', 'active')->count();
        $fullBins = $devices->where('capacity', '>=', 80)->count();
        
        return view('admin.dashboard', compact('devices', 'totalDevices', 'activeDevices', 'fullBins'));
    }

    /**
     * View own admin profile
     */
    public function profile()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        return view('admin.profile.show', compact('user'));
    }

    /**
     * Edit own admin profile
     */
    public function editProfile()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        return view('admin.profile.edit', compact('user'));
    }

    /**
     * Update own admin profile
     */
    public function updateProfile(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'telegram_chat_id' => 'nullable|string|max:255',
        ]);

        $user->update($data);
        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }

    /**
     * Change current admin user's password.
     */
    public function changePassword(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($data['current_password'], $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = \Illuminate\Support\Facades\Hash::make($data['password']);
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully.');
    }
}