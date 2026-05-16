@extends('staff.layouts.exam-layout')

@section('header_title', 'Upload Results')

@section('exam_content')
<div class="animate-fade-in max-w-2xl mx-auto">
    <div class="mb-10 text-center">
        <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-[2rem] flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-cloud-upload-alt text-3xl"></i>
        </div>
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Bulk Marks Upload</h2>
        <p class="text-slate-500 font-medium mt-1">Upload student marks using a standard Excel or CSV template.</p>
    </div>

    <div class="bg-white rounded-[3rem] border border-slate-100 shadow-xl overflow-hidden">
        <form action="{{ route('staff.exam.results.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-8">
            @csrf
            
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 text-center">Step 1: Select Examination Session</label>
                <select name="exam_schedule_id" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none appearance-none">
                    <option value="" disabled selected>Choose an exam schedule...</option>
                    @foreach($schedules as $schedule)
                    <option value="{{ $schedule->id }}">{{ $schedule->exam->name }} - {{ $schedule->subject ? $schedule->subject->name : 'General Exam' }} ({{ $schedule->exam_date->format('M d, Y') }})</option>
                    @endforeach
                </select>
            </div>

            <div class="relative group">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 text-center">Step 2: Upload Data File</label>
                <div class="border-2 border-dashed border-slate-200 rounded-[2.5rem] p-12 text-center hover:border-indigo-400 hover:bg-indigo-50/30 transition-all cursor-pointer relative">
                    <input type="file" name="results_file" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="space-y-4">
                        <div class="text-indigo-600">
                            <i class="fas fa-file-excel text-4xl"></i>
                        </div>
                        <div class="text-sm font-bold text-slate-900">Click to browse or drag and drop</div>
                        <div class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Supported: .xlsx, .xls, .csv (Max 5MB)</div>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-amber-50 rounded-3xl border border-amber-100 flex items-start gap-4">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-amber-500 shadow-sm flex-shrink-0">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-amber-900 mb-1">Standardized Template Required</p>
                    <p class="text-[10px] text-amber-700 font-medium leading-relaxed uppercase tracking-tight">Ensure the file includes Student ID, Marks, and Assessment Type columns. Missing data will result in upload failure.</p>
                </div>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-black py-5 rounded-2xl hover:shadow-2xl transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                    <i class="fas fa-check-circle"></i> Process Upload
                </button>
                <a href="{{ route('staff.exam.results') }}" class="px-10 bg-slate-50 text-slate-400 font-black py-5 rounded-2xl hover:bg-slate-100 transition-all uppercase tracking-widest text-xs flex items-center justify-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="mt-10 text-center">
        <a href="#" class="text-indigo-600 text-xs font-black uppercase tracking-widest hover:underline flex items-center justify-center gap-2">
            <i class="fas fa-download"></i> Download Excel Template
        </a>
    </div>
</div>
@endsection
