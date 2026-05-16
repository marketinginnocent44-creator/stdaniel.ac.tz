<div class="executive-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-black text-executive-900 flex items-center gap-3">
            <i class="fas fa-exclamation-triangle text-brand"></i> Risk Registry
        </h3>
        <button class="text-[10px] font-bold text-brand uppercase hover:underline">Full Assessment</button>
    </div>
    
    <div class="space-y-4">
        @foreach($risks as $risk)
        <div class="p-4 border-l-4 rounded-r-2xl bg-white shadow-sm border-executive-100 
            @if($risk->severity == 'High') border-l-rose-500 
            @elseif($risk->severity == 'Medium') border-l-amber-500 
            @else border-l-emerald-500 @endif">
            <div class="flex justify-between items-start">
                <div>
                    <h4 class="text-sm font-black text-executive-800">{{ $risk->title }}</h4>
                    <p class="text-[10px] text-executive-500 uppercase font-bold tracking-wider mt-0.5">Area: {{ $risk->impact_area }}</p>
                </div>
                <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase
                    @if($risk->severity == 'High') bg-rose-50 text-rose-600 
                    @elseif($risk->severity == 'Medium') bg-amber-50 text-amber-600 
                    @else bg-emerald-50 text-emerald-600 @endif">
                    {{ $risk->severity }} RISK
                </span>
            </div>
            <div class="mt-4 flex gap-3">
                <button class="px-3 py-1.5 bg-slate-100 text-[9px] font-black rounded-lg hover:bg-executive-900 hover:text-white transition-all uppercase">Request Report</button>
                <button class="px-3 py-1.5 border border-rose-100 text-rose-600 text-[9px] font-black rounded-lg hover:bg-rose-600 hover:text-white transition-all uppercase">Escalate</button>
            </div>
        </div>
        @endforeach
    </div>
</div>
