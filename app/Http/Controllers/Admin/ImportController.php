<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\BookImportJob;
use App\Jobs\BookExportJob;
use App\Models\Book;
use App\Models\ImportLog;
use App\Models\ExportLog;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\ExcelReader;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;

class ImportController extends Controller
{
public function index()
{
    $logs = ImportLog::latest()->paginate(10);
$categories = \App\Models\Category::all();
    return view('admin.imports.index', compact('logs', 'categories'));
}

    public function bookTemplate()
    {
        $template = [
            ['ISBN', 'Title', 'Author', 'Price', 'Stock', 'Category Name', 'Description']
        ];
        $filename = 'books-import-template.xlsx';
        $path = 'imports/templates/' . $filename;
        Storage::disk('public')->put($path, ExcelReader::create($filename, ExcelReader::XLSX)->sheet('Books')->fromArray($template)->download());
        return Storage::disk('public')->download($path);
    }

    public function booksImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv|max:10240', // 10MB
        ]);

        $file = $request->file('file');
        $filename = $file->getClientOriginalName();
        $log = ImportLog::create([
            'user_id' => auth()->id(),
            'filename' => $filename,
            'type' => 'books',
            'status' => 'pending',
        ]);

        BookImportJob::dispatch($log, $file)->onQueue('imports');

        return redirect()->route('admin.imports.index')->with('success', 'Import queued! Check progress.');
    }

    public function importProgress(ImportLog $log)
    {
        $log->refresh();
        return response()->json($log);
    }

    public function importErrors(ImportLog $log)
    {
        return response()->json($log->errors ?? []);
    }
}
