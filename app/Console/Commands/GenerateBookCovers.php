<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class GenerateBookCovers extends Command
{
    protected $signature = 'books:generate-covers';
    protected $description = 'Generate book covers from Unsplash for all books';

    public function handle()
    {
        $books = Book::whereNull('cover_image')->get();

        if ($books->isEmpty()) {
            $this->info('All books already have cover images!');
            return;
        }

        $this->info("Generating covers for {$books->count()} books from Unsplash...");

        // Ensure directory exists
        $coversDir = storage_path('app/public/covers');
        if (!is_dir($coversDir)) {
            mkdir($coversDir, 0755, true);
        }

        // Keywords for book cover searches
        $keywords = ['book', 'library', 'reading', 'literature', 'novel', 'bookshelf', 'vintage book', 'open book', 'pages', 'bookstore'];

        foreach ($books as $index => $book) {
            try {
                // Vary the search keyword for diversity
                $keyword = $keywords[$index % count($keywords)];
                
                // Use Unsplash API to get a random image
                $response = Http::timeout(10)->get('https://api.unsplash.com/photos/random', [
                    'query' => $keyword,
                    'w' => 300,
                    'h' => 400,
                    'fit' => 'crop',
                    'client_id' => 'YOUR_UNSPLASH_KEY' // Free usage without key (limited requests)
                ]);

                if ($response->successful()) {
                    $imageUrl = $response->json('urls.regular');
                    
                    // Download and save the image
                    $imageData = file_get_contents($imageUrl);
                    
                    if ($imageData !== false) {
                        $filename = 'covers/book_' . $book->id . '_' . uniqid() . '.jpg';
                        Storage::disk('public')->put($filename, $imageData);
                        
                        $book->update(['cover_image' => $filename]);
                        $this->line("✓ Generated cover for: {$book->title}");
                    }
                } else {
                    // Fallback to placeholder if API fails
                    $this->generatePlaceholder($book);
                }
            } catch (\Exception $e) {
                $this->line("⚠ Using placeholder for: {$book->title}");
                $this->generatePlaceholder($book);
            }
            
            // Rate limit - wait a bit between requests
            sleep(1);
        }

        $this->info("✓ Successfully completed cover generation!");
    }

    private function generatePlaceholder($book)
    {
        try {
            $colors = ['FF6B6B', '4ECDC4', '45B7D1', 'FFA07A', '98D8C8', 'F7DC6F', 'BB86FC', 'FF6A88'];
            $color = $colors[$book->id % count($colors)];
            
            $title = htmlspecialchars($this->truncateText($book->title, 25));
            $author = htmlspecialchars($this->truncateText($book->author, 20));
            
            // Create SVG placeholder with no extra whitespace
            $svg = '<svg width="300" height="400" xmlns="http://www.w3.org/2000/svg">';
            $svg .= '<defs><style>text { font-family: Arial, sans-serif; }</style></defs>';
            $svg .= '<rect width="300" height="400" fill="#' . $color . '"/>';
            $svg .= '<g opacity="0.2">';
            $svg .= '<circle cx="80" cy="80" r="40"/>';
            $svg .= '<circle cx="220" cy="150" r="60"/>';
            $svg .= '<circle cx="150" cy="280" r="50"/>';
            $svg .= '</g>';
            $svg .= '<text x="150" y="170" font-size="18" font-weight="bold" fill="white" text-anchor="middle" dominant-baseline="middle">';
            $svg .= $title;
            $svg .= '</text>';
            $svg .= '<text x="150" y="210" font-size="14" fill="white" text-anchor="middle" dominant-baseline="middle" opacity="0.95">';
            $svg .= 'by ' . $author;
            $svg .= '</text>';
            $svg .= '</svg>';
            
            $filename = 'covers/book_' . $book->id . '_' . uniqid() . '.svg';
            Storage::disk('public')->put($filename, $svg);
            
            $book->update(['cover_image' => $filename]);
        } catch (\Exception $e) {
            // Silent fail - book just won't have a cover
        }
    }

    private function truncateText($text, $length)
    {
        return strlen($text) > $length ? substr($text, 0, $length - 3) . '...' : $text;
    }
}


