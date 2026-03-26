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
        
        <!-- Entry Card -->
        <a href="{{ route('journal.index') }}" class="block p-8 bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-xl border border-white/10 hover:border-ocean-500/30 rounded-[2.5rem] transition-all duration-300 group hover:-translate-y-1 shadow-[0_10px_30px_rgba(0,0,0,0.1)] hover:shadow-[0_15px_40px_rgba(20,184,166,0.15)] relative overflow-hidden">
            <!-- Glow effect -->
            <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
            
            <div class="flex justify-between items-start mb-6">
                <div>
                    <span class="text-xs font-black text-white uppercase tracking-[0.2em] block">Oct 24, 2024</span>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1 block">9:24 AM</span>
                </div>
                <span class="text-[9px] font-bold text-ocean-300 bg-ocean-500/10 border border-ocean-500/20 px-3 py-1.5 rounded-full uppercase tracking-[0.2em] shadow-sm">Morning Routine</span>
            </div>
            <h3 class="text-xl font-medium text-white mb-3">Feeling anxious about project</h3>
            <p class="text-gray-400 font-light text-sm leading-[1.8] line-clamp-4">Woke up with my heart racing today. The deadline is approaching rapidly and I feel unprepared for the presentation. I think I will try to break down the tasks into smaller 30-minute chunks today so I don't feel completely overwhelmed. Breathe.</p>
        </a>

        <!-- Entry Card -->
        <a href="{{ route('journal.index') }}" class="block p-8 bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-xl border border-white/10 hover:border-white/20 rounded-[2.5rem] transition-all duration-300 group hover:-translate-y-1 shadow-[0_10px_30px_rgba(0,0,0,0.1)] hover:shadow-[0_15px_40px_rgba(255,255,255,0.05)] relative overflow-hidden">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <span class="text-xs font-black text-white uppercase tracking-[0.2em] block">Oct 23, 2024</span>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1 block">11:58 PM</span>
                </div>
            </div>
            <h3 class="text-xl font-medium text-white mb-3 tracking-wide">A surprisingly good day</h3>
            <p class="text-gray-400 font-light text-sm leading-[1.8] line-clamp-4">Took the dog to the park and actually unplugged for a few hours. I feel so much lighter right now than yesterday. The sunlight really makes a huge difference in my energy levels.</p>
        </a>

        <!-- Entry Card -->
         <a href="{{ route('journal.index') }}" class="block p-8 bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-xl border border-white/10 hover:border-white/20 rounded-[2.5rem] transition-all duration-300 group hover:-translate-y-1 shadow-[0_10px_30px_rgba(0,0,0,0.1)] hover:shadow-[0_15px_40px_rgba(255,255,255,0.05)] relative overflow-hidden">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <span class="text-xs font-black text-white uppercase tracking-[0.2em] block">Oct 21, 2024</span>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1 block">2:15 PM</span>
                </div>
            </div>
            <h3 class="text-lg font-light text-white mb-3 italic">"What is one boundary you could set today to protect your peace?"</h3>
            <p class="text-gray-400 font-light text-sm leading-[1.8] line-clamp-4">I need to stop answering work emails after 7 PM. It ruins my evening wind-down routine and keeps my mind racing when I am trying to sleep.</p>
        </a>

        <!-- Entry Card -->
         <a href="{{ route('journal.index') }}" class="block p-10 bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-xl border border-white/10 hover:border-indigo-500/30 rounded-[2.5rem] transition-all duration-300 group hover:-translate-y-1 shadow-[0_10px_30px_rgba(0,0,0,0.1)] hover:shadow-[0_15px_40px_rgba(99,102,241,0.1)] relative overflow-hidden lg:col-span-2">
             <div class="absolute -top-20 -right-20 w-64 h-64 bg-indigo-500/10 rounded-full blur-[80px] pointer-events-none group-hover:bg-indigo-500/20 transition-colors duration-700"></div>
            <div class="flex justify-between items-start mb-6 relative z-10">
                <div>
                    <span class="text-xs font-black text-white uppercase tracking-[0.2em] block">Oct 19, 2024</span>
                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-1 block">8:00 AM</span>
                </div>
                <span class="text-[9px] font-bold text-indigo-300 bg-indigo-500/10 border border-indigo-500/20 px-3 py-1.5 rounded-full uppercase tracking-[0.2em] shadow-sm">Weekly Recap</span>
            </div>
            <h3 class="text-2xl font-bold text-white mb-4 relative z-10 tracking-tight">Weekly Reflection</h3>
            <p class="text-gray-300 font-light text-base leading-[1.8] line-clamp-3 relative z-10 md:line-clamp-none">This week was a mixed bag. Monday and Tuesday were exceptionally difficult due to the project launch, but by Thursday I finally felt like I caught my breath. I am proud of myself for not skipping my workouts even when I felt completely drained. I think the key was lowering my expectations for the workout itself—just showing up was the goal.</p>
        </a>
    </div>
</x-layouts.app>
