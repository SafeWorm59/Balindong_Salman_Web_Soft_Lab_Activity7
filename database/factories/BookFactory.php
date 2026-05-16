<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookFactory extends Factory
{
    /**
     * Cache category IDs to avoid database queries per record
     */
    protected static $categoryIds = [];

    /**
     * Real-world publishers pool
     */
    protected static $publishers = [
        'Penguin Random House',
        'HarperCollins',
        'Simon & Schuster',
        'Hachette Livre',
        'Macmillan Publishers',
        'Scholastic Corporation',
        'Wiley',
        'Pearson Education',
        'Bloomsbury Publishing',
        'Oxford University Press',
        'Cambridge University Press',
        'McGraw-Hill Education',
        'Elsevier',
        'Springer Nature',
        'Thomson Reuters'
    ];

    /**
     * Format-based pricing ranges
     */
    protected static $formatPricing = [
        'hardcover' => [24.99, 49.99],
        'paperback' => [9.99, 24.99],
        'ebook' => [4.99, 19.99],
        'audiobook' => [14.99, 29.99]
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Load category IDs once
        if (empty(static::$categoryIds)) {
            static::$categoryIds = Category::pluck('id')->toArray();
        }

        // Select random format
        $formats = array_keys(static::$formatPricing);
        $format = $this->faker->randomElement($formats);
        
        // Get price range for selected format
        [$minPrice, $maxPrice] = static::$formatPricing[$format];
        $basePrice = $this->faker->randomFloat(2, $minPrice, $maxPrice);

        // Generate valid ISBN-13
        $isbn = $this->generateValidIsbn13();

        return [
            'isbn' => $isbn,
            'title' => $this->faker->unique()->sentence(rand(2, 6)),
            'author' => $this->faker->name(),
            'publisher' => $this->faker->randomElement(static::$publishers),
            'price' => $basePrice,
            'stock_quantity' => $this->faker->numberBetween(0, 1000),
            'category_id' => $this->faker->randomElement(static::$categoryIds),
            'format' => $format,
            'is_active' => $this->faker->boolean(85), // 85% active
            'published_at' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Generate a valid ISBN-13 with proper checksum
     *
     * @return string
     */
    protected function generateValidIsbn13(): string
    {
        // Start with 978 prefix
        $isbn = '978';
        
        // Generate 9 random digits
        for ($i = 0; $i < 9; $i++) {
            $isbn .= mt_rand(0, 9);
        }
        
        // Calculate checksum
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int)$isbn[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }
        
        $checksum = (10 - ($sum % 10)) % 10;
        $isbn .= $checksum;
        
        return $isbn;
    }

    /**
     * Factory state for bestseller books (high stock, always active)
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function bestseller()
    {
        return $this->state(function (array $attributes) {
            return [
                'stock_quantity' => $this->faker->numberBetween(500, 1000),
                'is_active' => true,
            ];
        });
    }
}