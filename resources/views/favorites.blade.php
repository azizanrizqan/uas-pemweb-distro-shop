@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-12">
    <div class="flex items-end justify-between mb-12 border-b border-gray-800 pb-4">
        <h1 class="text-4xl font-black text-white uppercase tracking-tighter">Your <span class="text-neon">Favorites</span></h1>
        <span id="fav-count-text" class="text-gray-500 text-sm font-mono tracking-widest">0 ITEMS</span>
    </div>

    <div id="fav-empty" class="hidden text-center py-20 bg-cardbg rounded border border-gray-800">
        <div class="mb-6 flex justify-center">
            <svg class="w-16 h-16 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </div>
        <p class="text-gray-500 mb-4">No favorites yet. Add some items you love!</p>
        <a href="/" class="text-neon font-bold uppercase underline hover:text-white">Back to Shop</a>
    </div>

    <div id="fav-items" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Favorites will be injected here via JS -->
    </div>
</div>
@endsection
