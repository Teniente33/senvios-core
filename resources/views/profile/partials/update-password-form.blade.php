<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-password-field
                name="current_password"
                id="update_password_current_password"
                label="Contraseña actual"
                autocomplete="current-password"
                :required="false"
            />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" for="current_password" class="mt-2" />
        </div>

        <div>
            <x-password-field
                name="password"
                id="update_password_password"
                label="Nueva contraseña"
                autocomplete="new-password"
                :required="false"
                :strength="true"
                :checklist="true"
            />
            <x-input-error :messages="$errors->updatePassword->get('password')" for="password" class="mt-2" />
        </div>

        <div>
            <x-password-field
                name="password_confirmation"
                id="update_password_password_confirmation"
                label="Confirmar contraseña"
                autocomplete="new-password"
                :required="false"
            />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" for="password_confirmation" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
