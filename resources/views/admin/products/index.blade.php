@extends('layouts.admin')

@section('title', 'Manage Products')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-black text-white uppercase italic tracking-wider">Products<span class="text-neon">.</span></h2>
    <a href="{{ route('admin.products.create') }}" class="px-6 py-3 bg-neon text-black font-black uppercase text-sm tracking-widest hover:bg-white transition transform hover:-translate-y-1 shadow-lg">
        + New Drop
    </a>
</div>

<div class="bg-cardbg border border-gray-800 rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-gray-400">
            <thead class="bg-black text-white uppercase font-bold text-xs tracking-wider">
                <tr>
                    <th class="p-4">SKU</th>
                    <th class="p-4">Image</th>
                    <th class="p-4">Product Name</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Stock</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($products as $p)
                <tr class="hover:bg-gray-900 transition">
                    <td class="p-4 font-mono text-xs text-neon">{{ $p->sku ?? 'N/A' }}</td>
                    <td class="p-4">
                        @if($p->image)
                            <img src="{{ asset('storage/'.$p->image) }}" class="w-12 h-12 object-cover rounded border border-gray-700">
                        @else
                            <div class="w-12 h-12 bg-gray-800 rounded flex items-center justify-center text-xs text-gray-500">No Img</div>
                        @endif
                    </td>
                    <td class="p-4 font-bold text-white">{{ $p->name }}</td>
                    <td class="p-4">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td class="p-4">
                        <span class="px-2 py-1 {{ $p->stock > 5 ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }} rounded text-xs font-bold uppercase">
                            {{ $p->stock }} Units
                        </span>
                    </td>
                    <td class="p-4 text-right space-x-2">
                        <a href="{{ route('admin.products.edit', $p->id) }}" class="text-gray-400 hover:text-white transition font-bold text-xs uppercase underline">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this drop?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-400 transition font-bold text-xs uppercase underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($products->isEmpty())
        <div class="p-8 text-center text-gray-500 font-mono text-sm">No products found. Start dropping new gear.</div>
    @endif
</div>
@endsection
