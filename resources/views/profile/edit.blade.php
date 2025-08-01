<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            {{ __('Edit Profile') }}
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto p-4">
        @if (session('status'))
            <div class="mb-4 text-green-600">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="mt-4">
                <x-input-label for="name" value="Name" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                    :value="old('name', $user->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="mobile" value="Mobile" />
                <x-text-input id="mobile" class="block mt-1 w-full" type="text" name="mobile"
                    :value="old('mobile', $user->mobile)" required />
                <x-input-error :messages="$errors->get('mobile')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-primary-button>Update</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
