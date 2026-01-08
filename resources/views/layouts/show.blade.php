@extends('layouts.app')
@section('title',$product->name)
@section('content')
<div class="row">
  <div class="col-md-6">
    @if($product->image)
      <img src="{{ asset('storage/'.$product->image) }}" class="img-fluid">
    @else
      <div style="height:300px;background:#eee;display:flex;align-items:center;justify-content:center">No Image</div>
    @endif
  </div>
  <div class="col-md-6">
    <h2>{{ $product->name }}</h2>
    <p>{{ $product->description }}</p>
    <h4>Rp {{ number_format($product->price,0,',','.') }}</h4>
    <p>Stok: {{ $product->stock }}</p>
    <button class="btn btn-success" id="add-to-cart">Tambah Keranjang</button>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('add-to-cart').addEventListener('click', function(){
  const prod = {product_id: {{ $product->id }}, name: "{{ addslashes($product->name) }}", price: {{ $product->price }}, quantity: 1};
  const cart = JSON.parse(localStorage.getItem('distro_cart') || '[]');
  const idx = cart.findIndex(x=>x.product_id==prod.product_id);
  if(idx>=0) cart[idx].quantity += 1; else cart.push(prod);
  localStorage.setItem('distro_cart', JSON.stringify(cart));
  alert('Ditambahkan ke keranjang');
  // update count in nav if present
  if(document.getElementById('cart-count')){
    let total = cart.reduce((s,i)=> s + parseInt(i.quantity), 0);
    document.getElementById('cart-count').innerText = total;
  }
});
</script>
@endpush
