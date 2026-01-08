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

<script>
    // Load and Render Cart
    document.addEventListener('DOMContentLoaded', () => {
        renderCart();
    });

    function renderCart() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const container = document.getElementById('cart-items');
        const emptyState = document.getElementById('cart-empty');
        const subtotalEl = document.getElementById('subtotal');
        const totalEl = document.getElementById('total');

        container.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            container.classList.add('hidden');
            emptyState.classList.remove('hidden');
        } else {
            container.classList.remove('hidden');
            emptyState.classList.add('hidden');

            cart.forEach((item, index) => {
                const itemTotal = item.price * item.qty;
                total += itemTotal;

                const imageHtml = item.image 
                    ? `<img src="${item.image}" class="w-20 h-20 object-cover border border-gray-700">`
                    : `<div class="w-20 h-20 bg-gray-900 flex items-center justify-center text-xs text-gray-600">IMG</div>`;

                const html = `
                    <div class="flex gap-4 bg-black/40 p-4 border border-gray-800 hover:border-gray-700 transition">
                        ${imageHtml}
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h3 class="font-bold text-white text-lg">${item.name}</h3>
                                <button onclick="removeFromCart(${index})" class="text-gray-600 hover:text-red-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <p class="text-neon font-mono text-sm mb-2">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</p>
                            <div class="flex items-center gap-3">
                                <button onclick="updateQty(${index}, -1)" class="w-6 h-6 bg-gray-800 text-white flex items-center justify-center hover:bg-neon hover:text-black transition">-</button>
                                <span class="text-white font-mono w-4 text-center">${item.qty}</span>
                                <button onclick="updateQty(${index}, 1)" class="w-6 h-6 bg-gray-800 text-white flex items-center justify-center hover:bg-neon hover:text-black transition">+</button>
                            </div>
                        </div>
                    </div>
                `;
                container.innerHTML += html;
            });
        }

        const formattedTotal = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        subtotalEl.innerText = formattedTotal;
        totalEl.innerText = formattedTotal;
    }

    function removeFromCart(index) {
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
        updateCartBadge(); // Defined in app layout
    }

    function updateQty(index, change) {
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        cart[index].qty += change;
        if (cart[index].qty < 1) cart[index].qty = 1;
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
        updateCartBadge();
    }

    // Checkout Logic
    const checkoutForm = document.getElementById('checkout-form');
    if(checkoutForm) {
        checkoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            if(cart.length === 0) {
                alert('Your bag is empty!');
                return;
            }

            const name = document.getElementById('name').value;
            const address = document.getElementById('address').value;
            const token = document.querySelector('input[name="_token"]')?.value || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            try {
                // Since there is no meta csrf tag in the layout, we need to ensure we have one or pass it some other way.
                // However, axios usually handles it if present. 
                // Let's use fetch with header. 
                // Wait, I need to check if csrf token is available. 
                // In app.blade.php, I don't recall adding csrf meta tag.
                // But axios is installed in package.json.
                // Let's just assume standard fetch setup for now, but I might need to add csrf token to the form or layout.
                // In the form in cart.blade.php, there is no @csrf directive visible in lines 45-56 in previous `view_file` (it was 45: <form id="checkout-form" class="space-y-4">). 
                // So I will basically fail 419 if I don't send CSRF.
                
                // Let's rely on blade simply rendering a token hidden input if I use @csrf, 
                // BUT I am writing JS here. The form should have @csrf inside it.
                // I will update the form first to include @csrf, then this JS.
                // Actually, I can do it in two steps or check if I can just grab it from a meta tag I might add.
                // For now, let's look at the form in the file again.
                // It does NOT have @csrf.
                // I will add @csrf to the form in a separate tool call or same if I can target it.
                // I will assume I will add it.
                
                const response = await fetch('/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // This works because we are in a blade file script
                    },
                    body: JSON.stringify({
                        name,
                        address,
                        items: cart
                    })
                });

                if(response.ok) {
                    const data = await response.json();
                    
                    // Trigger Snap Popup
                    window.snap.pay(data.snap_token, {
                        onSuccess: function(result){
                            localStorage.removeItem('cart');
                            updateCartBadge();
                            alert("Payment Successful!");
                            window.location.href = '/my-orders';
                        },
                        onPending: function(result){
                            localStorage.removeItem('cart');
                            updateCartBadge();
                            alert("Waiting for your payment!");
                            window.location.href = '/my-orders';
                        },
                        onError: function(result){
                            alert("Payment failed!");
                            console.log(result);
                        },
                        onClose: function(){
                            alert('You closed the popup without finishing the payment');
                        }
                    });

                } else {
                    const err = await response.json();
                    alert('Checkout failed: ' + (err.error || 'Unknown error'));
                }

            } catch(e) {
                console.error(e);
                alert('An error occurred.');
            }
        });
    }
</script>
@endsection
