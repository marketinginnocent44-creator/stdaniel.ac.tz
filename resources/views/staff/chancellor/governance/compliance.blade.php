<div class="executive-card p-6">
    <h3 class="text-xl font-black text-executive-900 mb-6 flex items-center gap-3">
        <i class="fas fa-shield-alt text-brand"></i> Compliance Status
    </h3>
    
    <div class="space-y-6">
        @foreach($complianceRecords as $record)
        <div>
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs font-bold text-executive-700 uppercase tracking-tight">{{ $record->title }}</span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full 
                        @if($record->status == 'Green') bg-emerald-500 
                        @elseif($record->status == 'Yellow') bg-amber-500 
                        @else bg-rose-500 @endif animate-pulse"></span>
                    <span class="text-[10px] font-black uppercase text-executive-500">{{ $record->status }}</span>
                </span>
            </div>
            <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full rounded-full 
                    @if($record->status == 'Green') bg-emerald-500 w-full
                    @elseif($record->status == 'Yellow') bg-amber-500 w-2/3
                    @else bg-rose-500 w-1/3 @endif"></div>
            </div>
            <div class="flex justify-between mt-2">
                <p class="text-[10px] text-executive-400 font-bold uppercase tracking-widest">{{ $record->category }}</p>
                <p class="text-[10px] text-executive-400 font-bold">DEADLINE: {{ $record->deadline->format('M Y') }}</p>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mt-8 p-4 bg-executive-900 text-white rounded-2xl">
        <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-1">Overall Compliance Score</p>
        <div class="flex items-end gap-2">
            <h4 class="text-3xl font-black">94.2%</h4>
            <span class="text-xs font-bold text-emerald-400 mb-1">+2.4% vs LY</span>
        </div>
    </div>
</div>
