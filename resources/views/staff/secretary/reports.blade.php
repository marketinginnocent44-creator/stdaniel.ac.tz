@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Institutional Analytics</h2>
            <p class="text-slate-500 font-medium mt-1">Registry Data Insights • Enrollment Trends & Operational Metrics.</p>
        </div>
    </div>

    <!-- Filter and Export Bar -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-8 mb-12 transition-all hover:shadow-md">
        <div class="flex flex-col lg:flex-row justify-between gap-10">
            <form method="GET" class="flex flex-col md:flex-row gap-6 flex-grow items-end">
                <div class="flex-1 w-full md:w-auto">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Observation Start</label>
                    <input type="date" name="date_from" value="{{ request('date_from', date('Y-01-01')) }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold transition-all outline-none text-slate-700">
                </div>
                <div class="flex-1 w-full md:w-auto">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Observation End</label>
                    <input type="date" name="date_to" value="{{ request('date_to', date('Y-12-31')) }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold transition-all outline-none text-slate-700">
                </div>
                <div class="flex items-end mt-4 md:mt-0">
                    <button type="submit" class="w-full md:w-auto px-10 py-4 bg-slate-900 hover:bg-black text-white text-[10px] font-black rounded-2xl transition-all shadow-xl hover:shadow-black/20 flex items-center justify-center gap-3 uppercase tracking-widest">
                        <i class="fas fa-sync-alt"></i> Synchronize
                    </button>
                </div>
            </form>

            <div class="flex items-end mt-4 lg:mt-0 lg:border-l border-slate-50 lg:pl-10">
                <a href="{{ route('staff.secretary.report.export') }}?type=students" class="w-full md:w-auto px-10 py-4 bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-black rounded-2xl transition-all shadow-xl shadow-emerald-200/50 flex items-center justify-center gap-3 whitespace-nowrap uppercase tracking-widest">
                    <i class="fas fa-file-csv"></i> Export Registry
                </a>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-10">
        <!-- Admissions by Month -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden flex flex-col h-full transition-all hover:shadow-md">
            <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
                <h4 class="font-black text-slate-900 text-xs uppercase tracking-widest flex items-center gap-3">
                    <i class="fas fa-chart-line text-blue-600"></i> Temporal Distribution
                </h4>
            </div>
            <div class="p-10 flex-grow flex items-center justify-center">
                <div class="w-full grid grid-cols-1 gap-6">
                    @forelse($admissionsData as $data)
                    @php
                        $monthName = date("F", mktime(0, 0, 0, $data->month, 10));
                        $percentage = min(($data->count / 50) * 100, 100); 
                    @endphp
                    <div class="mb-2">
                        <div class="flex justify-between text-[10px] font-black text-slate-500 mb-2 uppercase tracking-widest">
                            <span>{{ $monthName }}</span>
                            <span class="text-blue-600">{{ $data->count }} SIGNALED</span>
                        </div>
                        <div class="w-full bg-slate-50 rounded-full h-3 border border-slate-100">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-full rounded-full transition-all duration-1000" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <i class="fas fa-chart-bar text-6xl text-slate-50 mb-6"></i>
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Insufficient Temporal Data</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Application Status -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden flex flex-col h-full transition-all hover:shadow-md">
            <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
                <h4 class="font-black text-slate-900 text-xs uppercase tracking-widest flex items-center gap-3">
                    <i class="fas fa-chart-pie text-indigo-600"></i> Registry State Matrix
                </h4>
            </div>
            <div class="p-10 flex-grow flex items-center justify-center">
                <div class="grid grid-cols-2 gap-6 w-full">
                    @forelse($statusData as $data)
                    @php
                        $statusColors = [
                            'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-100 shadow-emerald-50',
                            'pending' => 'bg-amber-50 text-amber-700 border-amber-100 shadow-amber-50',
                            'rejected' => 'bg-rose-50 text-rose-700 border-rose-100 shadow-rose-50'
                        ];
                        $defaultColor = 'bg-slate-50 text-slate-600 border-slate-100';
                        $colorClass = $statusColors[strtolower($data->status)] ?? $defaultColor;
                    @endphp
                    <div class="flex flex-col p-6 rounded-[2rem] border shadow-sm {{ $colorClass }} transition-all hover:scale-105">
                        <span class="uppercase text-[9px] font-black tracking-widest mb-3 opacity-80">{{ $data->status }} ARCHIVE</span>
                        <span class="text-4xl font-black tracking-tighter">{{ $data->count }}</span>
                    </div>
                    @empty
                    <div class="col-span-2 text-center py-12">
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Protocol Null</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    
    <!-- Program Distribution Table -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-md">
        <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
            <h4 class="font-black text-slate-900 text-xs uppercase tracking-widest flex items-center gap-3">
                <i class="fas fa-graduation-cap text-emerald-500"></i> Institutional Program Saturation
            </h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-slate-50">
                        <th class="py-5 px-10 text-[9px] font-black text-slate-400 uppercase tracking-widest">Academic Program</th>
                        <th class="py-5 px-10 text-[9px] font-black text-slate-400 uppercase tracking-widest w-44 text-right pr-20">Registry Count</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($coursesData as $data)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="py-6 px-10 font-black text-slate-800 text-xs uppercase tracking-tight">{{ $data->course->name ?? 'GENERAL ENROLLMENT' }}</td>
                        <td class="py-6 px-10 text-right pr-20">
                            <span class="text-blue-600 font-black text-lg tracking-tighter">{{ $data->count }}</span>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-2">Verified</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="py-16 text-center">
                            <i class="fas fa-folder-open text-6xl text-slate-50 mb-6"></i>
                            <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Registry Void</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection