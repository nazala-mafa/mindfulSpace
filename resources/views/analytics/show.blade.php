<x-layouts.app>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 mt-4 z-10 relative">
        <div>
            <a href="{{ route('analytics.history') }}" class="inline-flex items-center gap-2 text-ocean-400 hover:text-ocean-300 font-bold text-xs uppercase tracking-widest mb-4 group transition-colors">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to History
            </a>
            <div class="flex items-center gap-4 mb-2">
                <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">PHQ-9 Result</h2>
                <span class="px-3 py-1 bg-ocean-500/10 text-ocean-400 border border-ocean-500/20 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] shadow-sm transform translate-y-1 mt-2 hidden sm:inline-block">Depression</span>
            </div>
            <p class="mt-2 text-ocean-100/70 text-lg font-light">Taken on October 5, 2024 at 10:30 AM</p>
        </div>
        
        <button class="px-6 py-4 bg-white/5 hover:bg-white/10 border border-white/10 text-white rounded-[1.5rem] font-bold text-sm tracking-widest uppercase shadow-[0_5px_25px_rgba(0,0,0,0.2)] flex items-center justify-center gap-3 transition-colors group">
            <svg class="w-5 h-5 text-gray-400 group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Download PDF
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10 relative z-10">
        <!-- Main Score Card -->
        <div class="bg-deep-surface/20 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2)] relative overflow-hidden group hover:border-white/20 transition-all lg:col-span-1 flex flex-col items-center justify-center text-center h-full">
            <div class="absolute inset-0 bg-gradient-to-b from-yellow-500/10 to-transparent opacity-50 pointer-events-none group-hover:opacity-80 transition-opacity duration-700"></div>
            
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mb-4">Total Score</p>
            <h3 class="text-7xl font-black text-white mb-2 drop-shadow-[0_0_15px_rgba(255,255,255,0.1)] relative z-10">9<span class="text-3xl text-gray-500 font-normal">/27</span></h3>
            
            <div class="mt-6 px-6 py-2 bg-yellow-500/10 border border-yellow-500/30 rounded-full relative z-10">
                <span class="text-yellow-500 font-bold text-sm uppercase tracking-widest">Moderate</span>
            </div>
            
            <p class="text-gray-400 font-light text-sm mt-8 leading-relaxed relative z-10">
                A score of 9 indicates moderate symptoms of depression. Consider discussing these results with a healthcare provider.
            </p>
        </div>

        <!-- Breakdown Answers -->
        <div class="bg-deep-surface/30 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2)] lg:col-span-2 flex flex-col h-[600px]">
            <h3 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-400 mb-6 border-b border-white/5 pb-5 shrink-0">Questionnaire Breakdown</h3>
            
            <div class="flex flex-col gap-4 overflow-y-auto pr-4 pb-4">
                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 1</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Little interest or pleasure in doing things?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Several Days</span>
                        <span class="text-lg font-black text-white bg-white/10 w-12 h-12 flex items-center justify-center rounded-xl shadow-inner">+1</span>
                    </div>
                </div>

                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 2</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Feeling down, depressed, or hopeless?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-yellow-400 uppercase tracking-widest">More than half</span>
                        <span class="text-lg font-black text-yellow-100 bg-yellow-500/20 w-12 h-12 flex items-center justify-center rounded-xl shadow-[inset_0_2px_10px_rgba(234,179,8,0.2)] border border-yellow-500/20">+2</span>
                    </div>
                </div>

                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 3</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Trouble falling or staying asleep, or sleeping too much?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-rose-400 uppercase tracking-widest text-right">Nearly every day</span>
                        <span class="text-lg font-black text-rose-100 bg-rose-500/20 w-12 h-12 flex items-center justify-center rounded-xl shadow-[inset_0_2px_10px_rgba(244,63,94,0.2)] border border-rose-500/20">+3</span>
                    </div>
                </div>
                
                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 4</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Feeling tired or having little energy?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest text-right">Not at all</span>
                        <span class="text-lg font-black text-white bg-white/5 w-12 h-12 flex items-center justify-center rounded-xl shadow-inner">+0</span>
                    </div>
                </div>

                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 5</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Poor appetite or overeating?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest text-right">Several Days</span>
                        <span class="text-lg font-black text-white bg-white/10 w-12 h-12 flex items-center justify-center rounded-xl shadow-inner">+1</span>
                    </div>
                </div>

                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 6</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Feeling bad about yourself, or that you are a failure?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest text-right">Not at all</span>
                        <span class="text-lg font-black text-white bg-white/5 w-12 h-12 flex items-center justify-center rounded-xl shadow-inner">+0</span>
                    </div>
                </div>

                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 7</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Trouble concentrating on things?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-yellow-400 uppercase tracking-widest text-right">More than half</span>
                        <span class="text-lg font-black text-yellow-100 bg-yellow-500/20 w-12 h-12 flex items-center justify-center rounded-xl shadow-[inset_0_2px_10px_rgba(234,179,8,0.2)] border border-yellow-500/20">+2</span>
                    </div>
                </div>

                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 8</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Moving or speaking noticeably slow/fast?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest text-right">Not at all</span>
                        <span class="text-lg font-black text-white bg-white/5 w-12 h-12 flex items-center justify-center rounded-xl shadow-inner">+0</span>
                    </div>
                </div>

                <!-- Question Item -->
                <div class="flex flex-col md:flex-row md:items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5 gap-4">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-widest mb-2 block">Question 9</span>
                        <p class="text-gray-300 text-sm leading-relaxed">Thoughts of hurting yourself in some way?</p>
                    </div>
                    <div class="flex items-center justify-between md:justify-end gap-6 md:min-w-[220px]">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-widest text-right">Not at all</span>
                        <span class="text-lg font-black text-white bg-white/5 w-12 h-12 flex items-center justify-center rounded-xl shadow-inner">+0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
