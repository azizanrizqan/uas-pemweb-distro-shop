@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-black text-white uppercase italic tracking-wider">Transactions<span class="text-neon">.</span></h2>
</div>

<div class="bg-cardbg border border-gray-800 rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-gray-400">
            <thead class="bg-black text-white uppercase font-bold text-xs tracking-wider">
                <tr>
                    <th class="p-4">Date</th>
                    <th class="p-4">Order Code</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Address</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($orders as $o)
                <tr class="hover:bg-gray-900 transition flex-nowrap">
                    <td class="p-4 font-mono text-xs whitespace-nowrap">{{ $o->created_at->format('d M Y') }}</td>
                    <td class="p-4 font-mono text-xs text-neon font-bold uppercase">{{ $o->code }}</td>
                    <td class="p-4 text-white font-bold">
                        {{ $o->customer_name }}
                    </td>
                    <td class="p-4 text-gray-500 text-xs w-64 truncate" title="{{ $o->customer_address }}">
                        {{ $o->customer_address }}
                    </td>
                    <td class="p-4 whitespace-nowrap">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td class="p-4">
                        <form action="{{ route('admin.orders.update', $o->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status" onchange="this.form.submit()" 
                                    class="bg-black text-xs font-bold uppercase border border-gray-700 rounded p-1 focus:outline-none focus:border-neon 
                                    {{ $o->status == 'pending' ? 'text-yellow-500' : '' }}
                                    {{ $o->status == 'success' ? 'text-green-500' : '' }}
                                    {{ $o->status == 'failed' ? 'text-red-500' : '' }}">
                                <option value="pending" {{ $o->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="success" {{ $o->status == 'success' ? 'selected' : '' }}>Success</option>
                                <option value="failed" {{ $o->status == 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($orders->isEmpty())
        <div class="p-8 text-center text-gray-500 font-mono text-sm">No transactions yet.</div>
    @endif
</div>
@endsection
