<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" for="email" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-password-field
                name="password"
                id="password"
                label="Nueva contraseña"
                autocomplete="new-password"
                :strength="true"
                :checklist="true"
            />
        </div>

        <!-- Confirm Password -->
        <div class="mt-2">
            <x-password-field
                name="password_confirmation"
                id="password_confirmation"
                label="Confirmar contraseña"
                autocomplete="new-password"
            />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
