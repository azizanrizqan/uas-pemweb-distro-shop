@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Image Section -->
        <div class="space-y-4">
            <div class="aspect-square bg-gray-900 rounded-lg overflow-hidden relative group border border-gray-800">
                <div class="absolute inset-0 flex items-center justify-center text-gray-700 font-mono text-sm">
                    NO IMAGE AVAILABLE
                </div>
                @if(isset($product->image) && $product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="absolute inset-0 w-full h-full object-cover">
                @endif
                
                <!-- Quick badge -->
                <div class="absolute top-4 left-4 bg-neon text-black text-xs font-black px-3 py-1 uppercase tracking-wider">
                    New Arrival
                </div>
            </div>
        </div>

        <!-- Details Section -->
        <div class="flex flex-col justify-center">
            <div class="mb-6">
                <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter mb-2">{{ $product->name }}</h1>
                <p class="text-neon font-mono text-lg tracking-widest">{{ $product->sku ?? 'SKU-'.$product->id }}</p>
            </div>

            <div class="text-3xl font-bold text-white mb-8 border-b border-gray-800 pb-8">
                Rp {{ number_format($product->price,0,',','.') }}
            </div>

            <div class="prose prose-invert mb-10 text-gray-400 font-light leading-relaxed">
                <p>{{ $product->description ?? 'Description not available for this exclusive item. Limited stock.' }}</p>
            </div>

            <div class="flex gap-4 items-center">
                @if(!Auth::check() || (Auth::check() && Auth::user()->role !== 'admin'))
                <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ $product->image ? asset('storage/'.$product->image) : '' }}')" 
                        class="flex-1 bg-white text-black font-black uppercase tracking-widest py-4 hover:bg-neon transition transform hover:-translate-y-1 shadow-lg">
                    Add to Bag
                </button>
                @else
                <div class="flex-1 bg-gray-800 text-gray-500 font-bold uppercase tracking-widest py-4 text-center cursor-not-allowed border border-gray-700">
                    Admin View Only
                </div>
                @endif
                
                <button data-fav-id="{{ $product->id }}"
                        onclick="toggleFavorite({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ $product->image ? asset('storage/'.$product->image) : '' }}')" 
                        class="p-4 border border-gray-800 text-white hover:text-neon hover:border-neon transition transform hover:-translate-y-1 flex items-center justify-center">
                    <svg class="w-6 h-6 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>
            
            <div class="mt-8 flex items-center gap-4 text-xs text-gray-500 font-mono uppercase">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Ready Stock
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Fast Shipping
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
