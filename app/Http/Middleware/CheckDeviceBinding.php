<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\Request;

class CheckDeviceBinding
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        if (!$user) return $next($request);

        // Generate/retrieve device fingerprint
        $fingerprint = $request->cookie('device_fingerprint') ?? bin2hex(random_bytes(20));
        if (!$request->cookie('device_fingerprint')) {
            setcookie('device_fingerprint', $fingerprint, time() + 31536000, '/', '', false, true);
        }

        // Find device by fingerprint or by IP+user agent (for first login)
        $device = Device::where('user_id', $user->id)
            ->where(function ($q) use ($fingerprint, $request) {
                $q->where('fingerprint', $fingerprint)
                  ->orWhere(function ($q2) use ($request) {
                      $q2->where('ip_address', $request->ip())
                         ->where('user_agent', $request->userAgent());
                  });
            })->first();

        if ($device) {
            $device->update([
                'ip_address'   => $request->ip(),
                'user_agent'   => $request->userAgent(),
                'last_used_at' => now(),
            ]);
        }

        // If no device found
        if (!$device) {
            $activeDevices = $user->devices()->where('is_active', true)->count();
            if ($activeDevices >= $user->device_limit) {
                abort(403, 'Device limit reached. Contact your administrator.');
            }
            Device::create([
                'user_id'     => $user->id,
                'fingerprint' => $fingerprint,
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
                'last_used_at'=> now(),
            ]);
        }

        return $next($request);
    }
}