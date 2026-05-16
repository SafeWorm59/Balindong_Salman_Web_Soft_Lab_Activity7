<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $books = collect();

        foreach ($cart as $bookId => $quantity) {
            $book = Book::find($bookId);
            if ($book) {
                $book->quantity = $quantity;
                $books->push($book);
            }
        }

        return view('cart.index', compact('books'));
    }

    public function add(Request $request, Book $book)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$book->id])) {
            $cart[$book->id]++;
        } else {
            $cart[$book->id] = 1;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Book added to cart!');
    }

    public function remove(Book $book)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$book->id])) {
            unset($cart[$book->id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Book removed from cart!');
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if ($request->quantity > 0) {
            $cart[$book->id] = $request->quantity;
        } else {
            unset($cart[$book->id]);
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Cart updated!');
    }

    /**
     * Full province => municipalities/cities mapping used for the selects.
     * Expand or move to config/database as needed; currently hard‑coded.
     */
    protected function locationData(): array
    {
        return config('locations');
    }

    protected function provinces(): array
    {
        return array_keys($this->locationData());
    }

    /**
     * Return municipalities/cities for a specific province. If no province is
     * specified, return a flat list of all locations (used for validation
     * fallback).
     */
    protected function municipalities(string $province = null): array
    {
        if ($province && isset($this->locationData()[$province])) {
            return $this->locationData()[$province];
        }

        return array_merge(...array_values($this->locationData()));
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $books = collect();
        $total = 0;

        foreach ($cart as $bookId => $quantity) {
            $book = Book::find($bookId);
            if ($book) {
                $book->quantity = $quantity;
                $books->push($book);
                $total += $book->price * $quantity;
            }
        }

        // pass location options to view
        $provinces = $this->provinces();
        $municipalities = $this->municipalities();
        $locations = $this->locationData();

        return view('cart.checkout', compact('books', 'total', 'provinces', 'municipalities', 'locations'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address_line1' => 'required|string|max:255',
            'shipping_address_line2' => 'nullable|string|max:255',
            'shipping_state' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::in($this->provinces())],
            'shipping_city' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::in($this->municipalities($request->shipping_state))],
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_country' => ['required', 'string', 'in:Philippines'],
            'payment_method' => 'required|in:cod,card',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        foreach ($cart as $bookId => $quantity) {
            $book = Book::find($bookId);
            if ($book) {
                $total += $book->price * $quantity;
            }
        }

        // Create order with shipping data
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_amount' => $total,
            'status' => 'pending', // will require admin approval
            'shipping_name' => $request->shipping_name,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address_line1' => $request->shipping_address_line1,
            'shipping_address_line2' => $request->shipping_address_line2,
            'shipping_city' => $request->shipping_city,
            'shipping_state' => $request->shipping_state,
            'shipping_postal_code' => $request->shipping_postal_code,
            'shipping_country' => $request->shipping_country,
        ]);

        // Create order items
        foreach ($cart as $bookId => $quantity) {
            $book = Book::find($bookId);
            if ($book) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                    'unit_price' => $book->price,
                ]);
            }
        }

// Send order confirmation email
        $order->load('user');
        $order->user->notify(new \App\Notifications\OrderPlaced($order));

// Clear cart
        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully! Your order is pending approval and will be processed by an admin.');
    }
}
