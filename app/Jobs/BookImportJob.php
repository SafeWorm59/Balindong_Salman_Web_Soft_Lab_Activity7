<?php

namespace App\Jobs;

use App\Models\Book;
use App\Models\Category;
use App\Models\ImportLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Events\AfterImport;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookImportJob implements ToModel, WithHeadingRow, WithChunkReading, WithValidation, WithBatchInserts, WithEvents, SkipsOnFailure
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $importLog;
    public $file;

    public function __construct(ImportLog $log, $file)
    {
        $this->importLog = $log;
        $this->file = $file;
    }

    public function model(array $row)
    {
        $category = Category::firstOrCreate(
            ['name' => $row['category_name']],
            ['description' => 'Imported category']
        );

        return new Book([
            'category_id' => $category->id,
            'title' => $row['title'],
            'author' => $row['author'],
            'isbn' => $row['isbn'],
            'price' => (float) $row['price'],
            'stock_quantity' => (int) $row['stock'],
            'description' => $row['description'] ?? null,
        ]);
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function rules(): array
    {
        return [
            'isbn' => 'required|string|regex:/^(?:ISBN[- ]*(?:10[- ]*)?|ISBN[- ]*(?:13[- ]*)?)(?:\d{1,5}[- ]?\d{1,7}[- ]?\d{1,6}[- ]?\d|(?:\d{9}[- ]*)?\d)$/|unique:books,isbn',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:9999.99',
            'stock' => 'required|integer|min:0',
            'category_name' => 'required|string',
        ];
    }

    public function onFailure(SkipsFailures $failure)
    {
        $this->importLog->increment('failed_rows');
        $errors[] = $failure->errors();
    }

    public function registerEvents(): array
    {
        return [
            AfterImport::class => function(AfterImport $event) {
                $this->importLog->update([
                    'status' => 'completed',
                    'total_rows' => $event->getReadCount(),
                    'success_rows' => $event->getReadCount() - $this->importLog->failed_rows,
                    'errors' => $this->errors ?? [],
                ]);
            },
        ];
    }
}
