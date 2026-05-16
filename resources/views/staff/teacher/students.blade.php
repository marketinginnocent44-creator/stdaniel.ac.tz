@extends('staff.layouts.teacher-layout')

@section('header_title', 'My Students')

@section('teacher_content')
<div class="animate-fade-in">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Student Directory</h2>
            <p class="text-slate-500 font-medium mt-1">List of students registered for your subjects.</p>
        </div>
        
        <form action="{{ route('staff.teacher.students') }}" method="GET" class="flex flex-wrap gap-4 w-full md:w-auto">
            <select name="subject_id" class="bg-white border-2 border-slate-100 rounded-2xl px-6 py-3 font-bold text-slate-700 outline-none focus:border-indigo-600 transition-all">
                <option value="">All My Subjects</option>
                @foreach($mySubjects as $schedule)
                    <option value="{{ $schedule->subject_id }}" {{ request('subject_id') == $schedule->subject_id ? 'selected' : '' }}>
                        {{ $schedule->subject ? $schedule->subject->name : 'General' }} ({{ $schedule->course->name }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-2xl font-bold hover:shadow-lg transition-all">
                Filter List
            </button>
        </form>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                    <th class="px-8 py-6">Reg Number</th>
                    <th class="px-8 py-6">Student Name</th>
                    <th class="px-8 py-6">Course</th>
                    <th class="px-8 py-6">Year</th>
                    <th class="px-8 py-6">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($students as $student)
                <tr class="group hover:bg-slate-50/50 transition-all">
                    <td class="px-8 py-6">
                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg text-xs font-black tracking-tight">
                            {{ $student->registration_number ?? $student->student_id }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-bold text-slate-900">{{ $student->full_name }}</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $student->email }}</div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-bold text-slate-900">{{ $student->course->name }}</div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-bold text-slate-700">Year {{ $student->year_of_study ?? 1 }}</div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight bg-emerald-50 text-emerald-600">
                            {{ $student->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fas fa-users-slash text-4xl mb-4"></i>
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">No students found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $students->appends(request()->query())->links() }}
    </div>
</div>
@endsection
