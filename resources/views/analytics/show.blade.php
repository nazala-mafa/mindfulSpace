<x-layouts.app>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 mt-4 z-10 relative">
        <div>
            <a href="{{ route('analytics.history') }}" class="inline-flex items-center gap-2 text-ocean-400 hover:text-ocean-300 font-bold text-xs uppercase tracking-widest mb-4 group transition-colors no-print">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to History
            </a>
            <div class="flex items-center gap-4 mb-2">
                <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">{{ $result->assessment->name }} Result</h2>
                <span class="px-3 py-1 bg-gradient-to-br from-ocean-500/10 to-ocean-500/20 text-ocean-400 border border-ocean-500/20 rounded-full text-[10px] font-black uppercase tracking-[0.2em] shadow-sm transform translate-y-1 mt-2 hidden sm:inline-block">Clinical Report</span>
            </div>
            <p class="mt-2 text-ocean-100/70 text-lg font-light tracking-wide">Taken on {{ $result->created_at->format('F d, Y') }} at {{ $result->created_at->format('g:i A') }}</p>
        </div>
        
        <div class="flex gap-4">
             <button onclick="window.print()" class="px-6 py-4 bg-white/5 hover:bg-white/10 border border-white/10 text-white rounded-[1.5rem] font-bold text-sm tracking-widest uppercase shadow-[0_5px_25px_rgba(0,0,0,0.2)] flex items-center justify-center gap-3 transition-all hover:-translate-y-1 active:translate-y-0 group no-print">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-ocean-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print Report
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10 relative z-10">
        <!-- Main Score Card -->
        <div class="bg-deep-surface/20 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2)] relative overflow-hidden group hover:border-white/20 transition-all lg:col-span-1 flex flex-col items-center justify-center text-center">
            @php 
                $severityColor = match(true) {
                    str_contains($result->severity_label, 'Severe') || str_contains($result->severity_label, 'High') => 'rose',
                    str_contains($result->severity_label, 'Moderate') => 'yellow',
                    default => 'emerald'
                };
            @endphp
            <div class="absolute inset-0 bg-gradient-to-b from-{{ $severityColor }}-500/10 to-transparent opacity-50 pointer-events-none group-hover:opacity-80 transition-opacity duration-700"></div>
            
            <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.4em] mb-6">Aggregate Wellness Score</p>
            <h3 class="text-8xl font-black text-white mb-2 drop-shadow-[0_0_20px_rgba(255,255,255,0.1)] relative z-10">{{ $result->total_score }}</h3>
            
            <div class="mt-8 px-8 py-2.5 bg-{{ $severityColor }}-500/10 border border-{{ $severityColor }}-500/30 rounded-full relative z-10 shadow-[0_0_20px_rgba(var(--tw-color-{{ $severityColor }}-500),0.1)]">
                <span class="text-{{ $severityColor }}-400 font-black text-xs uppercase tracking-[0.25em]">{{ $result->severity_label }}</span>
            </div>
            
            <p class="text-gray-400 font-light text-sm mt-10 leading-relaxed relative z-10 max-w-xs mx-auto">
                {{ $result->assessment->description ?? "This score interprets the severity of clinical symptoms based on your responses." }}
            </p>
        </div>

        <!-- Breakdown Answers -->
        <div class="bg-deep-surface/30 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.2)] lg:col-span-2 flex flex-col min-h-[600px] h-fit group/breakdown">
            <h3 class="font-bold text-xs uppercase tracking-[0.3em] text-gray-400 mb-8 border-b border-white/5 pb-6 shrink-0 flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-ocean-400 animate-pulse"></span>
                Response Breakdown
            </h3>
            
            <div class="flex flex-col gap-5 overflow-y-auto pr-4 pb-4 custom-scrollbar">
                @foreach($result->assessment->questions as $index => $question)
                    @php 
                        $userScore = $result->answers[$question->id] ?? null;
                        $optionText = 'Not answered';
                        foreach($question->options as $option) {
                            if($option['score'] == $userScore) {
                                $optionText = $option['text'];
                                break;
                            }
                        }
                        
                        $scoreColor = match(true) {
                            $userScore >= 3 => 'rose',
                            $userScore >= 2 => 'yellow',
                            default => 'ocean'
                        };
                    @endphp
                    <div class="flex flex-col md:flex-row md:items-start justify-between p-6 bg-white/5 rounded-3xl hover:bg-white/[0.08] transition-all border border-white/5 gap-6 group/item relative overflow-hidden">
                        <div class="absolute inset-y-0 left-0 w-1 bg-{{ $scoreColor }}-500/40 opacity-0 group-hover/item:opacity-100 transition-opacity"></div>
                        <div class="flex-1">
                            <span class="text-[9px] font-black text-gray-500 uppercase tracking-[0.3em] mb-3 block">Question {{ $index + 1 }}</span>
                            <p class="text-gray-200 text-lg font-light leading-relaxed tracking-wide">{{ $question->question_text }}</p>
                        </div>
                        <div class="flex items-center justify-between md:justify-end gap-8 md:min-w-[280px]">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-widest text-right whitespace-nowrap">{{ $optionText }}</span>
                            <div class="relative">
                                <span class="text-2xl font-black text-white bg-white/10 w-14 h-14 flex items-center justify-center rounded-2xl shadow-[inset_0_2px_15px_rgba(255,255,255,0.05)] border border-white/5 transition-transform group-hover/item:scale-110">
                                    +{{ $userScore }}
                                </span>
                                @if($userScore >= 3)
                                    <span class="absolute -top-1 -right-1 flex h-4 w-4">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-4 w-4 bg-rose-500"></span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 212, 191, 0.3); }
        @media print {
            .no-print, button { display: none !important; }
            body, html { background: white !important; color: black !important; margin: 0; padding: 0; width: 100%; height: auto !important; }
            .md\:pl-64 { padding-left: 0 !important; }
            main { padding: 0 !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
            
            /* Reset Grid/Flex for Print */
            .grid { display: block !important; }
            .bg-deep-surface\/20, .bg-deep-surface\/30, .bg-white\/5 { background: transparent !important; border: 1px solid #eee !important; color: black !important; box-shadow: none !important; backdrop-filter: none !important; margin-bottom: 2rem; }
            .text-white, .text-gray-100, .text-gray-200, .text-gray-300, .text-ocean-100\/70 { color: black !important; }
            .text-gray-400, .text-gray-500, .text-gray-600 { color: #666 !important; }
            
            /* Fix Scrolling/Height Issues */
            .overflow-y-auto { overflow: visible !important; height: auto !important; min-height: auto !important; }
            .h-\[600px\], .min-h-\[600px\], .h-fit { height: auto !important; min-height: auto !important; }
            
            /* Question Item Formatting */
            .group\/item { display: block !important; border-bottom: 1px solid #eee !important; padding: 1.5rem 0 !important; page-break-inside: avoid; break-inside: avoid; }
            .flex-col.md\:flex-row { display: flex !important; flex-direction: row !important; align-items: flex-start !important; }
            
            /* Hide Decoration */
            [class*="blur-"], [class*="animate-"], [class*="shadow-"], .absolute.inset-0.bg-gradient-to-b { display: none !important; }
            
            /* Page Break Control */
            .lg\:col-span-1, .lg\:col-span-2 { page-break-inside: avoid; break-inside: avoid; }
            h2, h3 { page-break-after: avoid; break-after: avoid; color: black !important; }
        }
    </style>
    @endpush
</x-layouts.app>
