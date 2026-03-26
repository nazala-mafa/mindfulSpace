<x-layouts.app>
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 mt-4">
        <div>
            <h2 class="text-4xl md:text-5xl font-bold text-white tracking-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.1)]">Sanctuary Journal</h2>
            <p class="mt-4 text-ocean-100/70 text-lg md:text-xl font-light">A completely private, secure space for your thoughts.</p>
        </div>
        <button class="md:hidden px-6 py-4 bg-ocean-500 hover:bg-ocean-400 text-deep-base rounded-[1.5rem] font-bold text-base w-full shadow-[0_5px_25px_rgba(20,184,166,0.3)]">Write New Entry</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 relative">
        <!-- Left: Past Entries (4 columns width) -->
        <div class="lg:col-span-5 flex flex-col gap-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-ocean-200 uppercase tracking-[0.2em] text-xs drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]">Recent Entries</h3>
                <span class="text-[10px] text-ocean-400 font-bold bg-white/5 border border-white/10 px-3 py-1.5 rounded-full tracking-widest uppercase">12 Total</span>
            </div>
            
            <button class="group w-full text-left bg-deep-surface/30 backdrop-blur-xl p-6 rounded-[2rem] border border-ocean-500/30 hover:bg-ocean-500/10 shadow-[0_10px_30px_rgba(0,0,0,0.2),inset_0_2px_10px_rgba(20,184,166,0.1)] transition-all duration-300">
                <div class="flex justify-between items-center mb-4 border-b border-white/5 pb-4">
                    <span class="text-xs font-black text-white uppercase tracking-[0.2em]">Oct 24</span>
                    <span class="text-[9px] font-bold text-ocean-300 bg-ocean-500/10 px-2 py-1.5 rounded-md uppercase tracking-[0.2em]">Morning</span>
                </div>
                <h4 class="font-medium text-white mb-2 text-lg">Feeling anxious about project</h4>
                <p class="text-sm text-gray-500 line-clamp-2 leading-relaxed font-light">Woke up with my heart racing today. The deadline is approaching rapidly and I feel unprepared for the presentation.</p>
            </button>
            
            <button class="group w-full text-left bg-deep-surface/20 hover:bg-deep-surface/40 backdrop-blur-xl p-6 rounded-[2rem] border border-white/5 hover:border-white/10 shadow-[0_5px_15px_rgba(0,0,0,0.1)] transition-all duration-300">
                <div class="flex justify-between items-center mb-4 border-b border-white/5 pb-4">
                    <span class="text-xs font-black text-gray-400 group-hover:text-gray-200 transition-colors uppercase tracking-[0.2em]">Oct 22</span>
                    <span class="text-[9px] font-bold text-gray-500 bg-white/5 px-2 py-1.5 rounded-md uppercase tracking-[0.2em]">Evening</span>
                </div>
                <h4 class="font-medium text-gray-300 mb-2 group-hover:text-white transition-colors text-lg">A surprisingly good day</h4>
                <p class="text-sm text-gray-500 line-clamp-2 leading-relaxed font-light">Took the dog to the park and actually unplugged for a few hours. I feel so much lighter right now than yesterday.</p>
            </button>
            
             <a href="{{ route('journal.history') }}" class="w-full py-4 mt-4 text-xs font-bold uppercase tracking-[0.2em] text-gray-500 hover:text-white border border-dashed border-white/10 hover:border-white/30 rounded-[2rem] hover:bg-white/5 transition-colors block text-center">
                View All History
            </a>
        </div>

        <!-- Right: New Entry Editor (Focus Mode cinematic glass) -->
        <div class="lg:col-span-7 hidden lg:block">
            <div class="bg-deep-surface/20 backdrop-blur-[40px] rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.3),inset_0_2px_15px_rgba(255,255,255,0.05)] border border-white/10 overflow-hidden flex flex-col h-[750px] relative">
                
                <!-- Focus light ring overlay -->
                <div class="absolute inset-0 bg-gradient-to-b from-ocean-500/5 to-transparent pointer-events-none"></div>

                <!-- Prompt Banner -->
                <div class="relative bg-white/5 p-8 border-b border-white/5">
                    <div class="absolute top-0 right-0 p-6 opacity-10">
                        <svg class="w-20 h-20 text-ocean-400" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    </div>
                    <span class="text-[10px] font-bold text-ocean-400 uppercase tracking-[0.3em] block mb-3 drop-shadow-[0_0_8px_rgba(45,212,191,0.5)]">Daily Reflection Prompt</span>
                    <h3 class="text-2xl font-light text-white leading-relaxed pr-10">What is one boundary you could set today to protect your peace?</h3>
                </div>
                
                <div class="p-10 flex-1 flex flex-col gap-6 bg-transparent shrink z-10 w-full">
                    <input type="text" placeholder="Title your entry (Optional)" class="w-full text-4xl font-bold border-0 border-b border-white/5 focus:border-ocean-500 focus:ring-0 px-0 pb-4 text-white placeholder:text-gray-600 transition-colors bg-transparent" />
                    
                    <textarea placeholder="Start writing here... the world will fade away." class="w-full h-full flex-1 border-0 focus:ring-0 px-0 resize-none text-gray-300 placeholder:text-gray-600 leading-[2] font-light text-xl bg-transparent focus:text-white transition-colors"></textarea>
                </div>
                
                <div class="px-10 py-6 bg-black/20 border-t border-white/5 flex justify-between items-center z-10 backdrop-blur-md">
                    <div class="flex items-center gap-2 text-[10px] font-bold text-ocean-400 tracking-[0.2em] uppercase bg-ocean-500/10 px-4 py-2.5 rounded-full border border-ocean-500/20 shadow-[0_0_10px_rgba(20,184,166,0.1)]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Saved to vault
                    </div>
                    <button class="px-8 py-4 bg-white hover:bg-gray-200 text-deep-base font-bold uppercase tracking-widest text-sm rounded-2xl transition-all shadow-[0_5px_20px_rgba(255,255,255,0.1)] hover:shadow-[0_5px_30px_rgba(255,255,255,0.2)] hover:-translate-y-1">
                        Seal Entry
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
