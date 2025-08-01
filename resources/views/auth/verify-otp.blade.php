@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">Verify OTP</h2>

    @if ($errors->any())
        <div class="mb-4">
            <ul class="text-red-600 text-sm">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('debug_otp'))
        <div class="mb-4 text-sm text-blue-600">Debug OTP: <strong>{{ session('debug_otp') }}</strong></div>
    @endif

    <form method="POST" action="{{ route('otp.verify') }}">
        @csrf
        <input type="hidden" name="mobile" value="{{ $mobile }}">
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Enter OTP</label>
            <input type="text" name="otp" required class="mt-1 block w-full px-3 py-2 border rounded" placeholder="Enter 6-digit OTP">
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded">Verify OTP</button>
    </form>
</div>
@endsection
<h2>Email OTP</h2>
<x-guest-layout>
    <x-auth-card>
        @if(session('success'))
            <div class="text-green-600 mb-4">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('verify.otp') }}">
            @csrf
            <div>
                <x-label for="otp" value="Enter OTP" />
                <x-input id="otp" class="block mt-1 w-full" type="text" name="otp" required />
            </div>
            <div class="mt-4">
                <x-button>
                    Verify OTP
                </x-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
