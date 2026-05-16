@props(['book'])

<div class="glass-card rounded-3xl overflow-hidden transition-all duration-300 hover:-translate-y-2 group relative">

    <!-- Book Cover -->
    <div class="h-72 relative overflow-hidden bg-gradient-to-br from-gray-50 to-white">
        @if($book->cover_image)
            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <svg class="h-24 w-24 text-gray-400 mx-auto mt-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
        @endif
        
        <!-- Overlay Gradient for Info -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex flex-col justify-end p-6">
            <h3 class="font-bold text-white text-lg mb-1 truncate leading-tight">{{ $book->title }}</h3>
            <p class="text-skyblue-100 text-sm mb-3 line-clamp-2">{{ $book->author }}</p>
        </div>
    </div>

    <!-- Slim Action Buttons -->
    <div class="p-5 bg-white/10">
        <div class="flex gap-2">
            <a href="{{ route('books.show', $book) }}" class="flex-1 text-center glass-button py-2.5 text-xs leading-tight">
                View Details
            </a>
            @auth
                <form action="{{ route('cart.add', $book) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full glass-button bg-skyblue-500/90 hover:bg-skyblue-600/90 text-white py-2.5 text-xs leading-tight shadow-md">
                        Add Cart
                    </button>
                </form>
            @endauth
        </div>
        <p class="text-slate-800 font-bold text-base text-center mt-3">${{ number_format($book->price, 2) }}</p>
    </div>
</div>
