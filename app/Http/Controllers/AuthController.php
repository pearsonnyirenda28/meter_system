<?php

namespace App\Http\Controllers;

use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $credentials = [
            $field    => $request->login,
            'password'=> $request->password,
        ];

        if (!Auth::validate($credentials)) {
            return back()->withErrors([
                'login' => 'Invalid credentials.',
            ])->onlyInput('login');
        }

        $user = User::where($field, $request->login)->first();

        if (!$user->is_active) {
            return back()->withErrors(['login' => 'Your account has been deactivated.']);
        }

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        Otp::create([
            'user_id'   => $user->id,
            'token'     => $otp,
            'expires_at'=> now()->addMinutes(5),
        ]);

        session(['otp_user_id' => $user->id]);
        session()->flash('otp_code', $otp);

        // If you ever want to send a real email, uncomment the line below
        // $user->notify(new \App\Notifications\OtpNotification($otp));

        return redirect()->route('otp.show');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}