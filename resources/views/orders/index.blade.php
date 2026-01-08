@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-black text-white uppercase tracking-tighter mb-8 bg-clip-text text-transparent bg-gradient-to-r from-neon to-white w-fit">
        Transaction <span class="text-white">History</span>
    </h1>

    <div class="bg-cardbg border border-gray-800 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-gray-400">
                <thead class="bg-black text-white uppercase font-bold text-xs tracking-wider">
                    <tr>
                        <th class="p-4">Date</th>
                        <th class="p-4">Code</th>
                        <th class="p-4">Items</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($orders as $o)
                    <tr class="hover:bg-gray-900 transition group">
                        <td class="p-4 font-mono text-xs">{{ $o->created_at->format('d M Y') }}</td>
                        <td class="p-4 font-mono text-xs text-neon font-bold uppercase">{{ $o->code }}</td>
                        <td class="p-4 text-sm text-white">
                            {{ $o->items->count() }} items 
                            <span class="text-gray-600 text-xs">({{ $o->items->first()->product->name ?? 'Product' }}...)</span>
                        </td>
                        <td class="p-4 font-bold text-white">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded text-[10px] font-black uppercase tracking-widest border border-opacity-20
                                {{ $o->status == 'success' ? 'bg-green-900 text-green-300 border-green-500' : '' }}
                                {{ $o->status == 'pending' ? 'bg-yellow-900 text-yellow-300 border-yellow-500' : '' }}
                                {{ $o->status == 'failed' ? 'bg-red-900 text-red-300 border-red-500' : '' }}">
                                {{ $o->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-500 font-mono">
                            No transactions found. <a href="/" class="text-neon underline">Shop now</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
