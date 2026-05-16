@extends('staff.layouts.exam-layout')

@section('header_title', 'Performance Analytics')

@section('exam_content')
<div class="animate-fade-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Academic Performance Analytics</h2>
        <p class="text-slate-500 font-medium mt-1">Data-driven insights into student success and institutional performance.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-10">
        <!-- Pass/Fail Chart -->
        <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm">
            <h3 class="text-lg font-black text-slate-900 mb-8 flex items-center gap-2">
                <i class="fas fa-chart-pie text-emerald-500"></i> Pass vs Fail Distribution
            </h3>
            <div class="h-64 flex items-center justify-center bg-slate-50/50 rounded-3xl border border-dashed border-slate-200">
                <div class="text-center">
                    <div class="text-4xl font-black text-slate-300 mb-2">
                        @if($pass_fail->passes + $pass_fail->fails > 0)
                            {{ round(($pass_fail->passes / ($pass_fail->passes + $pass_fail->fails)) * 100) }}%
                        @else
                            0%
                        @endif
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Average Pass Rate</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-8">
                <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100">
                    <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Passes</p>
                    <p class="text-2xl font-black text-emerald-700">{{ $pass_fail->passes }}</p>
                </div>
                <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100">
                    <p class="text-[10px] font-black text-rose-600 uppercase tracking-widest mb-1">Fails</p>
                    <p class="text-2xl font-black text-rose-700">{{ $pass_fail->fails }}</p>
                </div>
            </div>
        </div>

        <!-- GPA Trends -->
        <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm">
            <h3 class="text-lg font-black text-slate-900 mb-8 flex items-center gap-2">
                <i class="fas fa-chart-line text-indigo-500"></i> GPA Performance Trends
            </h3>
            <div class="h-64 flex items-end justify-between px-4 pb-4 bg-slate-50/50 rounded-3xl border border-dashed border-slate-200 gap-2">
                @foreach($gpa_trends as $trend)
                <div class="flex-1 flex flex-col items-center gap-2">
                    <div class="w-full bg-indigo-500 rounded-t-xl" style="height: {{ ($trend->avg_gpa / 5.0) * 100 }}%"></div>
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-tighter">{{ $trend->month }}</span>
                </div>
                @endforeach
                @if($gpa_trends->isEmpty())
                <div class="w-full h-full flex items-center justify-center text-slate-300 font-bold uppercase tracking-widest text-xs">No trend data available</div>
                @endif
            </div>
            <p class="text-[10px] text-slate-400 font-bold text-center mt-6 uppercase tracking-widest">Historical GPA average across all departments</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Course Performance -->
        <div class="lg:col-span-2 bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-slate-50">
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <i class="fas fa-graduation-cap text-sky-500"></i> Course Performance Ranking
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                            <th class="px-8 py-5">Course Name</th>
                            <th class="px-8 py-5">Avg. Marks</th>
                            <th class="px-8 py-5">Performance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($course_performance as $course)
                        <tr class="group hover:bg-slate-50/50 transition-all">
                            <td class="px-8 py-6 text-sm font-bold text-slate-900">{{ $course->name }}</td>
                            <td class="px-8 py-6">
                                <div class="text-lg font-black text-slate-800">{{ round($course->avg_marks, 1) }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="w-full max-w-[150px] h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-sky-500" style="width: {{ $course->avg_marks }}%"></div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Students at risk -->
        <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm">
            <h3 class="text-lg font-black text-rose-600 mb-6 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle"></i> Students at Risk
            </h3>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-8">Students with GPA below 2.0</p>
            
            <div class="space-y-4">
                @forelse($at_risk as $risk)
                <div class="p-4 bg-rose-50 rounded-2xl border border-rose-100 flex items-center justify-between group hover:bg-rose-100 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-rose-500 shadow-sm">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-slate-900">{{ $risk->student->first_name }} {{ $risk->student->last_name }}</h4>
                            <p class="text-[9px] text-rose-600 font-bold uppercase tracking-tight">{{ $risk->student->student_id }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-black text-rose-700">{{ round($risk->gpa, 2) }}</div>
                        <p class="text-[8px] text-rose-400 font-black uppercase tracking-tighter">GPA</p>
                    </div>
                </div>
                @empty
                <div class="py-10 text-center text-slate-300 font-bold uppercase tracking-widest text-xs">No students currently at risk</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
