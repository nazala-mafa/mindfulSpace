<x-layouts.app>
    <!-- Top Navigation / Progress -->
    <div class="mb-10 flex items-center justify-between mt-4 relative z-20">
        <a href="{{ route('assessments.index') }}" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors group">
            <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-white/10 transition-colors border border-white/5 shadow-sm">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </div>
            <span class="font-bold text-xs uppercase tracking-[0.2em]">Exit Assessment</span>
        </a>
        
        <div class="flex items-center gap-4">
            <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-[0.2em]">Question 1 of 9</span>
            <div class="w-32 h-1.5 bg-white/10 rounded-full overflow-hidden">
                <div class="w-1/9 h-full bg-ocean-400 shadow-[0_0_10px_rgba(45,212,191,0.5)]"></div>
            </div>
        </div>
    </div>

    <!-- Main Assessment Container -->
    <div class="max-w-5xl mx-auto mt-12 md:mt-24 text-center relative z-10">
        <!-- Floating Decorative Blur Elements -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-[500px] bg-ocean-500/5 rounded-[100%] blur-[120px] -z-10 pointer-events-none"></div>

        <!-- Context Label -->
        <span class="inline-block px-5 py-2 rounded-full bg-deep-surface/40 backdrop-blur-md border border-white/10 text-[10px] font-bold tracking-[0.3em] text-gray-400 uppercase mb-8 shadow-lg">
            Over the last 2 weeks
        </span>
        
        <!-- Question -->
        <h2 class="text-3xl md:text-5xl lg:text-6xl font-light text-white leading-[1.3] mb-20 tracking-wide drop-shadow-[0_2px_15px_rgba(255,255,255,0.1)]">
            How often have you been bothered by having <span class="font-bold text-ocean-300 relative inline-block">little interest or pleasure<div class="absolute -bottom-2 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-ocean-400 to-transparent opacity-50 blur-[2px]"></div></span> in doing things?
        </h2>
        
        <!-- Custom Animated Grid Options -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            
            <button class="group p-6 md:p-8 rounded-[2rem] bg-deep-surface/20 backdrop-blur-xl border border-white/10 hover:border-ocean-500/50 hover:bg-ocean-500/10 transition-all duration-500 shadow-[0_10px_30px_rgba(0,0,0,0.2),inset_0_2px_15px_rgba(255,255,255,0.02)] hover:shadow-[0_15px_50px_rgba(20,184,166,0.15)] flex flex-col items-center justify-center gap-6 hover:-translate-y-3">
                <div class="w-14 h-14 rounded-full border-2 border-white/10 group-hover:border-ocean-400 group-hover:bg-ocean-400/10 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:shadow-[0_0_15px_rgba(45,212,191,0.3)]">
                    <span class="text-white/30 group-hover:text-ocean-400 font-bold transition-colors">1</span>
                </div>
                <span class="text-base md:text-lg font-medium text-gray-300 group-hover:text-white transition-colors text-center tracking-wide">Not at all</span>
            </button>
            
            <button class="group p-6 md:p-8 rounded-[2rem] bg-deep-surface/20 backdrop-blur-xl border border-white/10 hover:border-indigo-500/50 hover:bg-indigo-500/10 transition-all duration-500 shadow-[0_10px_30px_rgba(0,0,0,0.2),inset_0_2px_15px_rgba(255,255,255,0.02)] hover:shadow-[0_15px_50px_rgba(99,102,241,0.15)] flex flex-col items-center justify-center gap-6 hover:-translate-y-3">
                <div class="w-14 h-14 rounded-full border-2 border-white/10 group-hover:border-indigo-400 group-hover:bg-indigo-500/10 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:shadow-[0_0_15px_rgba(99,102,241,0.3)]">
                    <span class="text-white/30 group-hover:text-indigo-400 font-bold transition-colors">2</span>
                </div>
                <span class="text-base md:text-lg font-medium text-gray-300 group-hover:text-white transition-colors text-center tracking-wide">Several days</span>
            </button>
            
            <button class="group p-6 md:p-8 rounded-[2rem] bg-deep-surface/20 backdrop-blur-xl border border-white/10 hover:border-purple-500/50 hover:bg-purple-500/10 transition-all duration-500 shadow-[0_10px_30px_rgba(0,0,0,0.2),inset_0_2px_15px_rgba(255,255,255,0.02)] hover:shadow-[0_15px_50px_rgba(168,85,247,0.15)] flex flex-col items-center justify-center gap-6 hover:-translate-y-3">
                <div class="w-14 h-14 rounded-full border-2 border-white/10 group-hover:border-purple-400 group-hover:bg-purple-500/10 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:shadow-[0_0_15px_rgba(168,85,247,0.3)]">
                    <span class="text-white/30 group-hover:text-purple-400 font-bold transition-colors">3</span>
                </div>
                <span class="text-base md:text-lg font-medium text-gray-300 group-hover:text-white transition-colors text-center tracking-wide">More than half the days</span>
            </button>
            
             <button class="group p-6 md:p-8 rounded-[2rem] bg-deep-surface/20 backdrop-blur-xl border border-white/10 hover:border-rose-500/50 hover:bg-rose-500/10 transition-all duration-500 shadow-[0_10px_30px_rgba(0,0,0,0.2),inset_0_2px_15px_rgba(255,255,255,0.02)] hover:shadow-[0_15px_50px_rgba(244,63,94,0.15)] flex flex-col items-center justify-center gap-6 hover:-translate-y-3">
                <div class="w-14 h-14 rounded-full border-2 border-white/10 group-hover:border-rose-400 group-hover:bg-rose-500/10 flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:shadow-[0_0_15px_rgba(244,63,94,0.3)]">
                    <span class="text-white/30 group-hover:text-rose-400 font-bold transition-colors">4</span>
                </div>
                <span class="text-base md:text-lg font-medium text-gray-300 group-hover:text-white transition-colors text-center tracking-wide">Nearly every day</span>
            </button>

        </div>
    </div>
</x-layouts.app>
