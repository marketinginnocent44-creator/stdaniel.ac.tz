@extends('staff.layouts.exam-layout')

@section('header_title', 'Edit Examination Session')

@section('exam_content')
<div class="animate-fade-in max-w-3xl">
    <div class="mb-10 flex justify-between items-end">
        <div>
            <a href="{{ route('staff.exam.manage') }}" class="text-slate-400 hover:text-slate-900 transition-colors flex items-center gap-2 text-sm font-bold uppercase tracking-widest mb-4">
                <i class="fas fa-arrow-left"></i> Back to Sessions
            </a>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Edit Session</h2>
            <p class="text-slate-500 font-medium mt-1">Modify the details for the <strong>{{ $exam->name }}</strong> session.</p>
        </div>
        
        <form action="{{ route('staff.exam.destroy', $exam->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: This will delete the ENTIRE exam session and ALL related schedules. This action cannot be undone. Are you sure?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-rose-50 text-rose-600 px-6 py-3 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-rose-100 transition-all flex items-center gap-2">
                <i class="fas fa-trash-alt"></i> Delete Session
            </button>
        </form>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden mb-10">
        <form action="{{ route('staff.exam.update', $exam->id) }}" method="POST" class="p-10 space-y-8">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Session Name</label>
                <input type="text" name="name" value="{{ $exam->name }}" required placeholder="e.g. End of Semester 1 Exams 2026" 
                    class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Exam Type</label>
                    <select name="type" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none appearance-none">
                        <option value="test 1" {{ $exam->type == 'test 1' ? 'selected' : '' }}>test 1</option>
                        <option value="test 2" {{ $exam->type == 'test 2' ? 'selected' : '' }}>test 2</option>
                        <option value="semister exam" {{ $exam->type == 'semister exam' ? 'selected' : '' }}>semister exam</option>
                        <option value="supprimentary examination" {{ $exam->type == 'supprimentary examination' ? 'selected' : '' }}>supprimentary examination</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Academic Year</label>
                    <input type="text" name="academic_year" value="{{ $exam->academic_year }}" required placeholder="2025/2026" 
                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Semester</label>
                    <select name="semester" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 text-sm font-bold focus:ring-4 focus:ring-indigo-100 transition-all outline-none appearance-none">
                        <option value="1" {{ $exam->semester == 1 ? 'selected' : '' }}>Semester 1</option>
                        <option value="2" {{ $exam->semester == 2 ? 'selected' : '' }}>Semester 2</option>
                    </select>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-50 flex gap-4">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-black py-5 rounded-2xl hover:shadow-2xl transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="{{ route('staff.exam.manage') }}" class="px-10 bg-slate-50 text-slate-400 font-black py-5 rounded-2xl hover:bg-slate-100 transition-all uppercase tracking-widest text-xs flex items-center justify-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-indigo-50 rounded-[2rem] p-8 border border-indigo-100">
            <h4 class="text-indigo-900 font-black text-lg mb-2">Manage Timetable</h4>
            <p class="text-indigo-600/70 text-sm font-medium mb-6">Add or remove specific exam schedules for this session.</p>
            <a href="{{ route('staff.exam.timetable') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-md">
                <i class="fas fa-calendar-alt"></i> View Timetable
            </a>
        </div>

        <div class="bg-rose-50 rounded-[2rem] p-8 border border-rose-100">
            <h4 class="text-rose-900 font-black text-lg mb-2">Clear Timetable</h4>
            <p class="text-rose-600/70 text-sm font-medium mb-6">Delete ALL examination schedules for this session while keeping the session record.</p>
            <form action="{{ route('staff.exam.clear_timetable', $exam->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete ALL schedules for this session?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 bg-rose-600 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-rose-700 transition-all shadow-md">
                    <i class="fas fa-broom"></i> Clear All Schedules
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
