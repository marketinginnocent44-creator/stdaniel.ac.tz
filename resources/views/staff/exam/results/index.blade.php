@extends('staff.layouts.exam-layout')

@section('header_title', 'Results Management')

@section('exam_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Student Examination Results</h2>
            <p class="text-slate-500 font-medium mt-1">Review, approve, and finalize student marks and grades.</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('staff.exam.results.student') }}" class="bg-white border-2 border-indigo-600 text-indigo-600 px-6 py-3 rounded-2xl font-bold hover:bg-indigo-50 transition-all flex items-center gap-2">
                <i class="fas fa-user-edit"></i> Individual Entry
            </a>
            <a href="{{ route('staff.exam.results.upload') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
                <i class="fas fa-file-upload"></i> Upload Bulk Marks
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm mb-10 flex flex-wrap gap-4">
        <div class="flex-1 min-w-[200px]">
            <input type="text" placeholder="Search Student ID or Name..." class="w-full bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
        </div>
        <select class="bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
            <option>All Courses</option>
        </select>
        <select class="bg-slate-50 border-none rounded-xl px-4 py-3 text-sm font-bold focus:ring-2 focus:ring-indigo-100 outline-none">
            <option>All Semesters</option>
        </select>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                        <th class="px-8 py-5">Student</th>
                        <th class="px-8 py-5">Course / Subject</th>
                        <th class="px-8 py-5">Marks</th>
                        <th class="px-8 py-5">Grade</th>
                        <th class="px-8 py-5">Status</th>
                        <th class="px-8 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($results as $result)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $result->student->first_name }} {{ $result->student->last_name }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $result->student->student_id }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $result->schedule->subject->name }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $result->schedule->exam->name }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-lg font-black text-slate-900">{{ $result->marks }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-sm font-black text-slate-800">
                                {{ $result->grade }}
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight 
                                @if($result->status == 'approved') bg-emerald-50 text-emerald-600 
                                @elseif($result->status == 'pending') bg-amber-50 text-amber-600
                                @else bg-slate-100 text-slate-400 @endif">
                                {{ $result->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                @if($result->status == 'pending')
                                <form action="{{ route('staff.exam.results.approve', $result->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="px-4 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-xl text-[10px] font-black uppercase transition-all">Approve</button>
                                </form>
                                <form action="{{ route('staff.exam.results.reject', $result->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="px-4 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl text-[10px] font-black uppercase transition-all">Reject</button>
                                </form>
                                @endif
                                <a href="{{ route('staff.exam.transcript', $result->registration_id) }}" class="p-2.5 bg-slate-50 text-slate-400 hover:text-indigo-600 rounded-xl transition-all" title="View Transcript">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-10 text-center">
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">No examination results found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
