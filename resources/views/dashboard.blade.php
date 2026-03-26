<x-layouts.app>
    <div class="mb-10 animate-fade-in-up mt-4">
        @php
            $hour = now()->hour;
            $greeting = match(true) {
                $hour < 12 => 'Good Morning',
                $hour < 17 => 'Good Afternoon',
                default => 'Good Evening'
            };
        @endphp
        <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">
            {{ $greeting }}, {{ $user->name }} 👋
        </h2>
        <p class="mt-4 text-ocean-100/70 text-lg md:text-xl font-light">Here's a look at your wellness journey today.</p>
    </div>

    <!-- Mood Logger Widget (Glassmorphism) -->
    <div class="bg-deep-surface/30 backdrop-blur-2xl rounded-[2.5rem] p-8 md:p-10 shadow-[0_8px_40px_rgb(0,0,0,0.2)] border border-white/10 mb-10 relative overflow-hidden group/card shadow-[0_0_50px_rgba(20,184,166,0.1)]">
        <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent opacity-0 group-hover/card:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
        <h3 class="text-xl md:text-2xl font-medium text-white mb-8 tracking-wide">How are you feeling right now?</h3>
        
        <form action="{{ route('mood-entries.store') }}" method="POST" id="mood-form" class="grid grid-cols-5 gap-3 md:gap-6 relative z-10">
            @csrf
            
            @php
                $moods = [
                    1 => ['emoji' => '😞', 'label' => 'Awful'],
                    2 => ['emoji' => '🙁', 'label' => 'Bad'],
                    3 => ['emoji' => '😐', 'label' => 'Okay'],
                    4 => ['emoji' => '🙂', 'label' => 'Good'],
                    5 => ['emoji' => '😁', 'label' => 'Great']
                ];
            @endphp

            @foreach($moods as $score => $data)
                <button type="submit" name="mood_score" value="{{ $score }}" 
                    class="flex flex-col items-center justify-center gap-4 p-4 md:p-6 rounded-3xl transition-all duration-300 group hover:-translate-y-2 
                    {{ $todayMoodScore == $score 
                        ? 'bg-gradient-to-b from-ocean-500/20 to-ocean-600/10 border-2 border-ocean-400/40 shadow-[0_0_30px_rgba(20,184,166,0.2)] scale-105' 
                        : 'bg-white/5 hover:bg-white/10 border border-white/5 hover:border-white/20 hover:shadow-[0_15px_30px_rgba(0,0,0,0.2)]' }}">
                    
                    <span class="text-4xl md:text-6xl transition-all 
                        {{ $todayMoodScore == $score ? 'scale-110 drop-shadow-[0_0_25px_rgba(45,212,191,0.6)] animate-pulse' : 'group-hover:scale-110 group-hover:drop-shadow-[0_0_20px_rgba(255,255,255,0.4)]' }}">
                        {{ $data['emoji'] }}
                    </span>
                    
                    <span class="text-xs md:text-sm font-medium tracking-wide transition-colors
                        {{ $todayMoodScore == $score ? 'text-ocean-300 font-bold' : 'text-gray-400 group-hover:text-white' }}">
                        {{ $data['label'] }}
                    </span>
                </button>
            @endforeach
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-10">
        <!-- Streak Widget (Glowing Container) -->
        <div class="bg-gradient-to-br from-ocean-900/40 to-indigo-900/30 backdrop-blur-3xl border border-white/10 hover:border-white/20 transition-colors duration-500 rounded-[2.5rem] p-8 md:p-12 shadow-[0_20px_50px_rgba(0,0,0,0.25)] flex items-center justify-between relative overflow-hidden group">
             <div class="absolute -top-16 -right-16 w-56 h-56 bg-ocean-400/20 rounded-full blur-3xl group-hover:bg-ocean-400/30 transition-colors duration-700"></div>
             
            <div class="relative z-10">
                <p class="text-ocean-200/60 font-medium tracking-[0.25em] text-xs md:text-sm mb-3 uppercase">Mood Streak</p>
                <div class="flex items-baseline gap-4">
                    <span class="text-6xl md:text-8xl font-black tracking-tighter text-white drop-shadow-[0_0_15px_rgba(255,255,255,0.2)]">{{ $streak }}</span>
                    <span class="text-ocean-200/80 font-medium text-xl md:text-2xl tracking-wide">Days</span>
                </div>
            </div>
            <div class="w-24 h-24 md:w-28 md:h-28 bg-white/5 backdrop-blur-md border border-white/10 rounded-full flex items-center justify-center relative z-10 shadow-[inset_0_2px_15px_rgba(255,255,255,0.05)] group-hover:scale-110 transition-transform duration-700">
                <span class="text-5xl md:text-6xl drop-shadow-[0_0_30px_rgba(251,146,60,0.6)] {{ $streak > 0 ? 'animate-pulse' : 'grayscale opacity-30' }}">🔥</span>
            </div>
        </div>

        <!-- Recent Journal Preview (Frost Glass) -->
        <div class="bg-deep-surface/30 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] p-8 md:p-12 hover:bg-deep-surface/50 transition-colors duration-500 flex flex-col justify-between group">
            @if($latestJournal)
                <div>
                    <div class="flex justify-between items-start mb-6">
                        <p class="text-[10px] font-bold text-ocean-300 uppercase tracking-[0.25em] bg-ocean-500/10 px-4 py-2 rounded-full border border-ocean-500/20 shadow-sm">Latest Sanctuary</p>
                        <span class="text-xs text-gray-400 font-medium pt-2 tracking-wide block">{{ $latestJournal->created_at->diffForHumans() }}</span>
                    </div>
                    <h4 class="text-2xl md:text-3xl font-bold text-white mb-4 tracking-tight line-clamp-1">"{{ $latestJournal->title }}"</h4>
                    <p class="text-gray-400/80 line-clamp-3 text-base md:text-lg leading-relaxed font-light">{{ Str::limit($latestJournal->body, 150) }}</p>
                </div>
            @else
                <div class="flex flex-col items-center justify-center h-full text-center py-10">
                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 font-medium">No journal entries yet.</p>
                    <a href="/journal" class="mt-4 text-ocean-400 text-sm hover:underline">Start your first sanctuary</a>
                </div>
            @endif
            
            @if($latestJournal)
                <div class="mt-8 pt-6 border-t border-white/5 flex justify-start">
                    <a href="/journal" class="text-base font-semibold text-ocean-300 hover:text-ocean-100 transition-colors inline-flex items-center gap-2 group/link">
                        Open sanctuary <span class="group-hover/link:translate-x-3 transition-transform duration-300">&rarr;</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
