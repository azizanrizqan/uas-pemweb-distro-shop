@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-black text-white uppercase italic tracking-wider">Dashboard<span class="text-neon">.</span></h2>
    <p class="text-gray-500 font-mono text-sm">Welcome back, Admin.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Card 1 -->
    <div class="bg-cardbg p-6 border border-gray-800 hover:border-neon transition group rounded-lg">
        <div class="flex justify-between items-start mb-4">
            <h3 class="text-gray-400 font-bold uppercase text-xs tracking-widest">Total Products</h3>
            <div class="p-2 bg-gray-900 rounded text-neon group-hover:bg-neon group-hover:text-black transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>
        <p class="text-4xl font-black text-white">{{ $productCount ?? 0 }}</p>
    </div>

    <!-- Card 2 -->
    <div class="bg-cardbg p-6 border border-gray-800 hover:border-neon transition group rounded-lg">
        <div class="flex justify-between items-start mb-4">
            <h3 class="text-gray-400 font-bold uppercase text-xs tracking-widest">Total Orders</h3>
            <div class="p-2 bg-gray-900 rounded text-neon group-hover:bg-neon group-hover:text-black transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
        </div>
        <p class="text-4xl font-black text-white">{{ $orderCount ?? 0 }}</p>
    </div>

    <!-- Card 3 -->
    <div class="bg-cardbg p-6 border border-gray-800 hover:border-neon transition group rounded-lg">
        <div class="flex justify-between items-start mb-4">
            <h3 class="text-gray-400 font-bold uppercase text-xs tracking-widest">Total Revenue</h3>
            <div class="p-2 bg-gray-900 rounded text-neon group-hover:bg-neon group-hover:text-black transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <p class="text-4xl font-black text-white">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</p>
    </div>
</div>
@endsection
