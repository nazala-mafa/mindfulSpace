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
            <a href="{{ route('analytics.export') }}" class="px-6 py-3 bg-white/5 border border-white/10 text-white rounded-xl text-sm font-medium hover:bg-white/10 transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download CSV
            </a>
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
            @forelse($results as $result)
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center px-6 py-5 hover:bg-white/5 border border-transparent hover:border-white/5 rounded-2xl transition-all group">
                    <div class="col-span-1 md:col-span-3 text-sm font-medium text-gray-300">
                        {{ $result->created_at->format('M d, Y') }}
                        <span class="block md:inline md:ml-1 text-[10px] text-gray-500 font-bold uppercase tracking-widest">{{ $result->created_at->format('g:i A') }}</span>
                    </div>
                    <div class="col-span-1 md:col-span-4">
                        <span class="inline-flex items-center gap-2 bg-ocean-500/10 border border-ocean-500/20 text-ocean-300 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-[0.2em] shadow-sm">
                            {{ $result->assessment->name }}
                        </span>
                    </div>
                    <div class="col-span-1 md:col-span-2 flex flex-row md:flex-col items-center md:items-start gap-4 md:gap-0">
                        <span class="text-xl font-bold text-white">{{ $result->total_score }}<span class="text-xs text-gray-500 font-normal ml-0.5">/{{ $result->assessment->slug === 'phq-9' ? 27 : ($result->assessment->slug === 'gad-7' ? 21 : 40) }}</span></span>
                        <span class="text-[9px] tracking-widest uppercase font-black mt-1
                            @if(str_contains($result->severity_label, 'Severe') || str_contains($result->severity_label, 'High'))
                                text-rose-500
                            @elseif(str_contains($result->severity_label, 'Moderate'))
                                text-yellow-500
                            @else
                                text-emerald-400
                            @endif
                        ">{{ $result->severity_label }}</span>
                    </div>
                    <div class="col-span-1 md:col-span-3 text-left md:text-right mt-2 md:mt-0">
                        <a href="{{ route('analytics.show', $result->id) }}" class="text-ocean-400 hover:text-white text-xs font-bold uppercase tracking-widest transition-all flex items-center md:justify-end gap-2 w-full md:opacity-0 group-hover:opacity-100 group-hover:translate-x-1">
                            View Details <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                @if(!$loop->last)
                    <div class="px-4 py-1"><div class="h-px bg-white/5 w-full"></div></div>
                @endif
            @empty
                <div class="p-20 text-center flex flex-col items-center gap-6">
                    <div class="w-20 h-20 rounded-full bg-white/5 border border-white/5 flex items-center justify-center">
                        <svg class="w-10 h-10 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <p class="text-gray-500 italic font-light">No assessment history found.</p>
                </div>
            @endforelse
        </div>
    </div>
    
    <div class="mt-8">
        {{ $results->links() }}
    </div>
</x-layouts.app>
