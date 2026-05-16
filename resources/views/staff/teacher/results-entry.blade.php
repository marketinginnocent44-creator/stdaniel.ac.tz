@extends('staff.layouts.teacher-layout')

@section('header_title', 'Submit Examination Results')

@section('teacher_content')
<div class="animate-fade-in max-w-6xl">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Prepare Results</h2>
        <p class="text-slate-500 font-medium mt-1">Select an active exam session to enter marks for your students.</p>
    </div>

    <!-- Selection Step -->
    <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm mb-10">
        <form action="{{ route('staff.teacher.results.entry') }}" method="GET" class="flex flex-wrap gap-6 items-end">
            <div class="flex-1 min-w-[300px]">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Select Exam Session & Subject</label>
                <select name="exam_schedule_id" required class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-4 font-bold text-slate-700 outline-none focus:border-indigo-600 focus:bg-white transition-all">
                    <option value="">-- Choose Session --</option>
                    @isset($examSchedules)
                        @foreach($examSchedules as $schedule)
                            <option value="{{ $schedule->id }}" {{ (isset($examSchedule) && $examSchedule->id == $schedule->id) ? 'selected' : '' }}>
                                {{ $schedule->exam->name }} - {{ $schedule->subject ? $schedule->subject->name : 'General Exam' }} ({{ $schedule->course->name }})
                            </option>
                        @endforeach
                    @endisset
                </select>
            </div>
            <button type="submit" class="bg-slate-900 text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-xs hover:shadow-xl transition-all">
                Load Student List
            </button>
        </form>
    </div>

    @if(isset($students) && count($students) > 0)
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
            <div>
                <h4 class="text-lg font-black text-slate-900">{{ $examSchedule->subject ? $examSchedule->subject->name : 'General Exam' }}</h4>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">{{ $examSchedule->course->name }} • {{ $examSchedule->exam->name }}</p>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Students</span>
                <p class="text-xl font-black text-indigo-600">{{ count($students) }}</p>
            </div>
        </div>

        <form action="{{ route('staff.teacher.results.store') }}" method="POST">
            @csrf
            <input type="hidden" name="exam_schedule_id" value="{{ $examSchedule->id }}">
            
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-10 py-6">Student Info</th>
                        <th class="px-10 py-6">Registration Number</th>
                        <th class="px-10 py-6 text-center" style="width: 200px;">Marks (0-100)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($students as $index => $student)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-10 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $student->full_name }}</div>
                            <input type="hidden" name="results[{{ $index }}][registration_id]" value="{{ $student->id }}">
                        </td>
                        <td class="px-10 py-6">
                            <span class="text-xs font-bold text-slate-500">{{ $student->registration_number ?? $student->student_id }}</span>
                        </td>
                        <td class="px-10 py-6">
                            <input type="number" 
                                   name="results[{{ $index }}][marks]" 
                                   step="0.01" 
                                   min="0" 
                                   max="100" 
                                   required 
                                   class="w-full bg-slate-50 border-2 border-slate-50 rounded-xl px-4 py-3 text-center font-black text-slate-900 outline-none focus:border-indigo-600 focus:bg-white transition-all"
                                   placeholder="0.00">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-10 bg-slate-50/30 border-t border-slate-50 flex justify-end gap-4">
                <button type="button" onclick="window.history.back()" class="px-8 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-100 transition-all">
                    Cancel
                </button>
                <button type="submit" class="bg-indigo-600 text-white px-12 py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:shadow-xl transition-all flex items-center gap-3">
                    <i class="fas fa-paper-plane"></i>
                    Submit to Exam Office
                </button>
            </div>
        </form>
    </div>
    @elseif(isset($examSchedule))
    <div class="bg-white p-20 rounded-[2.5rem] border border-slate-100 shadow-sm text-center">
        <div class="flex flex-col items-center opacity-30">
            <i class="fas fa-user-graduate text-5xl mb-6"></i>
            <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">No students found registered for this course.</p>
        </div>
    </div>
    @endif
</div>
@endsection
