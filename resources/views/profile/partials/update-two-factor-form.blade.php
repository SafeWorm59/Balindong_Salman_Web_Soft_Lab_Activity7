
<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Two-Factor Authentication') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Add additional security to your account using two-factor authentication.') }}
        </p>
    </header>

    @if (auth()->user()->two_factor_enabled)
        <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-sm text-green-800">
                {{ __('Two-factor authentication is currently enabled for your account.') }}
            </p>
        </div>

        <form method="POST" action="{{ route('2fa.disable') }}" class="mt-4">
            @csrf
            @method('delete')

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-4 flex items-center gap-4">
                <x-primary-button>{{ __('Disable 2FA') }}</x-primary-button>
            </div>
        </form>
    @else
        <div class="mt-4 p-4 bg-gray-50 border border-gray-200 rounded-md">
            <p class="text-sm text-gray-600">
                {{ __('Two-factor authentication is currently disabled for your account.') }}
            </p>
        </div>

        <form method="POST" action="{{ route('2fa.enable') }}" class="mt-4">
            @csrf

            <div>
                <x-input-label for="password" :value="__('Password to enable 2FA')" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-4 flex items-center gap-4">
                <x-primary-button>{{ __('Enable 2FA') }}</x-primary-button>
            </div>
        </form>
    @endif
</section>

