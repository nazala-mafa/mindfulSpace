<x-layouts.app>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 mt-4 z-10 relative">
        <div>
            <a href="{{ route('journal.index') }}" class="inline-flex items-center gap-2 text-ocean-400 hover:text-ocean-300 font-bold text-xs uppercase tracking-widest mb-4 group transition-colors">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Sanctuary Editor
            </a>
            <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">Journal Archive</h2>
            <p class="mt-4 text-ocean-100/70 text-lg md:text-xl font-light">Your private collection of past thoughts and reflections.</p>
        </div>
        
        <div class="relative w-full md:w-auto">
            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" placeholder="Search archive..." class="w-full md:w-80 bg-deep-surface/40 backdrop-blur-xl border border-white/10 rounded-2xl py-3 pl-12 pr-4 text-white placeholder:text-gray-500 focus:outline-none focus:border-ocean-500 focus:ring-1 focus:ring-ocean-500 transition-all font-light shadow-inner" />
        </div>
    </div>

    <!-- Masonry-style Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($entries as $entry)
        <!-- Entry Card -->
        <a href="{{ route('journal.index') }}" class="block p-8 bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-xl border border-white/10 hover:border-ocean-500/30 rounded-[2.5rem] transition-all duration-300 group hover:-translate-y-1 shadow-[0_10px_30px_rgba(0,0,0,0.1)] hover:shadow-[0_15px_40px_rgba(20,184,166,0.15)] relative overflow-hidden">
            <!-- Glow effect -->
            <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
            
            <div class="flex justify-between items-start mb-6">
                <div>
                    <span class="text-xs font-black text-white uppercase tracking-[0.2em] block">{{ $entry->created_at->format('M d, Y') }}</span>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1 block">{{ $entry->created_at->format('g:i A') }}</span>
                </div>
                <span class="text-[9px] font-bold text-ocean-300 bg-ocean-500/10 border border-ocean-500/20 px-3 py-1.5 rounded-full uppercase tracking-[0.2em] shadow-sm">Entry</span>
            </div>
            <h3 class="text-xl font-medium text-white mb-3">{{ $entry->title }}</h3>
            <p class="text-gray-400 font-light text-sm leading-[1.8] line-clamp-4">{{ $entry->body }}</p>
        </a>
        @empty
        <div class="col-span-full p-10 bg-deep-surface/20 text-center rounded-[2.5rem] border border-white/10">
            <p class="text-gray-400">No journal entries found. Begin your journey today.</p>
        </div>
        @endforelse
    </div>
    
    <div class="mt-10">
        {{ $entries->links() }}
    </div>
</x-layouts.app>
