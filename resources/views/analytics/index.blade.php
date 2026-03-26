<x-layouts.app>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 mt-4 z-10 relative">
        <div>
            <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">Data & Analytics</h2>
            <p class="mt-4 text-ocean-100/70 text-lg md:text-xl font-light">Understand your mood patterns and clinical assessment history.</p>
        </div>
        <button class="px-6 py-4 bg-deep-surface/40 hover:bg-deep-surface/60 border border-white/10 text-white rounded-[1.5rem] font-bold text-sm tracking-widest uppercase shadow-[0_5px_25px_rgba(0,0,0,0.2)] flex items-center justify-center gap-3 transition-colors group">
            <svg class="w-5 h-5 text-ocean-400 group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export PDF Report
        </button>
    </div>

    <!-- Top Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-10 relative z-10">
        <!-- Mood Average -->
        <div class="bg-deep-surface/20 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-8 shadow-[0_10px_30px_rgba(0,0,0,0.15)] relative overflow-hidden group hover:border-white/20 hover:-translate-y-1 transition-all">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-ocean-500/20 to-transparent rounded-full -z-10 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-bold text-ocean-300 uppercase tracking-[0.3em] mb-4 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]">Avg Mood (30 Days)</p>
            <div class="flex items-center gap-5">
                <span class="text-5xl md:text-6xl group-hover:scale-110 group-hover:drop-shadow-[0_0_15px_rgba(255,255,255,0.3)] transition-all">🙂</span>
                <div>
                    <h3 class="text-2xl md:text-3xl font-bold text-white">Mostly Good</h3>
                    <p class="text-emerald-400 font-bold text-xs mt-2 uppercase tracking-widest flex items-center gap-1 bg-emerald-500/10 w-max px-2 py-1 rounded-md border border-emerald-500/20">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        15% Up
                    </p>
                </div>
            </div>
        </div>

        <!-- Assessment Trend -->
        <div class="bg-deep-surface/20 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-8 shadow-[0_10px_30px_rgba(0,0,0,0.15)] relative overflow-hidden group hover:border-white/20 hover:-translate-y-1 transition-all">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-indigo-500/20 to-transparent rounded-full -z-10 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-bold text-indigo-300 uppercase tracking-[0.3em] mb-4 drop-shadow-[0_0_8px_rgba(99,102,241,0.5)]">PHQ-9 Latest Score</p>
            <div class="flex items-center gap-5">
                <h3 class="text-5xl md:text-6xl font-black text-white">4</h3>
                <div class="h-12 border-l border-white/10 pl-5 flex flex-col justify-center gap-1">
                    <span class="text-gray-400 font-medium text-sm tracking-wide">Severity: Mild</span>
                    <p class="text-emerald-400 font-bold text-xs uppercase tracking-widest flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                        Improving
                    </p>
                </div>
            </div>
        </div>

        <!-- Correlations -->
        <div class="bg-deep-surface/20 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-8 shadow-[0_10px_30px_rgba(0,0,0,0.15)] relative overflow-hidden group hover:border-white/20 hover:-translate-y-1 transition-all md:col-span-2 lg:col-span-1">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-purple-500/20 to-transparent rounded-full -z-10 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-bold text-purple-300 uppercase tracking-[0.3em] mb-4 drop-shadow-[0_0_8px_rgba(168,85,247,0.5)]">AI Insight</p>
            <h3 class="text-xl md:text-2xl font-light text-white leading-relaxed tracking-wide">
                Your mood is <span class="font-bold text-ocean-400 relative inline-block border-b border-ocean-500 pb-0.5">40% better</span> on days you tag <span class="inline-block bg-white/10 px-2 py-0.5 rounded font-mono text-sm tracking-tight text-purple-200">exercise</span>.
            </h3>
        </div>
    </div>

    <!-- Charts Area -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 relative z-10">
        <!-- Chart Mock -->
        <div class="bg-deep-surface/30 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2)]">
            <h3 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-400 mb-10 border-b border-white/5 pb-5">Mood Fluctuation (Last 14 Days)</h3>
            
            <div class="h-64 flex items-end justify-between gap-1 md:gap-3 px-2 pb-6 border-b border-white/5 relative mx-4">
                <!-- Grid Lines -->
                <div class="absolute top-0 left-0 right-0 border-t border-white/5 border-dashed"></div>
                <div class="absolute top-1/2 left-0 right-0 border-t border-white/5 border-dashed"></div>
                
                <!-- Bars (Static Mock) -->
                <div class="w-full bg-ocean-500/30 hover:bg-ocean-500/50 transition-all rounded-t-lg group cursor-pointer relative" style="height: 60%">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-deep-base text-xs font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">🙂</div>
                </div>
                <div class="w-full bg-ocean-500/50 hover:bg-ocean-500/70 transition-all rounded-t-lg group cursor-pointer relative" style="height: 80%">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-deep-base text-xs font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">😁</div>
                </div>
                <div class="w-full bg-ocean-500/30 hover:bg-ocean-500/50 transition-all rounded-t-lg group cursor-pointer relative" style="height: 40%">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-deep-base text-xs font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">😐</div>
                </div>
                <div class="w-full bg-white/10 hover:bg-white/20 transition-all rounded-t-lg group cursor-pointer relative" style="height: 20%">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-deep-base text-xs font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">😞</div>
                </div>
                <div class="w-full bg-ocean-500/60 hover:bg-ocean-500/80 transition-all rounded-t-lg group cursor-pointer relative" style="height: 90%">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-deep-base text-xs font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">😁</div>
                </div>
                <div class="w-full bg-ocean-400 hover:bg-ocean-300 transition-all rounded-t-lg shadow-[0_0_20px_rgba(45,212,191,0.6)] group cursor-pointer relative scale-x-110 z-10" style="height: 100%">
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-white text-deep-base text-[10px] uppercase font-bold px-2 py-1 rounded whitespace-nowrap">Great (Today)</div>
                </div>
            </div>
            <div class="flex justify-between text-[9px] uppercase tracking-widest font-bold text-gray-600 mt-5 mx-2">
                <span>14 days ago</span>
                <span>Today</span>
            </div>
        </div>

        <!-- Assessment History log -->
        <div class="bg-deep-surface/30 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2)]">
            <h3 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-400 mb-10 border-b border-white/5 pb-5">Latest Clinical Logs</h3>
            
            <div class="flex flex-col gap-5">
                <!-- Log item -->
                <div class="flex items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5">
                    <div>
                        <span class="text-[9px] font-bold text-ocean-400 uppercase tracking-[0.2em] block mb-2">PHQ-9 Questionnaire &bull; 2 weeks ago</span>
                        <h4 class="text-white font-medium text-xl">Score: 4/27</h4>
                    </div>
                    <span class="px-4 py-1.5 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] shadow-sm">Mild</span>
                </div>
                
                <!-- Log item -->
                <div class="flex items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors border border-white/5">
                    <div>
                        <span class="text-[9px] font-bold text-indigo-400 uppercase tracking-[0.2em] block mb-2">GAD-7 Questionnaire &bull; 1 month ago</span>
                        <h4 class="text-white font-medium text-xl">Score: 12/21</h4>
                    </div>
                    <span class="px-4 py-1.5 bg-yellow-500/10 text-yellow-500 border border-yellow-500/20 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] shadow-sm">Moderate</span>
                </div>
                
                <!-- View all button -->
                <a href="{{ route('analytics.history') }}" class="w-full mt-4 py-4 rounded-2xl border border-dashed border-white/10 hover:border-white/30 hover:bg-white/5 transition-colors text-[10px] uppercase font-bold text-gray-500 hover:text-white tracking-[0.2em] block text-center">
                    View Complete History
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
