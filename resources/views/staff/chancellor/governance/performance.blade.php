<div class="executive-card p-6">
    <h3 class="text-xl font-black text-executive-900 mb-6 flex items-center gap-3">
        <i class="fas fa-chart-line text-brand"></i> Performance Snapshot
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($kpis as $kpi)
        <div class="p-5 rounded-3xl border border-slate-100 bg-slate-50/50 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <p class="text-[10px] font-black text-executive-400 uppercase tracking-widest">{{ $kpi->kpi_name }}</p>
                <div class="w-2.5 h-2.5 rounded-full 
                    @if($kpi->health_status == 'Green') bg-emerald-500 
                    @elseif($kpi->health_status == 'Yellow') bg-amber-500 
                    @else bg-rose-500 @endif"></div>
            </div>
            <div>
                <h4 class="text-3xl font-black text-executive-900">{{ $kpi->value }}</h4>
                <p class="text-[10px] text-executive-500 font-bold mt-1 uppercase">{{ $kpi->category }} Metrics</p>
            </div>
        </div>
        @endforeach
        
        <!-- Static placeholder for Staff Performance if not in DB -->
        @if($kpis->count() < 3)
        <div class="p-5 rounded-3xl border border-slate-100 bg-slate-50/50 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-4">
                <p class="text-[10px] font-black text-executive-400 uppercase tracking-widest">Staff Performance</p>
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
            </div>
            <div>
                <h4 class="text-3xl font-black text-executive-900">88.4</h4>
                <p class="text-[10px] text-executive-500 font-bold mt-1 uppercase">Institutional Index</p>
            </div>
        </div>
        @endif
    </div>
</div>
