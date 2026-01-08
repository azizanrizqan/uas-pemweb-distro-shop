@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-black text-white uppercase tracking-tighter mb-12">Your <span class="text-neon">Bag</span></h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <!-- Cart Items List -->
        <div class="lg:col-span-2">
            <div id="cart-empty" class="hidden text-center py-20 bg-cardbg rounded border border-gray-800">
                <p class="text-gray-500 mb-4">Your bag is empty.</p>
                <a href="/" class="text-neon font-bold uppercase underline hover:text-white">Start Shopping</a>
            </div>

            <div id="cart-items" class="space-y-4">
                <!-- Items will be injected here via JS -->
            </div>
        </div>

        <!-- Checkout Section -->
        <div class="bg-cardbg p-8 border border-gray-800 h-fit sticky top-24">
            <h2 class="text-xl font-bold text-white mb-6 uppercase tracking-wider">Summary</h2>
            
            <div class="flex justify-between mb-4 text-gray-400">
                <span>Subtotal</span>
                <span id="subtotal" class="text-white">Rp 0</span>
            </div>
            <div class="flex justify-between mb-6 text-gray-400">
                <span>Shipping</span>
                <span class="text-neon">Free</span>
            </div>
            <div class="border-t border-gray-800 pt-4 flex justify-between mb-8">
                <span class="text-xl font-bold text-white">Total</span>
                <span id="total" class="text-2xl font-black text-neon">Rp 0</span>
            </div>

            @guest
                <div class="bg-gray-900/50 p-4 border border-red-900/30 rounded text-center">
                    <p class="text-gray-400 text-sm mb-3">Please login to checkout</p>
                    <a href="/login" class="block w-full py-3 bg-white text-black font-bold uppercase hover:bg-gray-200 transition">Login</a>
                </div>
            @endguest

            @auth
            <form id="checkout-form" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Full Name</label>
                    <input type="text" id="name" class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon transition" placeholder="Enter your name" required value="{{ Auth::user()->name }}">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Shipping Address</label>
                    <textarea id="address" class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon transition h-24" placeholder="Enter complete address" required></textarea>
                </div>
                <button type="submit" class="w-full py-4 bg-neon text-black font-black uppercase tracking-widest hover:bg-white transition shadow-lg mt-4">
                    Checkout Now
                </button>
            </form>
            @endauth
        </div>
    </div>
</div>

@endsection
