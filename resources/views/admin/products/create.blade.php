@extends('layouts.admin')

@section('title', 'Create Product')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-white transition text-xs font-bold uppercase tracking-widest mb-2 block">&larr; Back to Catalog</a>
        <h2 class="text-3xl font-black text-white uppercase italic tracking-wider">New Drop<span class="text-neon">.</span></h2>
    </div>

    <form method="post" action="{{ route('admin.products.store') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf

        <div class="space-y-2">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Product Name</label>
            <input type="text" name="name" class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition" placeholder="e.g. Oversized Tee Black" required>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Price (IDR)</label>
                <input type="number" name="price" class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition" placeholder="0" required>
            </div>
            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Stock</label>
                <input type="number" name="stock" class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition" placeholder="0" required>
            </div>
        </div>

        <div class="space-y-2">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Product Image</label>
            <input type="file" name="image" class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition">
        </div>

        <div class="space-y-2">
            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Description</label>
            <textarea name="description" rows="4" class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition" placeholder="Describe the item..."></textarea>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full py-4 bg-neon text-black font-black uppercase tracking-widest hover:bg-white transition shadow-lg">
                Launch Product
            </button>
        </div>
    </form>
</div>
@endsection
