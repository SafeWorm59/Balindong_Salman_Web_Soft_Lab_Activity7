<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="w-full max-w-md mx-auto bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Two-Factor Authentication</h2>
                <p class="text-lg text-gray-600">Enter the 6-digit code from your email</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
                    <strong>Invalid code</strong>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('2fa.verify') }}">
                @csrf

                <div class="mb-8">
                    <label for="code" class="block text-sm font-semibold text-gray-700 mb-3">
                        Verification Code
                    </label>
                    <input type="text" 
                           name="code" 
                           id="code" 
                           maxlength="6"
                           inputmode="numeric"
                           autocomplete="one-time-code"
                           class="block w-full px-5 py-4 text-2xl font-mono tracking-widest uppercase border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition" 
                           placeholder="123456"
                           required 
                           autofocus>
                    <x-input-error :messages="$errors->get('code')" class="mt-2" />
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit" 
                            class="flex-1 bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 font-semibold py-4 px-6 rounded-xl text-white text-lg transition duration-200 shadow-lg">
                        Verify Code
                    </button>
                    <form method="POST" action="{{ route('2fa.resend') }}" style="display: inline;">
                        @csrf
                        <button type="submit" 
                                class="px-6 py-4 bg-gray-500 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 font-semibold rounded-xl text-white text-lg transition duration-200 shadow-lg">
                            Resend Code
                        </button>
                    </form>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
