@extends('staff.layouts.exam-layout')

@section('header_title', 'Individual Student Results')

@section('exam_content')
<div class="max-w-4xl animate-fade-in">
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Student Result Entry</h2>
            <p class="text-slate-500 font-medium mt-1">Enter marks for a specific student based on their registered studies.</p>
        </div>
        @if(isset($student))
        <a href="{{ route('staff.exam.results.student') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-2">
            <i class="fas fa-search"></i> New Search
        </a>
        @endif
    </div>

    @if(!isset($student))
    <!-- Search Form -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-12 text-center">
        <div class="max-w-md mx-auto">
            <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-2xl">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3 class="text-xl font-black text-slate-900 mb-2">Find Student</h3>
            <p class="text-slate-500 text-sm font-medium mb-10">Enter the student's registration number to fetch their available exam sessions.</p>
            
            <form action="{{ route('staff.exam.results.student.fetch') }}" method="POST" class="relative">
                @csrf
                <input type="text" name="registration_number" placeholder="e.g. SDC/2026/0001" required
                    class="w-full bg-slate-50 border-2 border-transparent focus:border-indigo-500/20 focus:bg-white rounded-2xl px-8 py-5 text-center text-lg font-bold text-slate-700 transition-all outline-none">
                <button type="submit" class="w-full mt-6 bg-slate-900 text-white py-5 rounded-2xl font-black hover:shadow-xl hover:-translate-y-1 transition-all">
                    Fetch Student Data
                </button>
            </form>
        </div>
    </div>
    @else
    <!-- Results Entry Form -->
    <div class="space-y-8">
        <!-- Student Info Card -->
        <div class="bg-indigo-600 rounded-[2.5rem] p-8 text-white flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-6 text-center md:text-left">
                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center text-3xl">
                    <i class="fas fa-id-card"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-black">{{ $student->full_name }}</h3>
                    <div class="flex flex-wrap gap-4 mt-2 justify-center md:justify-start">
                        <span class="text-xs font-bold bg-white/10 px-3 py-1 rounded-full uppercase tracking-widest">{{ $student->registration_number }}</span>
                        <span class="text-xs font-bold bg-white/10 px-3 py-1 rounded-full uppercase tracking-widest">{{ $student->course->name }}</span>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('staff.exam.results.student.store') }}" method="POST">
            @csrf
            <input type="hidden" name="registration_id" value="{{ $student->id }}">
            
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-50">
                    <h4 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em]">Available Exam Subjects</h4>
                </div>
                
                <div class="divide-y divide-slate-50">
                    @forelse($schedules as $index => $schedule)
                    <div class="p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 group hover:bg-slate-50/50 transition-all">
                        <div class="flex-1">
                            <div class="text-lg font-black text-slate-900">{{ $schedule->subject->name }}</div>
                            <div class="flex gap-4 mt-1">
                                <span class="text-[10px] font-black text-indigo-500 uppercase tracking-widest">{{ $schedule->exam->name }}</span>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $schedule->exam_date->format('M d, Y') }}</span>
                            </div>
                        </div>
                        <div class="w-full md:w-48">
                            <input type="hidden" name="results[{{ $index }}][exam_schedule_id]" value="{{ $schedule->id }}">
                            <div class="relative">
                                <input type="number" name="results[{{ $index }}][marks]" placeholder="0-100" min="0" max="100" step="0.1" required
                                    class="w-full bg-slate-50 border-none rounded-xl px-6 py-4 text-center font-black text-slate-700 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-300">MARKS</span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-20 text-center">
                        <p class="text-slate-400 font-bold uppercase tracking-widest">No active exam schedules found for this student's course.</p>
                    </div>
                    @endforelse
                </div>

                @if($schedules->count() > 0)
                <div class="p-8 bg-slate-50/50 border-t border-slate-50 flex justify-end">
                    <button type="submit" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black hover:shadow-xl hover:-translate-y-1 transition-all flex items-center gap-3">
                        <i class="fas fa-check-circle"></i> Submit All Results
                    </button>
                </div>
                @endif
            </div>
        </form>
    </div>
    @endif
</div>
@endsection
