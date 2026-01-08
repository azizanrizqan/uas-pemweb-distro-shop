@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[60vh] px-4 py-12">
    <div class="w-full max-w-md bg-cardbg p-8 border border-gray-800 shadow-2xl relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-full h-1 bg-neon transform translate-x-full group-hover:translate-x-0 transition duration-700 ease-in-out"></div>
        
        <h2 class="text-3xl font-black text-white text-center mb-2 uppercase tracking-tighter">Join the <span class="text-neon">Movement</span></h2>
        <p class="text-gray-500 text-center text-sm mb-8 font-mono">Create an account to get exclusive drops.</p>

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Full Name</label>
                <input type="text" name="name"
                       class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition"
                       placeholder="Your Name" required autofocus>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Email Address</label>
                <input type="email" name="email"
                       class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition"
                       placeholder="you@example.com" required>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Password</label>
                <input type="password" name="password"
                       class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition"
                       placeholder="••••••••" required>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest">Confirm Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full bg-black border border-gray-800 text-white p-3 focus:outline-none focus:border-neon focus:ring-1 focus:ring-neon transition"
                       placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-full py-4 bg-neon text-black font-black uppercase tracking-widest hover:bg-white hover:scale-[1.02] transition transform shadow-lg mt-4">
                Register Now
            </button>

            <p class="text-center text-gray-500 text-xs mt-6">
                Already have an account? <a href="/login" class="text-white underline hover:text-neon">Login here</a>
            </p>
        </form>
    </div>
</div>
@endsection
