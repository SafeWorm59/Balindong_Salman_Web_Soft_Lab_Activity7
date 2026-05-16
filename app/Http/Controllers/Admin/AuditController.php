<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OwenIt\Auditing\Models\Audit;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = Audit::with(['user', 'auditable']);
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->auditable_type);
        }
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }
        $audits = $query->latest()->paginate(20);
        return view('admin.audits.index', compact('audits'));
    }

    public function show(Audit $audit)
    {
        $old = json_decode($audit->old_values, true) ?? [];
        $new = json_decode($audit->new_values, true) ?? [];
        return view('admin.audits.show', compact('audit', 'old', 'new'));
    }

    public function export(Request $request)
    {
        $query = Audit::query();
        // Apply filters
        $filename = 'audit-trail-' . now()->format('Y-m-d') . '.csv';
        $audits = $query->get()->map(function ($audit) {
            return [
                'id' => $audit->id,
                'user' => $audit->user->name ?? 'Guest',
                'event' => $audit->event,
                'auditable' => $audit->auditable_type . '#' . $audit->auditable_id,
                'old_values' => $audit->old_values,
                'new_values' => $audit->new_values,
                'ip' => $audit->metadata['ip_address'] ?? '',
                'created_at' => $audit->created_at,
            ];
        });
        return Excel::download(new \App\Exports\AuditExport($audits), $filename);
    }
}
