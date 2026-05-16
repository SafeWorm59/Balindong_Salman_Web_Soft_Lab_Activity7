@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto mt-20 bg-white p-8 rounded shadow text-center">
    <h2 class="text-xl font-bold mb-4">Verify Your Email</h2>
    <p>A verification link has been sent to your email. Please verify to continue.</p>
    <form method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 mt-4">Resend Email</button>
    </form>
</div>
@endsection