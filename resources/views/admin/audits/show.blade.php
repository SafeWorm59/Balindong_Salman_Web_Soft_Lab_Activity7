@extends('layouts.admin')
@section('title', 'Audit Detail')
@section('content')
<div class="p-6">
    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-bold">Audit #{{ $audit->id }}</h2>
        <a href="{{ route('audits.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">Back</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Old Values</h3>
            <pre class="bg-gray-100 p-4 rounded text-sm overflow-auto">{{ json_encode($old, JSON_PRETTY_PRINT) }}</pre>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">New Values</h3>
            <pre class="bg-gray-100 p-4 rounded text-sm overflow-auto">{{ json_encode($new, JSON_PRETTY_PRINT) }}</pre>
        </div>
    </div>
    <div class="bg-white shadow mt-6 rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4">Metadata</h3>
        <pre class="bg-gray-100 p-4 rounded text-sm overflow-auto">{{ json_encode($audit->metadata, JSON_PRETTY_PRINT) }}</pre>
    </div>
</div>
@endsection

