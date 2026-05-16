@extends('staff.layouts.teacher-layout')

@section('header_title', 'Teacher Dashboard')

@section('teacher_content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Left Column: Stats & Subjects -->
    <div class="lg:col-span-2 space-y-10">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-book-reader text-2xl"></i>
                </div>
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">My Subjects</h3>
                <p class="text-3xl font-black text-slate-900">{{ $stats['my_subjects'] }}</p>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-user-graduate text-2xl"></i>
                </div>
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Students</h3>
                <p class="text-3xl font-black text-slate-900">{{ $stats['total_students'] }}</p>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-md transition-all group">
                <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-spinner text-2xl"></i>
                </div>
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pending Results</h3>
                <p class="text-3xl font-black text-slate-900">{{ $stats['pending_results'] }}</p>
            </div>
        </div>

        <!-- My Teaching Schedule -->
        <div class="space-y-6">
            <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
                <i class="fas fa-calendar-alt text-indigo-600"></i>
                My Teaching Assignments
            </h3>
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                            <th class="px-8 py-6">Subject / Course</th>
                            <th class="px-8 py-6">Day & Time</th>
                            <th class="px-8 py-6">Venue</th>
                            <th class="px-8 py-6">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($mySchedules as $schedule)
                        <tr class="group hover:bg-slate-50/50 transition-all">
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->subject->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $schedule->course->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ ucfirst($schedule->day_of_week) }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $schedule->start_time }} - {{ $schedule->end_time }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $schedule->venue }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <a href="{{ route('staff.teacher.students', ['subject_id' => $schedule->subject_id]) }}" class="text-indigo-600 hover:text-indigo-800 text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                    View Students
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center text-slate-400">
                                <i class="fas fa-calendar-times text-4xl mb-4 block opacity-20"></i>
                                <span class="text-sm font-bold uppercase tracking-widest">No teaching schedules assigned yet</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Announcements -->
    <div class="space-y-10">
        <h3 class="text-xl font-black text-slate-900 tracking-tight flex items-center gap-3">
            <i class="fas fa-bullhorn text-rose-600"></i>
            Institutional Notices
        </h3>
        <div class="space-y-4">
            @forelse($announcements as $announcement)
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-all group relative overflow-hidden">
                <div class="flex gap-4 relative z-10">
                    <div class="w-12 h-12 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-all">
                        <i class="fas fa-info-circle text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 leading-tight mb-1">{{ $announcement->title }}</h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-3">{{ $announcement->created_at->format('M d, Y') }}</p>
                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $announcement->content }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-slate-50/50 p-10 rounded-[2.5rem] border border-dashed border-slate-200 text-center">
                <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">No announcements</p>
            </div>
            @endforelse
        </div>

        <!-- Quick Links -->
        <div class="bg-indigo-600 rounded-[2.5rem] p-8 text-white">
            <h4 class="text-lg font-black mb-6">Quick Actions</h4>
            <div class="grid gap-4">
                <a href="{{ route('staff.teacher.results') }}" class="flex items-center gap-4 bg-white/10 hover:bg-white/20 p-4 rounded-2xl transition-all">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-plus"></i>
                    </div>
                    <span class="text-sm font-bold">Submit New Results</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
