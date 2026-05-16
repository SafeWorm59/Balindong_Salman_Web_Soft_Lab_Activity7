@extends('layouts.admin')
@section('title', 'Audit Logs')
@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-6">Audit Trail</h2>
    <form method="GET" class="mb-6 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="number" name="user_id" placeholder="User ID" value="{{ request('user_id') }}" class="rounded-md border">
            <input type="text" name="auditable_type" placeholder="Model (App\Models\Book)" value="{{ request('auditable_type') }}" class="rounded-md border">
            <input type="text" name="event" placeholder="created|updated|deleted" value="{{ request('event') }}" class="rounded-md border">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">Filter</button>
        </div>
    </form>
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-6 py-3 text-left">ID</th>
                    <th class="px-6 py-3 text-left">User</th>
                    <th class="px-6 py-3 text-left">Event</th>
                    <th class="px-6 py-3 text-left">Model</th>
                    <th class="px-6 py-3 text-left">IP</th>
                    <th class="px-6 py-3 text-left">Date</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($audits as $audit)
                    <tr>
                        <td class="px-6 py-4">{{ $audit->id }}</td>
                        <td class="px-6 py-4">{{ $audit->user->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4"><span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">{{ $audit->event }}</span></td>
                        <td class="px-6 py-4">{{ str_replace('App\\Models\\', '', $audit->auditable_type) }} #{{ $audit->auditable_id }}</td>
                        <td class="px-6 py-4">{{ $audit->metadata['ip_address'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4">{{ $audit->created_at->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('audits.show', $audit) }}" class="text-blue-600 hover:underline mr-3">View</a>
                            <a href="{{ route('audits.export') }}" class="text-green-600 hover:underline">Export</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No audits</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $audits->appends(request()->query())->links() }}
</div>
@endsection

