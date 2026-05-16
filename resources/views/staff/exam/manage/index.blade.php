@extends('staff.layouts.exam-layout')

@section('header_title', 'Manage Examinations')

@section('exam_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Examination Sessions</h2>
            <p class="text-slate-500 font-medium mt-1">Create and manage active examination periods.</p>
        </div>
        <a href="{{ route('staff.exam.create') }}" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> New Exam Session
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-8 py-5">Session Details</th>
                        <th class="px-8 py-5">Type</th>
                        <th class="px-8 py-5">Academic Period</th>
                        <th class="px-8 py-5">Status</th>
                        <th class="px-8 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($exams as $exam)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $exam->name }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">ID: #EXM-{{ str_pad($exam->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-tight">
                                {{ $exam->type }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $exam->academic_year }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">Semester {{ $exam->semester }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight 
                                @if($exam->status == 'published') bg-indigo-50 text-indigo-600 
                                @elseif($exam->status == 'completed') bg-emerald-50 text-emerald-600
                                @elseif($exam->status == 'cancelled') bg-rose-50 text-rose-600
                                @else bg-slate-100 text-slate-400 @endif">
                                {{ $exam->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('staff.exam.edit', $exam->id) }}" class="p-2.5 bg-slate-50 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('staff.exam.publish', $exam->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="p-2.5 bg-slate-50 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all" title="Publish">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center">
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">No examination sessions found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($exams->hasPages())
        <div class="p-6 border-t border-slate-50">
            {{ $exams->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
