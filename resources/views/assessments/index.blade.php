<x-layouts.app>
    <div class="mb-12 mt-4 flex justify-between items-end">
        <div>
            <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">Self-Assessments</h2>
            <p class="mt-4 text-ocean-100/70 text-lg md:text-xl font-light max-w-3xl leading-relaxed">Use clinically validated questionnaires to understand your feelings over time. <span class="text-white font-medium border-b border-ocean-500/50 pb-0.5">These are not diagnostic tools</span>, but structured reflections.</p>
        </div>
        <a href="{{ route('assessments.history') }}" class="px-6 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl text-white text-xs font-bold uppercase tracking-[0.2em] transition-all flex items-center gap-3">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Results History
        </a>
    </div>

    <!-- Stats Banner (Glassmorphism) -->
    <div class="bg-deep-surface/30 backdrop-blur-2xl rounded-[2.5rem] p-6 md:p-8 shadow-[0_10px_40px_rgba(0,0,0,0.2)] border border-white/10 mb-12 flex flex-col md:flex-row justify-around divide-y md:divide-y-0 md:divide-x divide-white/5 relative overflow-hidden group">
        <div class="absolute inset-0 bg-gradient-to-r from-ocean-500/5 via-transparent to-indigo-500/5 opacity-50 group-hover:opacity-100 transition-opacity duration-1000"></div>
        <div class="px-6 py-4 text-center relative z-10 w-full">
             <p class="text-[10px] font-bold text-ocean-300 uppercase tracking-[0.3em] mb-2 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]">Total Taken</p>
             <p class="text-4xl md:text-6xl font-black text-white tracking-tight">{{ $recentResults->count() }}</p>
        </div>
        <div class="px-6 py-4 mt-6 md:mt-0 text-center relative z-10 w-full flex flex-col justify-center">
             <p class="text-[10px] font-bold text-indigo-300 uppercase tracking-[0.3em] mb-2 drop-shadow-[0_0_8px_rgba(99,102,241,0.5)]">Most Recent</p>
             <p class="text-xl md:text-3xl font-bold text-white mt-1">
                @if($recentResults->first())
                    {{ $recentResults->first()->assessment->name }}
                @else
                    No assessments yet
                @endif
             </p>
        </div>
    </div>

    <h3 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-500 mb-6 px-2 drop-shadow-md">Clinical Questionnaires</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($assessments as $assessment)
            @php
                $colorClass = match($assessment->slug) {
                    'phq-9' => 'ocean',
                    'gad-7' => 'indigo',
                    'pss' => 'purple',
                    default => 'ocean'
                };
                $lastResult = $recentResults->where('assessment_id', $assessment->id)->first();
            @endphp
            <div class="bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-3xl rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2),inset_0_2px_15px_rgba(255,255,255,0.05)] border border-white/5 hover:border-white/20 hover:-translate-y-2 transition-all duration-500 group relative overflow-hidden flex flex-col h-full">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-{{ $colorClass }}-500/20 to-transparent rounded-full -z-10 group-hover:scale-150 transition-transform duration-1000 blur-2xl"></div>
                
                <div class="mb-6 flex-1">
                    <span class="text-[9px] font-black text-white bg-white/10 px-4 py-2 rounded-full mb-6 inline-block uppercase tracking-[0.3em] border border-white/10 shadow-[0_0_10px_rgba(255,255,255,0.1)]">
                        {{ match($assessment->slug) { 'phq-9' => 'Depression', 'gad-7' => 'Anxiety', 'pss' => 'Stress', default => 'Wellness' } }}
                    </span>
                    <h3 class="text-2xl md:text-3xl font-bold text-white leading-tight mt-2">
                        @php
                            $nameParts = explode('(', $assessment->name);
                            $mainName = trim($nameParts[0]);
                            $shortName = isset($nameParts[1]) ? '(' . $nameParts[1] : '';
                        @endphp
                        {{ $mainName }} <span class="text-{{ $colorClass }}-400 opacity-60">{{ $shortName }}</span>
                    </h3>
                    <p class="text-gray-400 mt-6 text-base leading-relaxed font-light">{{ $assessment->description }}</p>
                </div>
                
                <div class="mt-8 pt-6 border-t border-white/5 space-y-6">
                    <div class="text-[11px] font-bold tracking-widest uppercase text-gray-500 flex flex-col gap-4">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-{{ $colorClass }}-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            ~{{ match($assessment->slug) { 'phq-9' => '3', 'gad-7' => '2', 'pss' => '5', default => '4' } }} mins
                        </span>
                        @if($lastResult)
                            <span class="text-{{ $colorClass }}-300 bg-{{ $colorClass }}-500/10 px-4 py-2 rounded-full border border-{{ $colorClass }}-500/20 w-max shadow-[0_0_15px_rgba(20,184,166,0.1)] inline-block">
                                Last: {{ $lastResult->severity_label }} ({{ $lastResult->created_at->diffForHumans() }})
                            </span>
                        @else
                            <span class="text-gray-500 bg-white/5 px-4 py-2 rounded-full border border-white/5 w-max inline-block">Never taken</span>
                        @endif
                    </div>
                    <a href="{{ route('assessments.take', $assessment) }}" class="w-full py-4 @if($lastResult) bg-transparent border border-white/20 hover:border-white hover:bg-white/5 text-white @else bg-white hover:bg-gray-200 text-deep-base @endif font-bold text-sm uppercase tracking-widest rounded-2xl transition-all block text-center shadow-lg">
                        {{ $lastResult ? 'Retake Test' : 'Start Test' }}
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.app>
