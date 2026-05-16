@extends('layouts.admin')
@section('title', 'Imports')
@section('content')
<div class="p-6">
    <div class="mb-6 flex justify-between">
        <h2 class="text-2xl font-bold">Import/Export Operations</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Import Books</h3>
            <form action="{{ route('admin.imports.books') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium">Excel/CSV File</label>
                    <input type="file" name="file" accept=".xlsx,.csv" required class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Upload & Queue</button>
            </form>
            <a href="{{ route('admin.imports.books.template') }}" class="text-sm text-blue-600 mt-2 inline-block">Download Template</a>
        </div>
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Export Books</h3>
            <form action="{{ route('admin.books.export') }}" method="GET" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium">Category</label>
                    <select name="category_id" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">All</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Price Range</label>
                    <input type="number" name="price_min" placeholder="Min" class="mt-1 block w-24 rounded-md border-gray-300">
                    -
                    <input type="number" name="price_max" placeholder="Max" class="mt-1 block w-24 rounded-md border-gray-300 ml-2">
                </div>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">Export XLSX</button>
            </form>
        </div>
    </div>
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Operations</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">File</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Success/Fail</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="px-6 py-4 text-sm">{{ $log->filename }}</td>
                                <td class="px-6 py-4 text-sm">{{ ucfirst($log->type) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $log->status == 'completed' ? 'bg-green-100 text-green-800' : ($log->status == 'failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $log->success_rows ?? 0 }} / {{ $log->failed_rows ?? 0 }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('admin.imports.progress', $log) }}" class="text-blue-600 hover:underline mr-2" onclick="checkProgress({{ $log->id }})">Progress</a>
                                    @if($log->errors && count($log->errors))
                                        <a href="{{ route('admin.imports.errors', $log) }}" class="text-red-600 hover:underline">Errors</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">No operations</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $logs->links() }}
        </div>
    </div>
</div>

<script>
function checkProgress(id) {
    fetch(`/admin/imports/${id}/progress`)
        .then(response => response.json())
        .then(data => alert(`Status: ${data.status}\nSuccess: ${data.success_rows || 0}\nFailed: ${data.failed_rows || 0}`));
}
</script>
@endsection

