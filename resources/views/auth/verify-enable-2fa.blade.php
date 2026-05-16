@extends('layouts.guest')

@section('title', 'Enable Two-Factor Authentication')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Enable Two-Factor Authentication</h2>
            <p class="text-gray-600 mt-2">Enter the 6-digit code sent to your email to enable 2FA</p>
        </div>

        @if (session('status'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('2fa.enable.complete') }}">
            @csrf

            <div class="mb-6">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Verification Code</label>
                <input type="text" 
                       name="code" 
                       id="code" 
                       maxlength="6" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-center text-2xl tracking-widest"
                       placeholder="000000"
                       required 
                       autofocus>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200">
                Enable 2FA
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-gray-800 text-sm">
                Cancel
            </a>
        </div>
    </div>
</div>
@endsection

