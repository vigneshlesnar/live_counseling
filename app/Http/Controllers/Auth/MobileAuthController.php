<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MobileAuthController extends Controller
{
    // Show mobile login form
    public function showLoginForm()
    {
        return view('auth.mobile-login');
    }

    // Send OTP to user
    public function sendOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
        ]);

        $otp = rand(100000, 999999);

        $user = User::firstOrCreate(
            ['mobile' => $request->mobile],
            ['name' => 'User_' . $request->mobile]
        );

        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        Log::info("OTP for {$user->mobile} is {$otp}");

        // Show OTP directly on screen in local/dev environment
        if (app()->environment('local')) {
            return redirect()->route('otp.verify.form')
                ->with('mobile', $user->mobile)
                ->with('debug_otp', $otp);
        }

        return redirect()->route('otp.verify.form')->with('mobile', $user->mobile);
    }

    // Show OTP verification form
    public function showVerifyOtpForm(Request $request)
    {
        return view('auth.verify-otp', ['mobile' => session('mobile'), 'debug_otp' => session('debug_otp')]);
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('mobile', $request->mobile)->first();

        if (!$user) {
            return back()->withErrors(['mobile' => 'User not found.']);
        }

        if (
            $user->otp !== $request->otp ||
            now()->greaterThan($user->otp_expires_at)
        ) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        Auth::login($user); // ✅ This line is correct


        return redirect()->route('dashboard')->with('success', 'Logged in successfully.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully.');
    }
}
