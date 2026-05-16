@extends('staff.layouts.exam-layout')

@section('header_title', 'Examination Misconduct')

@section('exam_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Misconduct & Discipline</h2>
            <p class="text-slate-500 font-medium mt-1">Report and track examination integrity incidents.</p>
        </div>
        <button onclick="document.getElementById('reportModal').classList.remove('hidden')" class="bg-rose-600 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-flag"></i> Report New Incident
        </button>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                        <th class="px-8 py-5">Incident Info</th>
                        <th class="px-8 py-5">Student</th>
                        <th class="px-8 py-5">Reporter</th>
                        <th class="px-8 py-5">Status</th>
                        <th class="px-8 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($misconducts as $case)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $case->incident_type }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $case->schedule->subject->name }} ({{ $case->created_at->format('M d, Y') }})</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $case->student->first_name }} {{ $case->student->last_name }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $case->student->student_id }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-700">{{ $case->reporter->name }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight 
                                @if($case->status == 'resolved') bg-emerald-50 text-emerald-600 
                                @elseif($case->status == 'reported') bg-rose-50 text-rose-600
                                @else bg-slate-100 text-slate-400 @endif">
                                {{ str_replace('_', ' ', $case->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <button onclick="viewMisconduct({{ $case->id }})" class="p-2.5 bg-slate-50 text-slate-400 hover:text-indigo-600 rounded-xl transition-all" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="updateDecision({{ $case->id }})" class="p-2.5 bg-slate-50 text-slate-400 hover:text-emerald-600 rounded-xl transition-all" title="Update Decision">
                                    <i class="fas fa-gavel"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center">
                            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">No misconduct cases reported</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Report Modal -->
<div id="reportModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-2xl overflow-hidden shadow-2xl animate-slide-up">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-rose-50/30">
            <div>
                <h3 class="text-xl font-black text-rose-600 tracking-tight">Report Misconduct Incident</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Official Integrity Report</p>
            </div>
            <button onclick="document.getElementById('reportModal').classList.add('hidden')" class="p-3 bg-white rounded-2xl text-slate-400 hover:text-slate-900 shadow-sm border border-slate-100 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('staff.exam.misconduct.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Exam Session</label>
                    <select name="exam_schedule_id" required class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-rose-100 outline-none">
                        <option value="">Select Exam...</option>
                        @foreach($schedules as $schedule)
                        <option value="{{ $schedule->id }}">{{ $schedule->exam->name }} - {{ $schedule->subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Student Involved</label>
                    <select name="registration_id" required class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-rose-100 outline-none">
                        <option value="">Select Student...</option>
                        @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_id }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Incident Type</label>
                <input type="text" name="incident_type" required placeholder="e.g. Possession of Unauthorized Material" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-rose-100 outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Detailed Description</label>
                <textarea name="description" rows="4" required placeholder="Provide a detailed account of the incident..." class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-rose-100 outline-none resize-none"></textarea>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Supporting Evidence (Photo/Document)</label>
                <input type="file" name="supporting_documents" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-rose-100 outline-none">
            </div>
            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-rose-600 text-white font-black py-5 rounded-2xl hover:shadow-xl transition-all uppercase tracking-widest text-xs">
                    File Official Report
                </button>
                <button type="button" onclick="document.getElementById('reportModal').classList.add('hidden')" class="px-8 bg-slate-50 text-slate-400 font-black py-5 rounded-2xl uppercase tracking-widest text-xs">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
