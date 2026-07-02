<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\User;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index(User $user)
    {
        $devices = $user->devices()->latest()->get();
        return view('users.partials.devices', compact('user', 'devices'));
    }

    public function store(Request $request, User $user)
    {
        $data = $request->validate([
            'mac_address' => ['nullable', 'string', 'max:17', 'regex:/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/'],
        ]);

        $count = $user->devices()->where('is_active', true)->count();
        if ($count >= $user->device_limit) {
            return back()->with('error', "User already has the maximum allowed devices ({$user->device_limit}).");
        }

        Device::create([
            'user_id'     => $user->id,
            'mac_address' => $data['mac_address'] ?? null,
        ]);

        return back()->with('success', 'Device added.');
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return back()->with('success', 'Device removed.');
    }

    public function toggle(Device $device)
    {
        $device->update(['is_active' => !$device->is_active]);
        return back()->with('success', 'Device status updated.');
    }
}