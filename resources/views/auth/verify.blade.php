<form method="POST" action="{{ route('verify.otp') }}">
    @csrf
    <input type="hidden" name="mobile" value="{{ $mobile }}">
    <input type="text" name="otp" placeholder="Enter OTP" required>
    <button type="submit">Verify OTP</button>
</form>
@if(session('debug_otp'))
    <div style="margin-top: 1rem; color: red;">
        <strong>Test OTP:</strong> {{ session('debug_otp') }}
    </div>
@endif
