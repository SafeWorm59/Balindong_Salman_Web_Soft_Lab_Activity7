<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BackupMonitoring;
use Illuminate\Http\Request;
use Spatie\Backup\Tasks\Backup\BackupJob;

class BackupController extends Controller
{
    public function index()
    {
        $backups = BackupMonitoring::latest()->paginate(10);
        return view('admin.backups.index', compact('backups'));
    }

    public function store(Request $request)
    {
        BackupJob::create()
            ->setDefaultOptions()
            ->run();
        return redirect()->route('admin.backups.index')->with('success', 'Backup started!');
    }
}
