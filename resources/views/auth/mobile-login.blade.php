@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">Mobile Login</h2>

    @if ($errors->any())
        <div class="mb-4">
            <ul class="text-red-600 text-sm">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('otp.send') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Mobile Number</label>
            <input type="text" name="mobile" required class="mt-1 block w-full px-3 py-2 border rounded" placeholder="Enter 10-digit mobile">
        </div>
        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded">Send OTP</button>
    </form>
</div>
@endsection
