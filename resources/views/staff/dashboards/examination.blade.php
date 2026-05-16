@extends('staff.layouts.secretary-layout')

@section('header_title', 'Examination Office Dashboard')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Examination & Assessment Hub</h2>
        <p class="text-slate-500 font-medium mt-1">Manage grading, exam scheduling, and student performance records.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-file-invoice"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Upcoming Exams</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['upcoming_exams'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Next 30 days</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-clock"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Results Pending</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['results_pending'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Awaiting moderation</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-sky-50 text-sky-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-user-graduate"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Students Assessed</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total_students'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Active academic cycle</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-print"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Transcripts</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['unprocessed_transcripts'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Pending printing</p>
        </div>
    </div>

    <!-- Quick Tools -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <button class="p-8 bg-white rounded-[32px] border border-slate-200 shadow-lg hover:border-brand transition-all text-center">
            <i class="fas fa-calendar-plus text-3xl text-brand mb-4"></i>
            <h4 class="font-black text-slate-900">Exam Timetable</h4>
            <p class="text-xs text-slate-500 mt-1">Schedule new assessments</p>
        </button>
        <button class="p-8 bg-white rounded-[32px] border border-slate-200 shadow-lg hover:border-brand transition-all text-center">
            <i class="fas fa-edit text-3xl text-brand mb-4"></i>
            <h4 class="font-black text-slate-900">Upload Results</h4>
            <p class="text-xs text-slate-500 mt-1">Bulk marks entry</p>
        </button>
        <button class="p-8 bg-white rounded-[32px] border border-slate-200 shadow-lg hover:border-brand transition-all text-center">
            <i class="fas fa-award text-3xl text-brand mb-4"></i>
            <h4 class="font-black text-slate-900">Generate Certs</h4>
            <p class="text-xs text-slate-500 mt-1">Issue official documents</p>
        </button>
    </div>
</div>
@endsection
