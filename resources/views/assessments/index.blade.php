<x-layouts.app>
    <div class="mb-12 mt-4">
        <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">Self-Assessments</h2>
        <p class="mt-4 text-ocean-100/70 text-lg md:text-xl font-light max-w-3xl leading-relaxed">Use clinically validated questionnaires to understand your feelings over time. <span class="text-white font-medium border-b border-ocean-500/50 pb-0.5">These are not diagnostic tools</span>, but structured reflections.</p>
    </div>

    <!-- Stats Banner (Glassmorphism) -->
    <div class="bg-deep-surface/30 backdrop-blur-2xl rounded-[2.5rem] p-6 md:p-8 shadow-[0_10px_40px_rgba(0,0,0,0.2)] border border-white/10 mb-12 flex flex-col md:flex-row justify-around divide-y md:divide-y-0 md:divide-x divide-white/5 relative overflow-hidden group">
        <div class="absolute inset-0 bg-gradient-to-r from-ocean-500/5 via-transparent to-indigo-500/5 opacity-50 group-hover:opacity-100 transition-opacity duration-1000"></div>
        <div class="px-6 py-4 text-center relative z-10 w-full">
             <p class="text-[10px] font-bold text-ocean-300 uppercase tracking-[0.3em] mb-2 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]">Total Taken</p>
             <p class="text-4xl md:text-6xl font-black text-white tracking-tight">3</p>
        </div>
        <div class="px-6 py-4 mt-6 md:mt-0 text-center relative z-10 w-full flex flex-col justify-center">
             <p class="text-[10px] font-bold text-indigo-300 uppercase tracking-[0.3em] mb-2 drop-shadow-[0_0_8px_rgba(99,102,241,0.5)]">Next Due</p>
             <p class="text-xl md:text-3xl font-bold text-white mt-1">PHQ-9 in 2 days</p>
        </div>
    </div>

    <h3 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-500 mb-6 px-2 drop-shadow-md">Clinical Questionnaires</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- PHQ-9 Card -->
        <div class="bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-3xl rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2),inset_0_2px_15px_rgba(255,255,255,0.05)] border border-white/5 hover:border-white/20 hover:-translate-y-2 transition-all duration-500 group relative overflow-hidden flex flex-col h-full">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-ocean-500/20 to-transparent rounded-full -z-10 group-hover:scale-150 transition-transform duration-1000 blur-2xl"></div>
            
            <div class="mb-6 flex-1">
                <span class="text-[9px] font-black text-white bg-white/10 px-4 py-2 rounded-full mb-6 inline-block uppercase tracking-[0.3em] border border-white/10 shadow-[0_0_10px_rgba(255,255,255,0.1)]">Depression</span>
                <h3 class="text-2xl md:text-3xl font-bold text-white leading-tight mt-2">Patient Health<br/>Questionnaire <span class="text-ocean-400 opacity-60">(PHQ-9)</span></h3>
                <p class="text-gray-400 mt-6 text-base leading-relaxed font-light">A standard 9-question instrument used by professionals to screen for the presence and severity of depression over the past 2 weeks.</p>
            </div>
            
            <div class="mt-8 pt-6 border-t border-white/5 space-y-6">
                <div class="text-[11px] font-bold tracking-widest uppercase text-gray-500 flex flex-col gap-4">
                    <span class="flex items-center gap-2"><svg class="w-5 h-5 text-ocean-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> ~3 mins to take</span>
                    <span class="text-ocean-300 bg-ocean-500/10 px-4 py-2 rounded-full border border-ocean-500/20 w-max shadow-[0_0_15px_rgba(20,184,166,0.1)] inline-block">Taken 14 days ago</span>
                </div>
                <a href="{{ route('assessments.take') }}" class="w-full py-4 bg-white hover:bg-gray-200 text-deep-base font-bold text-sm uppercase tracking-widest rounded-2xl transition-all shadow-[0_5px_15px_rgba(255,255,255,0.1)] hover:shadow-[0_5px_25px_rgba(255,255,255,0.2)] block text-center">
                    Retake Test
                </a>
            </div>
        </div>

        <!-- GAD-7 Card -->
        <div class="bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-3xl rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2),inset_0_2px_15px_rgba(255,255,255,0.05)] border border-white/5 hover:border-white/20 hover:-translate-y-2 transition-all duration-500 group relative overflow-hidden flex flex-col h-full">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-indigo-500/20 to-transparent rounded-full -z-10 group-hover:scale-150 transition-transform duration-1000 blur-2xl"></div>
             
            <div class="mb-6 flex-1">
                <span class="text-[9px] font-black text-white bg-white/10 px-4 py-2 rounded-full mb-6 inline-block uppercase tracking-[0.3em] border border-white/10 shadow-[0_0_10px_rgba(255,255,255,0.1)]">Anxiety</span>
                <h3 class="text-2xl md:text-3xl font-bold text-white leading-tight mt-2">Generalized Anxiety<br/>Disorder <span class="text-indigo-400 opacity-60">(GAD-7)</span></h3>
                <p class="text-gray-400 mt-6 text-base leading-relaxed font-light">A 7-item questionnaire designed to safely screen for and measure the severity of continuous generalized anxiety disorder symptoms.</p>
            </div>
            
             <div class="mt-8 pt-6 border-t border-white/5 space-y-6">
                <div class="text-[11px] font-bold tracking-widest uppercase text-gray-500 flex flex-col gap-4">
                    <span class="flex items-center gap-2"><svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> ~2 mins to take</span>
                    <span class="text-gray-500 bg-white/5 px-4 py-2 rounded-full border border-white/5 w-max inline-block">Never taken</span>
                </div>
                <a href="{{ route('assessments.take') }}" class="w-full py-4 bg-transparent border border-white/20 hover:border-white hover:bg-white/5 text-white font-bold text-sm uppercase tracking-widest rounded-2xl transition-all block text-center">
                    Start Test
                </a>
            </div>
        </div>
        
        <!-- PSS Score Card -->
        <div class="bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-3xl rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2),inset_0_2px_15px_rgba(255,255,255,0.05)] border border-white/5 hover:border-white/20 hover:-translate-y-2 transition-all duration-500 group relative overflow-hidden flex flex-col h-full">
             <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-purple-500/20 to-transparent rounded-full -z-10 group-hover:scale-150 transition-transform duration-1000 blur-2xl"></div>
             
            <div class="mb-6 flex-1">
                <span class="text-[9px] font-black text-white bg-white/10 px-4 py-2 rounded-full mb-6 inline-block uppercase tracking-[0.3em] border border-white/10 shadow-[0_0_10px_rgba(255,255,255,0.1)]">Stress</span>
                <h3 class="text-2xl md:text-3xl font-bold text-white leading-tight mt-2">Perceived Stress<br/>Scale <span class="text-purple-400 opacity-60">(PSS)</span></h3>
                <p class="text-gray-400 mt-6 text-base leading-relaxed font-light">The most widely used psychological instrument globally for measuring the subjective perception of stress and feelings of lack of control.</p>
            </div>
            
             <div class="mt-8 pt-6 border-t border-white/5 space-y-6">
                <div class="text-[11px] font-bold tracking-widest uppercase text-gray-500 flex flex-col gap-4">
                    <span class="flex items-center gap-2"><svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg> ~5 mins to take</span>
                    <span class="text-gray-500 bg-white/5 px-4 py-2 rounded-full border border-white/5 w-max inline-block">Never taken</span>
                </div>
                <a href="{{ route('assessments.take') }}" class="w-full py-4 bg-transparent border border-white/20 hover:border-white hover:bg-white/5 text-white font-bold text-sm uppercase tracking-widest rounded-2xl transition-all block text-center">
                    Start Test
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
