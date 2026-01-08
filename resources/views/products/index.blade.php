@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative bg-darkbg overflow-hidden -mt-8 mb-12">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1523398002811-999ca8dec234?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-30 grayscale mix-blend-luminosity"></div>
    <div class="relative max-w-screen-xl mx-auto px-4 py-32 sm:py-48 flex flex-col items-center text-center z-10">
        <h1 class="text-6xl md:text-9xl font-black text-white uppercase tracking-tighter mb-4 drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)]">
            Street<span class="text-transparent bg-clip-text bg-gradient-to-r from-neon to-white">Soul</span>
        </h1>
        <p class="text-gray-300 text-lg md:text-2xl max-w-3xl mb-10 font-light tracking-wide">
            Defined by the streets. Worn by the bold. <br class="hidden md:block"> Limited drops for the urban aesthetic.
        </p>
        <a href="#catalog" class="px-10 py-4 bg-neon text-black font-black uppercase tracking-widest text-sm hover:bg-white hover:scale-105 transition transform shadow-[0_0_20px_rgba(204,255,0,0.4)]">
            Explore Collection
        </a>
    </div>
</div>

<!-- Catalog -->
<div id="catalog" class="max-w-screen-xl mx-auto px-4 mb-20">
    <div class="flex items-end justify-between mb-10 border-b border-gray-800 pb-4">
        <h2 class="text-3xl md:text-4xl font-black text-white uppercase italic tracking-wider">New Drops <span class="text-neon">/</span></h2>
        <span class="text-gray-500 text-sm font-mono tracking-widest">{{ $products->count() }} ITEMS</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @foreach($products as $p)
      <div class="group relative bg-cardbg border border-gray-800 hover:border-neon transition duration-500 overflow-hidden">
        
        <!-- Image Container -->
        <div class="aspect-[4/5] bg-gray-900 w-full overflow-hidden relative">
            <div class="absolute inset-0 flex items-center justify-center text-gray-700 font-mono text-xs z-0">
                 NO IMAGE
            </div>
            <!-- Dynamic Image Handling (Assuming 'image' field exists, otherwise placeholder) -->
            @if(isset($p->image) && $p->image)
                <img src="{{ asset('storage/'.$p->image) }}" class="absolute inset-0 w-full h-full object-cover z-10 transition duration-700 group-hover:scale-110 grayscale group-hover:grayscale-0">
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-gray-800 to-black z-10 opacity-50"></div>
            @endif

            <!-- Quick Action Overlay -->
            <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition duration-300 z-20 bg-gradient-to-t from-black to-transparent pt-12">
                @if(!Auth::check() || (Auth::check() && Auth::user()->role !== 'admin'))
                <button onclick="addToCart({{ $p->id }}, '{{ $p->name }}', {{ $p->price }}, '{{ $p->image ? asset('storage/'.$p->image) : '' }}')" 
                        class="w-full py-3 bg-white text-black font-black uppercase text-xs tracking-widest hover:bg-neon transition shadow-lg">
                    Add to Cart
                </button>
                @endif
            </div>
        </div>

        <!-- Info -->
        <div class="p-5">
            <div class="flex justify-between items-start mb-2">
                <h3 class="font-bold text-white text-lg leading-tight uppercase group-hover:text-neon transition line-clamp-2">{{ $p->name }}</h3>
                <span class="text-gray-500 text-xs font-mono ml-2 whitespace-nowrap">{{ $p->sku ?? 'N/A' }}</span>
            </div>
            
            <div class="flex items-center justify-between mt-4 border-t border-gray-800 pt-3">
                <span class="text-xl font-black text-white">Rp {{ number_format($p->price,0,',','.') }}</span>
                <a href="{{ route('product.show',$p->id) }}" class="text-gray-500 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
      </div>
    @endforeach
    </div>

    <div class="mt-16 text-center">
        <!-- Pagination - Assuming Laravel pagination -->
        @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $products->links() }}
        @endif
    </div>
</div>
@endsection
