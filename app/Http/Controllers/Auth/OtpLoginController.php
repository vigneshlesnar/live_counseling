<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class OtpLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.otp-login');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $otp = rand(100000, 999999);
        Session::put('otp', $otp);
        Session::put('email', $request->email);

        // Send OTP email
        Mail::raw("Your OTP is: $otp", function($message) use ($request) {
            $message->to($request->email)
                    ->subject("Your OTP Login Code");
        });

        return redirect()->route('verify.otp.form')->with('success', 'OTP sent to your email.');
    }

    public function showVerifyForm()
    {
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric']);

        if (Session::get('otp') == $request->otp) {
            $user = User::where('email', Session::get('email'))->first();

            Auth::login($user);
            Session::forget(['otp', 'email']);

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['otp' => 'Invalid OTP.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect('/login');
    }
}
