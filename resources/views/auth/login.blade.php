@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[60vh] px-4">
    <div class="w-full max-w-md bg-cardbg p-8 border border-gray-800 shadow-2xl relative overflow-hidden group">
        <div class="absolute top-0 left-0 w-full h-1 bg-neon transform -translate-x-full group-hover:translate-x-0 transition duration-700 ease-in-out"></div>
        
        <h2 class="text-3xl font-black text-white text-center mb-2 uppercase tracking-tighter">Welcome Back</h2>
        <p class="text-gray-500 text-center text-sm mb-8 font-mono">Sign in to access your exclusives.</p>

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Email Address</label>
                <input type="email" name="email"
                       class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition"
                       placeholder="you@example.com" required autofocus>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Password</label>
                <input type="password" name="password"
                       class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition"
                       placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-full py-4 bg-white text-black font-black uppercase tracking-widest hover:bg-neon hover:scale-[1.02] transition transform shadow-lg">
                Login
            </button>
        </form>
    </div>
</div>
@endsection
