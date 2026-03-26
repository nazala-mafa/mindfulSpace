<x-layouts.app>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 mt-4 z-10 relative">
        <div>
            <a href="{{ route('analytics.index') }}" class="inline-flex items-center gap-2 text-ocean-400 hover:text-ocean-300 font-bold text-xs uppercase tracking-widest mb-4 group transition-colors">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Analytics
            </a>
            <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">Assessment History</h2>
            <p class="mt-4 text-ocean-100/70 text-lg md:text-xl font-light">A complete record of your clinical questionnaires.</p>
        </div>
        
        <div class="flex gap-2">
            <button class="px-5 py-3 bg-white/5 border border-white/10 text-white rounded-xl text-sm font-medium hover:bg-white/10 transition-colors">PHQ-9</button>
            <button class="px-5 py-3 bg-white/5 border border-white/10 text-white rounded-xl text-sm font-medium hover:bg-white/10 transition-colors">GAD-7</button>
            <button class="px-5 py-3 bg-ocean-500 text-deep-base rounded-xl text-sm font-bold shadow-[0_0_15px_rgba(20,184,166,0.3)]">All Tests</button>
        </div>
    </div>

    <div class="bg-deep-surface/20 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] p-6 shadow-[0_15px_40px_rgba(0,0,0,0.2)] overflow-hidden">
        <!-- Table Header -->
        <div class="grid grid-cols-12 gap-4 px-6 py-4 border-b border-white/5 text-[10px] uppercase font-bold text-gray-400 tracking-widest hidden md:grid">
            <div class="col-span-3">Date Taken</div>
            <div class="col-span-4">Assessment Type</div>
            <div class="col-span-2">Score</div>
            <div class="col-span-3 text-right">Action</div>
        </div>
        
        <!-- List Items -->
        <div class="flex flex-col mt-2">
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center px-6 py-5 hover:bg-white/5 border border-transparent hover:border-white/5 rounded-2xl transition-all group">
                <div class="col-span-1 md:col-span-3 text-sm font-medium text-gray-300">Today, 9:41 AM</div>
                <div class="col-span-1 md:col-span-4">
                    <span class="inline-flex items-center gap-2 bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-widest shadow-sm">GAD-7 <span class="text-indigo-500/50">Anxiety</span></span>
                </div>
                <div class="col-span-1 md:col-span-2 flex flex-row md:flex-col items-center md:items-start gap-4 md:gap-0">
                    <span class="text-lg font-bold text-white">8<span class="text-xs text-gray-500 font-normal">/21</span></span>
                    <span class="text-[10px] text-yellow-500 tracking-widest uppercase font-bold mt-1">Moderate</span>
                </div>
                <div class="col-span-1 md:col-span-3 text-left md:text-right mt-2 md:mt-0">
                    <a href="{{ route('analytics.show', 1) }}" class="text-ocean-400 hover:text-white text-xs font-bold uppercase tracking-widest transition-colors flex items-center md:justify-end gap-1 w-full md:opacity-0 group-hover:opacity-100">
                        View Details <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

            <!-- Divider -->
            <div class="px-4 py-2"><div class="h-px bg-white/5 w-full"></div></div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center px-6 py-5 hover:bg-white/5 border border-transparent hover:border-white/5 rounded-2xl transition-all group">
                <div class="col-span-1 md:col-span-3 text-sm font-medium text-gray-300">2 Weeks Ago</div>
                <div class="col-span-1 md:col-span-4">
                    <span class="inline-flex items-center gap-2 bg-ocean-500/10 border border-ocean-500/20 text-ocean-400 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-widest shadow-sm">PHQ-9 <span class="text-ocean-500/50">Depression</span></span>
                </div>
                <div class="col-span-1 md:col-span-2 flex flex-row md:flex-col items-center md:items-start gap-4 md:gap-0">
                    <span class="text-lg font-bold text-white">4<span class="text-xs text-gray-500 font-normal">/27</span></span>
                    <span class="text-[10px] text-emerald-400 tracking-widest uppercase font-bold mt-1">Minimal</span>
                </div>
                <div class="col-span-1 md:col-span-3 text-left md:text-right mt-2 md:mt-0">
                    <a href="{{ route('analytics.show', 1) }}" class="text-ocean-400 hover:text-white text-xs font-bold uppercase tracking-widest transition-colors flex items-center md:justify-end gap-1 w-full md:opacity-0 group-hover:opacity-100">
                        View Details <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
            
            <div class="px-4 py-2"><div class="h-px bg-white/5 w-full"></div></div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center px-6 py-5 hover:bg-white/5 border border-transparent hover:border-white/5 rounded-2xl transition-all group">
                <div class="col-span-1 md:col-span-3 text-sm font-medium text-gray-300">Oct 05, 2024</div>
                <div class="col-span-1 md:col-span-4">
                    <span class="inline-flex items-center gap-2 bg-ocean-500/10 border border-ocean-500/20 text-ocean-400 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-widest shadow-sm">PHQ-9 <span class="text-ocean-500/50">Depression</span></span>
                </div>
                <div class="col-span-1 md:col-span-2 flex flex-row md:flex-col items-center md:items-start gap-4 md:gap-0">
                    <span class="text-lg font-bold text-white">9<span class="text-xs text-gray-500 font-normal">/27</span></span>
                    <span class="text-[10px] text-yellow-500 tracking-widest uppercase font-bold mt-1">Moderate</span>
                </div>
                <div class="col-span-1 md:col-span-3 text-left md:text-right mt-2 md:mt-0">
                    <a href="{{ route('analytics.show', 1) }}" class="text-ocean-400 hover:text-white text-xs font-bold uppercase tracking-widest transition-colors flex items-center md:justify-end gap-1 w-full md:opacity-0 group-hover:opacity-100">
                        View Details <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
