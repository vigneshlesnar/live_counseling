<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Providers\RouteServiceProvider;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration form view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle the registration submission from the 3-step form.
     */
    public function store(Request $request): RedirectResponse
    {
        $messages = [
            'mobile.regex' => 'Mobile number must be exactly 10 digits.',
        ];

        $request->validate([
            // Step 1
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'mobile' => 'required|regex:/^[0-9]{10}$/|unique:users',
            'password' => 'required|string|confirmed|min:8',

            // Step 2
            'category' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'visa_type' => 'required|string|max:255',
            'passport' => 'required|string|max:255',

            // Step 3
            'age' => 'required|integer|min:1|max:100',
            'qualification' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'experience' => 'required|integer|min:0|max:50',
            'language' => 'required|string|max:255',
        ], $messages);

        $user = User::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'password' => Hash::make($request->password),

            // Step 2
            'category' => $request->category,
            'country' => $request->country,
            'visa_type' => $request->visa_type,
            'passport' => $request->passport,

            // Step 3
            'age' => $request->age,
            'qualification' => $request->qualification,
            'job_title' => $request->job_title,
            'experience' => $request->experience,
            'language' => $request->language,
        ]);

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
