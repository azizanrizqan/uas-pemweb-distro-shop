@extends('layouts.app')

@section('content')
<h2>Order #{{ $order->id }}</h2>

<p>Nama: {{ $order->customer_name }}</p>
<p>Alamat: {{ $order->customer_address }}</p>
<p>Status: {{ $order->status }}</p>

<hr>

<h4>Detail Produk</h4>
@foreach($order->items as $item)
  <div>
    {{ $item->product->name }} - {{ $item->quantity }} x Rp {{ number_format($item->price,0,',','.') }}
  </div>
@endforeach

<hr>
<h3>Total: Rp {{ number_format($order->total,0,',','.') }}</h3>
@endsection
    