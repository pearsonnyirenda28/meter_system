<?php

namespace App\Http\Controllers;

use App\Models\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function show()
    {
        if (!session('otp_user_id')) return redirect()->route('login');
        return view('auth.otp');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => ['required','string','size:6']]);

        $userId = session('otp_user_id');
        if (!$userId) return redirect()->route('login')->withErrors(['otp' => 'Session expired.']);

        $otp = Otp::where('user_id', $userId)->where('used', false)->latest()->first();
        if (!$otp || !$otp->isValid()) return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        if ($otp->token !== $request->otp) return back()->withErrors(['otp' => 'Incorrect OTP.']);

        $otp->update(['used' => true]);

        Auth::loginUsingId($userId);
        session()->forget('otp_user_id');
        session()->regenerate();

        // Pass the Sanctum token to the view (it will be saved in localStorage)
        $token = session('auth_token');
        session()->flash('auth_token', $token);

        return redirect()->intended(route('dashboard'));
    }
}