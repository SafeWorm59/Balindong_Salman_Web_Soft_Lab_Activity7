<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_review_unpurchased_book()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('reviews.store', $book), [
                'rating' => 5,
            ]);

        $response->assertRedirect(route('books.show', $book));
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('reviews', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);
    }

    public function test_user_can_review_after_completed_order()
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();

        // create a completed order containing the book
        $order = Order::create([
            'user_id' => $user->id,
            'total_amount' => 50,
            'status' => 'completed',
            'shipping_name' => 'Test',
            'shipping_phone' => '123',
            'shipping_address_line1' => '123 Main St',
            'shipping_city' => 'City',
            'shipping_state' => 'State',
            'shipping_postal_code' => '0000',
            'shipping_country' => 'Philippines',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'book_id' => $book->id,
            'quantity' => 1,
            'unit_price' => 50,
        ]);

        $response = $this->actingAs($user)
            ->post(route('reviews.store', $book), [
                'rating' => 4,
                'comment' => 'Nice read',
            ]);

        $response->assertRedirect(route('books.show', $book));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);
    }
}
