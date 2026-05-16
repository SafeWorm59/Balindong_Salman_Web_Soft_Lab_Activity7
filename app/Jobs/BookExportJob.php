<?php

namespace App\Jobs;

use App\Models\Book;
use App\Models\ExportLog;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BookExportJob implements FromQuery, WithHeadings, WithMapping, ShouldQueue, WithChunkReading, WithBatchInserts
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $exportLog;

    public function __construct(public ExportLog $exportLog)
    {
        $this->exportLog = $exportLog;
    }

    public function query()
    {
        $query = Book::with('category');
        // Apply filters from log
        if ($this->exportLog->filters) {
            $filters = $this->exportLog->filters;
            if (isset($filters['category_id'])) $query->where('category_id', $filters['category_id']);
            if (isset($filters['price_min'])) $query->where('price', '>=', $filters['price_min']);
            if (isset($filters['price_max'])) $query->where('price', '<=', $filters['price_max']);
            if (isset($filters['stock_low'])) $query->where('stock_quantity', '<=', $filters['stock_low']);
        }
        return $query;
    }

    public function headings(): array
    {
        return [
            'ID', 'Title', 'Author', 'ISBN', 'Price', 'Stock', 'Category', 'Description',
        ];
    }

    public function map($book): array
    {
        return [
            $book->id,
            $book->title,
            $book->author,
            $book->isbn,
            $book->price,
            $book->stock_quantity,
            $book->category->name,
            $book->description,
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
    }
}
