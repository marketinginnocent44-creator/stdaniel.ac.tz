@extends('staff.layouts.exam-layout')

@section('header_title', 'Create Examination Session')

@section('exam_content')
<div class="animate-fade-in max-w-3xl">
    <div class="mb-10">
        <a href="{{ route('staff.exam.manage') }}" class="text-slate-400 hover:text-slate-900 transition-colors flex items-center gap-2 text-sm font-bold uppercase tracking-widest mb-4">
            <i class="fas fa-arrow-left"></i> Back to Sessions
        </a>
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">New Exam Session</h2>
        <p class="text-slate-500 font-medium mt-1">Initialize a new period for academic evaluations.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <form action="{{ route('staff.exam.store') }}" method="POST" class="p-10 space-y-8">
            @csrf
            
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Session Name</label>
                <input type="text" name="name" required placeholder="e.g. End of Semester 1 Exams 2026" 
                    class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Exam Type</label>
                    <select name="type" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none appearance-none">
                        <option value="test 1">test 1</option>
                        <option value="test 2">test 2</option>
                        <option value="semister exam">semister exam</option>
                        <option value="supprimentary examination">supprimentary examination</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Academic Year</label>
                    <input type="text" name="academic_year" required placeholder="2025/2026" 
                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Semester</label>
                    <select name="semester" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none appearance-none">
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                    </select>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-50 flex gap-4">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-black py-5 rounded-2xl hover:shadow-2xl transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                    <i class="fas fa-save"></i> Create Session
                </button>
                <a href="{{ route('staff.exam.manage') }}" class="px-10 bg-slate-50 text-slate-400 font-black py-5 rounded-2xl hover:bg-slate-100 transition-all uppercase tracking-widest text-xs flex items-center justify-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
