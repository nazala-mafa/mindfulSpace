<x-layouts.app>
    <div class="mb-12 mt-4 flex justify-between items-end">
        <div>
            <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight">Results History</h2>
            <p class="mt-4 text-ocean-100/70 text-lg font-light max-w-3xl leading-relaxed">
                Track your progress over time. Consistent monitoring helps identify patterns and improvements in your mental well-being.
            </p>
        </div>
        <a href="{{ route('assessments.index') }}" class="px-6 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-2xl text-white text-xs font-bold uppercase tracking-[0.2em] transition-all flex items-center gap-3">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Take New Assessment
        </a>
    </div>

    @if($results->isEmpty())
        <div class="bg-deep-surface/20 backdrop-blur-3xl rounded-[2.5rem] p-12 text-center border border-white/5">
            <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6 border border-white/10">
                <svg class="w-10 h-10 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">No results yet</h3>
            <p class="text-gray-400 font-light mb-8">You haven't completed any assessments yet. Start your journey today.</p>
            <a href="{{ route('assessments.index') }}" class="inline-block px-10 py-4 bg-white text-deep-base font-bold text-sm uppercase tracking-widest rounded-2xl hover:bg-gray-200 transition-all shadow-xl">
                View Assessments
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($results as $result)
                <div class="bg-deep-surface/20 hover:bg-deep-surface/30 backdrop-blur-xl rounded-3xl p-6 md:p-8 border border-white/5 hover:border-white/10 transition-all group flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 rounded-2xl bg-white/5 flex flex-col items-center justify-center border border-white/10 group-hover:bg-white/10 transition-colors">
                            <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-tighter">{{ $result->created_at->format('M') }}</span>
                            <span class="text-2xl font-black text-white leading-none">{{ $result->created_at->format('d') }}</span>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-1">{{ $result->assessment->name }}</h3>
                            <div class="flex items-center gap-3">
                                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">{{ $result->created_at->format('g:i A') }}</span>
                                <span class="w-1 h-1 rounded-full bg-white/10"></span>
                                <span class="text-[10px] font-bold text-ocean-300 uppercase tracking-widest">Score: {{ $result->total_score }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <div class="text-right hidden md:block">
                            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-1">Severity</p>
                            <p class="text-lg font-bold text-white">{{ $result->severity_label }}</p>
                        </div>
                        <div class="px-6 py-3 rounded-2xl bg-white/5 border border-white/10 text-white text-xs font-bold uppercase tracking-widest group-hover:bg-white/10 transition-all md:min-w-32 text-center block md:hidden">
                            {{ $result->severity_label }}
                        </div>
                    </div>
                </div>
            @endforeach
            
            <div class="mt-8">
                {{ $results->links() }}
            </div>
        </div>
    @endif
</x-layouts.app>
