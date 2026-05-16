<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user (if not already present)
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Create customer users
        $customers = User::factory(10)->create(['role' => 'customer']);

        // Create categories
        $categories = Category::factory(8)->create();

        // Seed books using mass seeder
        $this->call(\Database\Seeders\MassBookSeeder::class);

        // Create reviews efficiently without loading all books if not necessary
        $books = Book::all();

        if ($books->isEmpty()) {
            $this->command->warn('No books found for seeding reviews. Skipping review creation.');
            return;
        }

        $customers->each(function ($customer) use ($books) {
            // Each customer reviews 3-5 random books
            $randomBooks = $books->random(rand(3, 5));

            $randomBooks->each(function ($book) use ($customer) {
                Review::factory()->create([
                    'user_id' => $customer->id,
                    'book_id' => $book->id,
                ]);
            });
        });
    }
}