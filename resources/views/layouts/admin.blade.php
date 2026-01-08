<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <title>Admin - @yield('title','Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
    <style>
        body { background-color: #0f0f0f; color: #ffffff; }
        .sidebar-link.active { background-color: #ccff00; color: #000; font-weight: 800; }
    </style>
</head>
<body class="bg-darkbg text-white font-sans antialiased flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-cardbg border-r border-gray-800 flex flex-col hidden md:flex">
        <div class="h-20 flex items-center px-8 border-b border-gray-800">
            <h1 class="text-2xl font-black italic text-white tracking-widest uppercase">VORTEX<span class="text-neon">.</span></h1>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('admin.dashboard') }}" 
               class="sidebar-link block px-4 py-3 rounded text-sm uppercase tracking-wider hover:bg-gray-800 transition {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-gray-400' }}">
               Dashboard
            </a>
            
            <a href="{{ route('admin.products.index') }}" 
               class="sidebar-link block px-4 py-3 rounded text-sm uppercase tracking-wider hover:bg-gray-800 transition {{ request()->routeIs('admin.products.*') ? 'active' : 'text-gray-400' }}">
               Products
            </a>
            
            <a href="{{ route('admin.orders.index') }}" 
               class="sidebar-link block px-4 py-3 rounded text-sm uppercase tracking-wider hover:bg-gray-800 transition {{ request()->routeIs('admin.orders.*') ? 'active' : 'text-gray-400' }}">
               Orders
            </a>
        </nav>

        <div class="p-4 border-t border-gray-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full py-3 border border-red-900 text-red-500 hover:bg-red-900/20 rounded font-bold uppercase text-xs tracking-widest transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENT WRAPPER -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <!-- MOBILE HEADER -->
        <header class="md:hidden h-16 bg-cardbg border-b border-gray-800 flex items-center justify-between px-4">
             <h1 class="text-xl font-black italic text-white">Distro<span class="text-neon">.</span></h1>
             <button onclick="document.querySelector('aside').classList.toggle('hidden'); document.querySelector('aside').classList.toggle('absolute'); document.querySelector('aside').classList.toggle('z-50'); document.querySelector('aside').classList.toggle('h-full');" class="text-gray-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
             </button>
        </header>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-y-auto p-6 md:p-10 scrollbar-hide">
            @if(!request()->routeIs('admin.dashboard'))
            <div class="mb-6">
                <button onclick="history.back()" class="flex items-center gap-2 text-gray-500 hover:text-white transition font-bold uppercase text-xs tracking-widest group">
                    <svg class="w-5 h-5 group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Back
                </button>
            </div>
            @endif
            @yield('content')
        </main>
    </div>

</body>
</html>
