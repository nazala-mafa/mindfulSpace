<x-layouts.app>
    <!-- Header with Dynamic Stats -->
    <div class="mb-12 mt-4 flex flex-col md:flex-row md:items-end justify-between gap-8 relative z-10">
        <div>
            <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_15px_rgba(255,255,255,0.1)]">Wellness Analytics</h2>
            <p class="mt-4 text-ocean-100/70 text-lg font-light max-w-2xl leading-relaxed">
                Visualizing your journey. Data-driven insights to help you understand patterns between your activities and your mental well-being.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('analytics.export') }}" class="px-6 py-4 bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl text-white text-xs font-bold uppercase tracking-[0.2em] transition-all flex items-center gap-3 group">
                <svg class="w-4 h-4 text-gray-400 group-hover:-translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export Report
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12 relative z-10">
        <!-- Week Average -->
        <div class="bg-deep-surface/20 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-8 shadow-[0_10px_30px_rgba(0,0,0,0.15)] relative overflow-hidden group hover:border-white/20 hover:-translate-y-1 transition-all">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-ocean-500/20 to-transparent rounded-full -z-10 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-bold text-ocean-300 uppercase tracking-[0.3em] mb-4 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]">7-Day Average Mood</p>
            <div class="flex items-center gap-5">
                <h3 class="text-5xl md:text-6xl font-black text-white">{{ $moodStats['average'] }}</h3>
                <div class="h-12 border-l border-white/10 pl-5 flex flex-col justify-center gap-1">
                    <span class="text-gray-400 font-medium text-sm tracking-wide">Status: {{ ucfirst($moodStats['trend']) }}</span>
                    <p class="text-{{ $moodStats['trend'] === 'improving' ? 'emerald' : ($moodStats['trend'] === 'declining' ? 'rose' : 'gray') }}-400 font-bold text-xs uppercase tracking-widest flex items-center gap-1">
                        @if($moodStats['trend'] === 'improving')
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            Up {{ $moodStats['diff'] }}
                        @elseif($moodStats['trend'] === 'declining')
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                            Down {{ $moodStats['diff'] }}
                        @else
                            Balanced
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Correlations / Top Insight -->
        <div class="bg-deep-surface/20 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-8 shadow-[0_10px_30px_rgba(0,0,0,0.15)] relative overflow-hidden group hover:border-white/20 hover:-translate-y-1 transition-all">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-purple-500/20 to-transparent rounded-full -z-10 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-bold text-purple-300 uppercase tracking-[0.3em] mb-4 drop-shadow-[0_0_8px_rgba(168,85,247,0.5)]">AI Wellness Insight</p>
            
            @if(!empty($correlations))
                @php $top = $correlations[0]; @endphp
                <h3 class="text-xl md:text-2xl font-light text-white leading-relaxed tracking-wide mt-2">
                    Your mood is <span class="font-bold text-{{ $top['impact'] === 'positive' ? 'ocean-400' : 'rose-400' }} relative inline-block border-b border-white/10 pb-0.5">{{ abs($top['percentage']) }}% {{ $top['impact'] === 'positive' ? 'better' : 'lower' }}</span> on days you tag <span class="inline-block bg-white/10 px-3 py-1 rounded-lg font-mono text-sm tracking-tight text-purple-200 border border-white/5">{{ $top['tag'] }}</span>.
                </h3>
            @else
                <h3 class="text-xl font-light text-gray-500 leading-relaxed tracking-wide mt-2 italic">
                    Log more moods with tags to unlock personal correlations and insights.
                </h3>
            @endif
        </div>

        <!-- Assessment Summary -->
        <div class="bg-deep-surface/20 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-8 shadow-[0_10px_30px_rgba(0,0,0,0.15)] relative overflow-hidden group hover:border-white/20 hover:-translate-y-1 transition-all">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-gradient-to-br from-indigo-500/20 to-transparent rounded-full -z-10 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
            <p class="text-[10px] font-bold text-indigo-300 uppercase tracking-[0.3em] mb-4 drop-shadow-[0_0_8px_rgba(99,102,241,0.5)]">Latest Assessment</p>
            
            @if($assessmentHistory->isNotEmpty())
                @php $latest = $assessmentHistory->first(); @endphp
                <div class="flex items-center gap-5">
                    <h3 class="text-5xl font-black text-white">{{ $latest->total_score }}</h3>
                    <div class="h-12 border-l border-white/10 pl-5 flex flex-col justify-center gap-1">
                        <span class="text-gray-400 font-medium text-xs uppercase tracking-widest">{{ $latest->assessment->name }}</span>
                        <span class="text-{{ match($latest->severity_label) {
                            'Severe Depression', 'Severe Anxiety', 'High Stress' => 'rose',
                            'Moderate Depression', 'Moderate Anxiety', 'Moderate Stress' => 'yellow',
                            default => 'emerald'
                        } }}-400 font-bold text-[10px] uppercase tracking-widest">{{ $latest->severity_label }}</span>
                    </div>
                </div>
            @else
                <p class="text-gray-500 italic font-light mt-4">No assessments completed yet.</p>
            @endif
        </div>
    </div>

    <!-- Detailed Charts & Logs -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 relative z-10 pb-12">
        <!-- Mood Chart -->
        <div class="bg-deep-surface/30 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2)]">
            <div class="flex justify-between items-center mb-10 border-b border-white/5 pb-5">
                <h3 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-400">Mood Fluctuation (14 Days)</h3>
                <span class="text-[10px] font-bold text- ocean-400 bg-ocean-500/10 px-3 py-1 rounded-full border border-ocean-500/20 uppercase tracking-widest">Active Trend</span>
            </div>
            
            <div class="h-64 flex items-end justify-between gap-2 px-2 pb-6 border-b border-white/5 relative">
                <!-- Grid Lines -->
                <div class="absolute top-0 left-0 right-0 border-t border-white/5 border-dashed"></div>
                <div class="absolute top-1/2 left-0 right-0 border-t border-white/5 border-dashed"></div>
                
                @foreach($moodTrends as $date => $score)
                    @php 
                        $height = ($score / 10) * 100;
                        $isToday = $date === now()->format('Y-m-d');
                    @endphp
                    <div class="flex-1 max-w-[40px] group cursor-pointer relative">
                        <div class="w-full rounded-t-lg transition-all duration-500 {{ $isToday ? 'bg-ocean-400 shadow-[0_0_20px_rgba(45,212,191,0.4)]' : 'bg-white/10 hover:bg-ocean-500/40' }}" 
                             style="height: {{ $height }}%">
                        </div>
                        <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-white text-deep-base text-[10px] font-black px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity shadow-xl z-20 pointer-events-none">
                            {{ $score }}
                        </div>
                    </div>
                @endforeach

                @if(empty($moodTrends))
                    <div class="absolute inset-0 flex items-center justify-center text-gray-600 font-light italic">No mood data recorded in the last 14 days</div>
                @endif
            </div>
            <div class="flex justify-between text-[9px] uppercase tracking-widest font-bold text-gray-600 mt-5 mx-2">
                <span>14 days ago</span>
                <span>Today</span>
            </div>
        </div>

        <!-- Clinical Logs -->
        <div class="bg-deep-surface/30 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2)]">
            <div class="flex justify-between items-center mb-10 border-b border-white/5 pb-5">
                <h3 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-400">Latest Clinical Logs</h3>
                <a href="{{ route('analytics.history') }}" class="text-[10px] font-bold text-ocean-400 hover:text-white transition-colors uppercase tracking-widest">View All</a>
            </div>
            
            <div class="flex flex-col gap-4">
                @forelse($assessmentHistory as $result)
                    <a href="{{ route('analytics.show', $result->id) }}" class="flex items-center justify-between p-5 bg-white/5 rounded-2xl hover:bg-white/10 transition-all border border-white/5 group">
                        <div>
                            <span class="text-[9px] font-bold text-ocean-400 uppercase tracking-[0.2em] block mb-2">{{ $result->assessment->name }} &bull; {{ $result->created_at->diffForHumans() }}</span>
                            <h4 class="text-white font-medium text-xl">Score: {{ $result->total_score }}</h4>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] shadow-sm
                                @if(str_contains($result->severity_label, 'Severe') || str_contains($result->severity_label, 'High'))
                                    bg-rose-500/10 text-rose-400 border border-rose-500/20
                                @elseif(str_contains($result->severity_label, 'Moderate'))
                                    bg-yellow-500/10 text-yellow-500 border border-yellow-500/20
                                @else
                                    bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                @endif
                            ">
                                {{ $result->severity_label }}
                            </span>
                            <svg class="w-5 h-5 text-gray-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                @empty
                    <div class="p-10 text-center border border-dashed border-white/5 rounded-3xl">
                        <p class="text-gray-500 italic font-light">No questionnaire results found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
