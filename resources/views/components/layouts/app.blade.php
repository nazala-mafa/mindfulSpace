<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark bg-deep-base text-gray-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MindfulSpace') }}</title>
    <!-- Use Outfit Font for a luxurious feel -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen flex selection:bg-ocean-500 selection:text-white relative overflow-x-hidden">

    <!-- Deep Ocean Animated Background Mesh -->
    <div class="fixed inset-0 z-[-1] bg-deep-base overflow-hidden pointer-events-none">
        <!-- Center Glow -->
        <div class="absolute top-1/4 left-1/4 w-[30rem] h-[30rem] bg-ocean-500/15 rounded-full filter blur-[100px] animate-blob"></div>
        <!-- Right Glow -->
        <div class="absolute top-1/3 right-1/4 w-[25rem] h-[25rem] bg-indigo-500/10 rounded-full filter blur-[100px] animate-blob animation-delay-2000"></div>
        <!-- Bottom Glow -->
        <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-teal-500/15 rounded-full filter blur-[100px] animate-blob animation-delay-4000"></div>
    </div>

    <!-- Glassmorphism Sidebar -->
    <aside class="w-64 bg-deep-surface/40 backdrop-blur-2xl border-r border-white/5 hidden md:flex flex-col fixed inset-y-0 left-0 z-50 no-print">
        <div class="h-16 flex items-center px-6 border-b border-white/5 shadow-sm">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-ocean-300 to-ocean-500 flex items-center justify-center mr-3 shadow-[0_0_15px_rgba(20,184,166,0.3)] hover:scale-105 transition-transform cursor-pointer">
                <svg class="w-5 h-5 text-deep-base" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <h1 class="font-semibold text-xl tracking-tight text-white">Mindful<span class="text-ocean-400 font-bold">Space</span></h1>
        </div>
        
        <nav class="flex-1 p-5 flex flex-col gap-1.5 overflow-y-auto">
            <p class="px-3 text-[10px] font-bold text-gray-400/60 uppercase tracking-[0.2em] mb-2 mt-2">Daily Focus</p>
            <a href="/dashboard" class="group flex items-center gap-3 px-3 py-3 rounded-xl transition-all duration-300 {{ request()->is('dashboard*') || request()->is('/') ? 'bg-ocean-500/10 text-ocean-300 shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)] border border-ocean-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 transition-transform {{ request()->is('dashboard*') ? 'scale-110 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]' : 'group-hover:scale-110' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span class="font-medium text-[15px]">Dashboard</span>
            </a>
            <a href="/journal" class="group flex items-center gap-3 px-3 py-3 rounded-xl transition-all duration-300 {{ request()->is('journal*') ? 'bg-ocean-500/10 text-ocean-300 shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)] border border-ocean-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 transition-transform {{ request()->is('journal*') ? 'scale-110 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]' : 'group-hover:scale-110' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span class="font-medium text-[15px]">Sanctuary Journal</span>
            </a>
            
            <p class="px-3 text-[10px] font-bold text-gray-400/60 uppercase tracking-[0.2em] mb-2 mt-6">Clinical Tools</p>
            <a href="/assessments" class="group flex items-center gap-3 px-3 py-3 rounded-xl transition-all duration-300 {{ request()->is('assessments*') ? 'bg-ocean-500/10 text-ocean-300 shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)] border border-ocean-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 transition-transform {{ request()->is('assessments*') ? 'scale-110 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]' : 'group-hover:scale-110' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span class="font-medium text-[15px]">Self-Assessments</span>
            </a>
            <a href="/analytics" class="group flex items-center gap-3 px-3 py-3 rounded-xl transition-all duration-300 {{ request()->is('analytics*') ? 'bg-ocean-500/10 text-ocean-300 shadow-[inset_0_1px_1px_rgba(255,255,255,0.05)] border border-ocean-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 transition-transform {{ request()->is('analytics*') ? 'scale-110 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]' : 'group-hover:scale-110' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span class="font-medium text-[15px]">Data & Analytics</span>
            </a>
        </nav>
        
        <div class="p-5 border-t border-white/5 bg-deep-base/30 relative overflow-hidden group">
            <div class="absolute inset-0 bg-red-500/5 group-hover:bg-red-500/10 transition-colors"></div>
            <a href="mailto:{{ config('mail.from.address') }}" class="relative flex items-center justify-center gap-2 px-4 py-3 bg-red-500/10 text-red-500 rounded-xl border border-red-500/20 transition-all font-semibold shadow-[0_0_15px_rgba(239,68,68,0.05)] hover:shadow-[0_0_20px_rgba(239,68,68,0.2)] hover:text-red-400">
                <svg class="w-5 h-5 opacity-90 group-hover:animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Crisis Support
            </a>
            
            <form action="{{ route('logout') }}" method="POST" class="mt-3 relative">
                @csrf
                <button type="submit" class="w-full relative flex items-center justify-center gap-2 px-4 py-3 text-gray-400 hover:text-white hover:bg-white/5 rounded-xl transition-all border border-transparent hover:border-white/5 font-medium group/logout">
                    <svg class="w-4 h-4 transition-transform group-hover/logout:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 md:pl-64 z-10 w-full">
        <!-- Mobile Header (Glass) -->
        <header class="md:hidden h-16 bg-deep-surface/60 backdrop-blur-xl border-b border-white/5 flex items-center justify-between px-4 sticky top-0 z-40 no-print">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-ocean-300 to-ocean-500 flex items-center justify-center shadow-[0_0_10px_rgba(20,184,166,0.3)]">
                   <svg class="w-4 h-4 text-deep-base" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                   </svg>
               </div>
                <h1 class="font-semibold text-lg text-white tracking-tight">Mindful<span class="text-ocean-400 font-bold">Space</span></h1>
            </div>
            <button class="p-2 text-gray-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-4 md:p-8 lg:p-12 max-w-7xl mx-auto w-full relative">
            {{ $slot }}
        </main>
    </div>

</body>
</html>
