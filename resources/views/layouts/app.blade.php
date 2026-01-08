<!doctype html>
<html lang="en" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Distro Shop - Urban Style</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['Outfit', 'sans-serif'],
          },
          colors: {
            neon: '#ccff00',
            darkbg: '#0f0f0f',
            cardbg: '#1a1a1a',
          }
        }
      }
    }
  </script>
  <!-- MIDTRANS (Sandbox URL default, change to app.midtrans.com for prod) -->
  <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
  <style>
      body {
          background-color: #0f0f0f;
          color: #ffffff;
      }
  </style>
</head>
<body class="bg-darkbg text-white font-sans antialiased">
  <!-- Navbar -->
  <nav class="fixed w-full z-50 top-0 start-0 border-b border-gray-800 bg-black/80 backdrop-blur-md">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
      <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse group">
        <span class="self-center text-3xl font-black whitespace-nowrap text-white tracking-widest uppercase italic transform group-hover:-skew-x-12 transition duration-300">Distro<span class="text-neon">.</span></span>
      </a>
      <div class="flex items-center gap-6 md:order-2">
         <a href="/cart" class="relative text-gray-300 hover:text-neon transition group">
            <svg class="w-6 h-6 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <span id="cart-count" class="absolute -top-1 -right-2 w-4 h-4 bg-neon text-black text-[10px] font-bold rounded-full flex items-center justify-center">0</span>
         </a>
         @guest
            <div class="flex items-center gap-4">
                <a href="/login" class="text-sm font-bold text-gray-400 hover:text-white transition tracking-wide">LOGIN</a>
                <a href="/register" class="px-5 py-2 text-sm font-black text-black bg-neon rounded-sm hover:bg-white hover:scale-105 transition transform shadow-[0_0_15px_rgba(204,255,0,0.3)]">JOIN US</a>
            </div>
         @endguest
         @auth
            <div class="flex items-center gap-4">
                <a href="{{ route('orders.index') }}" class="text-sm font-bold text-gray-400 hover:text-white transition uppercase tracking-wide">History</a>
                <span class="text-sm font-bold text-gray-400">Yo, {{ Auth::user()->name }}</span>
                <form method="POST" action="/logout">
                @csrf
                <button class="text-sm font-bold text-red-500 hover:text-red-400 transition uppercase tracking-wide">Logout</button>
                </form>
            </div>
         @endauth
      </div>
    </div>
  </nav>

  <div class="pt-24 min-h-screen">
    @if(!request()->routeIs('home'))
    <div class="max-w-screen-xl mx-auto px-4 mb-6">
        <button onclick="history.back()" class="flex items-center gap-2 text-gray-500 hover:text-white transition font-bold uppercase text-xs tracking-widest group">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back
        </button>
    </div>
    @endif
    @yield('content')
  </div>

  <footer class="bg-black py-12 border-t border-gray-800 mt-20">
    <div class="max-w-screen-xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-black italic tracking-widest text-white mb-4">DISTRO<span class="text-neon">.</span></h2>
        <p class="text-gray-500 text-sm mb-6">Streetwear redefined. Local pride, global style.</p>
        <p class="text-gray-600 text-xs">&copy; {{ date('Y') }} Distro Shop. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Global Cart Logic
    function addToCart(id, name, price, image) {
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        let existing = cart.find(i => i.id === id);
        
        if(existing) {
            existing.qty++;
        } else {
            cart.push({ id, name, price, image, qty: 1 });
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartBadge();
        
        // Optional: Show Toast
        alert('Added to bag: ' + name);
    }

    function updateCartBadge() {
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        let count = cart.reduce((acc, item) => acc + item.qty, 0);
        let badge = document.getElementById('cart-count');
        if(badge) badge.innerText = count;
    }

    // Init
    document.addEventListener('DOMContentLoaded', () => {
        updateCartBadge();
    });
  </script>
</body>
</html>
