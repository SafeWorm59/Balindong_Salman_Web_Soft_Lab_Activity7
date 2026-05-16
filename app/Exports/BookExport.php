<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BookExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Book::with('category');
        foreach ($this->filters as $key => $value) {
            $query->where($key, $value);
        }
        return $query->get();
    }

    public function headings(): array
    {
        return [
            '#', 'Title', 'Author', 'ISBN', 'Price', 'Stock', 'Category', 'Description', 'Avg Rating'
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
            substr($book->description, 0, 100),
            round($book->average_rating, 1)
        ];
    }
}
