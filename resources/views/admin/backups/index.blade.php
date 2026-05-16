@extends('layouts.admin')
@section('title', 'Backups')
@section('content')
<div class="p-6">
    <div class="flex justify-between mb-6">
        <h2 class="text-2xl font-bold">Backup Management</h2>
        <form method="POST" action="{{ route('admin.backups.store') }}" class="inline">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">Manual Backup</button>
        </form>
    </div>
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Started</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Finished</th>
                </tr>
            </thead>
            <tbody>
                @forelse($backups as $backup)
                    <tr>
                        <td class="px-6 py-4">{{ $backup->backup_name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs rounded-full {{ $backup->status == 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($backup->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ $backup->size ? number_format($backup->size / 1024 / 1024, 1) . ' MB' : 'N/A' }}</td>
                        <td class="px-6 py-4">{{ $backup->started_at->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4">{{ $backup->finished_at ? $backup->finished_at->format('Y-m-d H:i') : 'Running...' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">No backups</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $backups->links() }}
</div>
@endsection

