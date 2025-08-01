<x-guest-layout>
    <x-auth-card>
        <form method="POST" action="{{ route('send.otp') }}">
            @csrf
            <div>
                <x-label for="email" value="Email" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" required />
            </div>
            <div class="mt-4">
                <x-button>
                    Send OTP
                </x-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
