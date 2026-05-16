@extends('layouts.app')

@section('title', 'Checkout - PageTurner')

@section('content')

<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto space-y-8">
        <h1 class="text-4xl font-light text-slate-900 text-center drop-shadow-lg glass-card p-6 rounded-3xl">Checkout</h1>

        @if ($errors->any())
            <div class="bg-red-500/20 backdrop-blur-md border border-red-300/50 text-white px-6 py-4 rounded-2xl shadow-xl" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline ml-2">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Order Summary -->
            <div class="bg-white/20 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-white/30">
                <h2 class="text-2xl font-medium text-white mb-6 text-center">Order Summary</h2>

                <div class="space-y-4">
                    @foreach($books as $book)
                        <div class="flex justify-between items-center py-3 border-b border-white/20">
                            <div>
                                <h3 class="font-medium text-white">{{ $book->title }}</h3>
                                <p class="text-sm text-sky-100">Qty: {{ $book->quantity }}</p>
                            </div>
                            <span class="font-semibold text-sky-200">${{ number_format($book->price * $book->quantity, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between items-center pt-6 mt-6 border-t border-white/30">
                    <span class="text-xl font-semibold text-white">Total:</span>
                    <span class="text-2xl font-bold text-sky-200">${{ number_format($total, 2) }}</span>
                </div>
            </div>

            <!-- Shipping & Payment Form -->
            <div class="bg-white/20 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-white/30">
                <h2 class="text-2xl font-medium text-white mb-6 text-center">Shipping & Payment</h2>

                <form action="{{ route('cart.process') }}" method="POST">
                    @csrf

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="shipping_name" class="block text-sm font-medium text-white mb-2">Recipient Name</label>
                                <input type="text" id="shipping_name" name="shipping_name" value="{{ old('shipping_name') }}" class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white placeholder-sky-200 focus:ring-2 focus:ring-sky-300 focus:border-sky-300 transition-all" required />
                            </div>

                            <div>
                                <label for="shipping_phone" class="block text-sm font-medium text-white mb-2">Phone Number</label>
                                <input type="text" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone') }}" class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white placeholder-sky-200 focus:ring-2 focus:ring-sky-300 focus:border-sky-300 transition-all" required />
                            </div>

                            <div class="md:col-span-2">
                                <label for="shipping_address_line1" class="block text-sm font-medium text-white mb-2">Address Line 1</label>
                                <input type="text" id="shipping_address_line1" name="shipping_address_line1" value="{{ old('shipping_address_line1') }}" class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white placeholder-sky-200 focus:ring-2 focus:ring-sky-300 focus:border-sky-300 transition-all" required />
                            </div>

                            <div class="md:col-span-2">
                                <label for="shipping_address_line2" class="block text-sm font-medium text-white mb-2">Address Line 2 (optional)</label>
                                <input type="text" id="shipping_address_line2" name="shipping_address_line2" value="{{ old('shipping_address_line2') }}" class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white placeholder-sky-200 focus:ring-2 focus:ring-sky-300 focus:border-sky-300 transition-all" />
                            </div>

                            <div>
                                <label for="shipping_city" class="block text-sm font-medium text-white mb-2">City/Municipality</label>
                                <select id="shipping_city" name="shipping_city" class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-300 focus:border-sky-300 transition-all" required>
                                    <option value="" class="bg-sky-100 text-gray-800">Select municipality</option>
                                </select>
                            </div>

                            <div>
                                <label for="shipping_state" class="block text-sm font-medium text-white mb-2">Province/State</label>
                                <select id="shipping_state" name="shipping_state" class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-300 focus:border-sky-300 transition-all" required>
                                    <option value="" class="bg-sky-100 text-gray-800">Select province</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province }}" class="bg-sky-100 text-gray-800" {{ old('shipping_state') === $province ? 'selected' : '' }}>{{ $province }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="shipping_postal_code" class="block text-sm font-medium text-white mb-2">Postal Code</label>
                                <input type="text" id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white placeholder-sky-200 focus:ring-2 focus:ring-sky-300 focus:border-sky-300 transition-all" required />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-white mb-2">Country</label>
                                <input type="text" value="Philippines" disabled class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white" />
                                <input type="hidden" id="shipping_country" name="shipping_country" value="Philippines" />
                            </div>
                        </div>

                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-white mb-2">Payment Method</label>
                            <select id="payment_method" name="payment_method" class="w-full bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-sky-300 focus:border-sky-300 transition-all" required>
                                <option value="" class="bg-sky-100 text-gray-800">Select payment method</option>
                                <option value="cod" class="bg-sky-100 text-gray-800">Cash on Delivery</option>
                                <option value="card" class="bg-sky-100 text-gray-800">Credit/Debit Card</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-sky-400 hover:bg-sky-500 text-white py-4 px-6 rounded-xl transition-all duration-300 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Place Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // location mapping passed from controller
    const locations = @json($locations);
    const provinceSelect = document.getElementById('shipping_state');
    const citySelect = document.getElementById('shipping_city');

    function addOption(select, name, selectedValue) {
        const icon = /City/.test(name) || /Capital/.test(name) ? '🏢 ' : '🌳 ';
        const opt = document.createElement('option');
        opt.value = name;
        opt.textContent = icon + name;
        opt.className = 'bg-sky-100 text-gray-800';
        if (name === selectedValue) opt.selected = true;
        select.appendChild(opt);
    }

    function updateCities() {
        const province = provinceSelect.value;
        const oldCity = "{{ old('shipping_city') }}";
        citySelect.innerHTML = '<option value="" class="bg-sky-100 text-gray-800">Select municipality</option>';
        if (locations[province]) {
            locations[province].forEach(name => addOption(citySelect, name, oldCity));
        }
    }

    provinceSelect.addEventListener('change', updateCities);
    document.addEventListener('DOMContentLoaded', updateCities);
</script>

@endsection