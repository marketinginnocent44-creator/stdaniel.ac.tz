@extends('staff.layouts.exam-layout')

@section('header_title', 'Examination Dashboard')

@section('exam_content')
<div class="animate-fade-in">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-10">
        <!-- Total Exams -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-file-invoice text-xl"></i>
            </div>
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Exams</h3>
            <p class="text-2xl font-black text-slate-900">{{ $stats['total_exams'] }}</p>
        </div>

        <!-- Upcoming Exams -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Upcoming</h3>
            <p class="text-2xl font-black text-slate-900">{{ $stats['upcoming_exams'] }}</p>
        </div>

        <!-- Pending Results -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-check-double text-xl"></i>
            </div>
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pending Results</h3>
            <p class="text-2xl font-black text-slate-900">{{ $stats['pending_results'] }}</p>
        </div>

        <!-- Misconduct Cases -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-user-slash text-xl"></i>
            </div>
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Misconduct</h3>
            <p class="text-2xl font-black text-slate-900">{{ $stats['misconduct_cases'] }}</p>
        </div>

        <!-- Enrolled Students -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-sky-50 text-sky-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-user-check text-xl"></i>
            </div>
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Enrolled</h3>
            <p class="text-2xl font-black text-slate-900">{{ $stats['total_students'] }}</p>
        </div>

        <!-- Total Registered -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-12 h-12 bg-slate-50 text-slate-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-users text-xl"></i>
            </div>
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Registered</h3>
            <p class="text-2xl font-black text-slate-900">{{ $stats['total_registered'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Upcoming Schedules -->
        <div class="lg:col-span-2 space-y-6">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Upcoming Examination Schedule</h3>
                <a href="{{ route('staff.exam.timetable') }}" class="text-indigo-600 text-[10px] font-black uppercase tracking-widest hover:underline">View Full Timetable</a>
            </div>
            
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                            <th class="px-8 py-5">Date & Time</th>
                            <th class="px-8 py-5">Course / Subject</th>
                            <th class="px-8 py-5">Venue</th>
                            <th class="px-8 py-5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($upcoming_schedules as $schedule)
                        <tr class="group hover:bg-slate-50/50 transition-all">
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->exam_date->format('M d, Y') }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $schedule->start_time }} - {{ $schedule->end_time }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->subject ? $schedule->subject->name : 'General Exam' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $schedule->course->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $schedule->venue->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">Cap: {{ $schedule->venue->capacity }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight bg-sky-50 text-sky-600">
                                    {{ $schedule->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-10 text-center">
                                <div class="flex flex-col items-center opacity-30">
                                    <i class="fas fa-calendar-times text-4xl mb-4"></i>
                                    <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">No upcoming exams scheduled</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Exam Sessions -->
        <div class="space-y-6">
            <h3 class="text-xl font-black text-slate-900 tracking-tight">Recent Exam Sessions</h3>
            <div class="space-y-4">
                @forelse($recent_exams as $exam)
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-clipboard-check text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900">{{ $exam->name }}</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">{{ $exam->academic_year }} • S{{ $exam->semester }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight 
                        @if($exam->status == 'completed') bg-emerald-50 text-emerald-600 
                        @elseif($exam->status == 'published') bg-indigo-50 text-indigo-600
                        @else bg-slate-100 text-slate-400 @endif">
                        {{ $exam->status }}
                    </span>
                </div>
                @empty
                <div class="bg-slate-50/50 p-10 rounded-3xl border border-dashed border-slate-200 text-center">
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">No recent sessions</p>
                </div>
                @endforelse
                
                <a href="{{ route('staff.exam.create') }}" class="w-full bg-slate-900 text-white font-black py-5 rounded-2xl hover:shadow-xl transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                    <i class="fas fa-plus"></i> Create New Exam Session
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
