<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark bg-deep-base text-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | MindfulSpace</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex items-center justify-center selection:bg-ocean-500 selection:text-white relative overflow-hidden p-6">

    <!-- Deep Ocean Animated Background Mesh -->
    <div class="fixed inset-0 z-[-1] bg-deep-base overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-[30rem] h-[30rem] bg-ocean-500/15 rounded-full filter blur-[100px] animate-blob"></div>
        <div class="absolute top-1/3 right-1/4 w-[25rem] h-[25rem] bg-indigo-500/10 rounded-full filter blur-[100px] animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-teal-500/15 rounded-full filter blur-[100px] animate-blob animation-delay-4000"></div>
    </div>

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="flex flex-col items-center mb-10">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-ocean-300 to-ocean-500 flex items-center justify-center mb-4 shadow-[0_0_30px_rgba(20,184,166,0.3)] hover:scale-105 transition-transform duration-500">
                <svg class="w-10 h-10 text-deep-base" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold tracking-tight text-white mb-2">Create Account</h1>
            <p class="text-gray-400 text-sm">Join the MindfulSpace community</p>
        </div>

        <!-- Register Card -->
        <div class="bg-deep-surface/40 backdrop-blur-2xl border border-white/10 rounded-3xl p-8 shadow-2xl relative overflow-hidden group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-ocean-400/0 via-ocean-400/40 to-ocean-400/0"></div>
            
            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        class="w-full bg-deep-base/50 border border-white/5 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-ocean-500/50 focus:border-ocean-500/50 transition-all @error('name') border-red-500/50 @enderror">
                    @error('name')
                        <p class="text-red-400 text-xs mt-1.5 px-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full bg-deep-base/50 border border-white/5 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-ocean-500/50 focus:border-ocean-500/50 transition-all @error('email') border-red-500/50 @enderror">
                    @error('email')
                        <p class="text-red-400 text-xs mt-1.5 px-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5">
                    <div>
                        <label for="password" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Password</label>
                        <input type="password" name="password" id="password" required
                            class="w-full bg-deep-base/50 border border-white/5 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-ocean-500/50 focus:border-ocean-500/50 transition-all @error('password') border-red-500/50 @enderror">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full bg-deep-base/50 border border-white/5 rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-ocean-500/50 focus:border-ocean-500/50 transition-all">
                    </div>
                </div>

                @error('password')
                    <p class="text-red-400 text-xs mt-0 px-1">{{ $message }}</p>
                @enderror

                <button type="submit" 
                    class="w-full bg-gradient-to-br from-ocean-400 to-ocean-600 hover:from-ocean-300 hover:to-ocean-500 text-deep-base font-bold py-3.5 rounded-xl shadow-[0_10px_20px_-5px_rgba(20,184,166,0.3)] hover:shadow-[0_15px_30px_-5px_rgba(20,184,166,0.4)] hover:-translate-y-0.5 transition-all duration-300 mt-2">
                    Start Your Journey
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-white/5 text-center">
                <p class="text-sm text-gray-400">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-ocean-400 font-semibold hover:text-ocean-300 transition-colors">Sign in here</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
