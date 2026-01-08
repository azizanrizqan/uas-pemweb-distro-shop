@extends('layouts.app')

@section('title','Daftar Produk')

@section('content')
<div class="row">
  @foreach($products as $p)
    <div class="col-md-3 mb-3">
      <div class="card">
        @if($p->image)
          <img src="{{ asset('storage/'.$p->image) }}" class="card-img-top" style="height:180px;object-fit:cover">
        @else
          <div style="height:180px;background:#eee;display:flex;align-items:center;justify-content:center">No Image</div>
        @endif
        <div class="card-body">
          <h5 class="card-title">{{ $p->name }}</h5>
          <p class="card-text">Rp {{ number_format($p->price,0,',','.') }}</p>
          <a href="{{ route('product.show',$p) }}" class="btn btn-primary">Detail</a>
          <button class="btn btn-success btn-add-cart" data-product='@json(["id"=>$p->id,"name"=>$p->name,"price"=>$p->price])'>Tambah Keranjang</button>
        </div>
      </div>
    </div>
  @endforeach
</div>

<div class="mt-4">
  {{ $products->links() }}
</div>
@endsection

@push('scripts')
<script>
  // simple cart stored in localStorage
  function getCart(){
    return JSON.parse(localStorage.getItem('distro_cart') || '[]');
  }
  function saveCart(c){ localStorage.setItem('distro_cart', JSON.stringify(c)); updateCount(); }
  function updateCount(){
    const c=getCart();
    let total=0;
    c.forEach(i=> total += parseInt(i.quantity));
    document.getElementById('cart-count').innerText = total;
  }
  document.addEventListener('DOMContentLoaded', ()=> {
    updateCount();
    document.querySelectorAll('.btn-add-cart').forEach(btn=>{
      btn.addEventListener('click', e=>{
        const prod = JSON.parse(btn.getAttribute('data-product'));
        const cart = getCart();
        const idx = cart.findIndex(x=>x.product_id==prod.id);
        if(idx >= 0){
          cart[idx].quantity = cart[idx].quantity + 1;
        } else {
          cart.push({product_id: prod.id, name: prod.name, price: prod.price, quantity:1});
        }
        saveCart(cart);
        alert('Produk ditambahkan ke keranjang');
      });
    });
  });
</script>
@endpush
