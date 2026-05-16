@extends('staff.layouts.exam-layout')

@section('header_title', 'Examination Timetable')

@section('exam_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Exam Schedule</h2>
            <p class="text-slate-500 font-medium mt-1">Manage and create examination timetables for current and upcoming sessions.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('staff.exam.schedule.create') }}" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
                <i class="fas fa-calendar-plus"></i> Schedule New Exam
            </a>
        </div>
    </div>

    <!-- Current Exam Timetable -->
    @if($currentExam)
    <div class="mb-10">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-2xl font-black text-slate-900">Current Exam: {{ $currentExam->name }}</h3>
                <p class="text-slate-500 font-medium mt-1">{{ $currentExam->academic_year }} • Semester {{ $currentExam->semester }} • {{ ucfirst($currentExam->type) }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('staff.exam.edit', $currentExam->id) }}" class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-all flex items-center gap-2">
                    <i class="fas fa-edit"></i> Edit Session
                </a>
                <a href="{{ route('staff.exam.schedule.create') }}?exam_id={{ $currentExam->id }}" class="bg-sky-50 text-sky-600 px-4 py-2 rounded-xl font-bold text-sm hover:bg-sky-100 transition-all flex items-center gap-2">
                    <i class="fas fa-plus"></i> Add Schedule
                </a>
                <form action="{{ route('staff.exam.clear_timetable', $currentExam->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: This will delete ALL schedules for this exam session. Are you sure?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-rose-600 text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-rose-700 hover:shadow-lg transition-all flex items-center gap-2">
                        <i class="fas fa-broom"></i> Clear Timetable
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                            <th class="px-8 py-5">Exam</th>
                            <th class="px-8 py-5">Date & Time</th>
                            <th class="px-8 py-5">Subject / Course</th>
                            <th class="px-8 py-5">Venue</th>
                            <th class="px-8 py-5">Invigilator</th>
                            <th class="px-8 py-5">Status</th>
                            <th class="px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($currentSchedules as $schedule)
                        <tr class="group hover:bg-slate-50/50 transition-all">
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->exam->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->exam_date->format('l, M d, Y') }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $schedule->start_time }} - {{ $schedule->end_time }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->subject ? $schedule->subject->name : 'General Exam' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $schedule->course->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $schedule->venue->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">Cap: {{ $schedule->venue->capacity }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $schedule->invigilator->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight 
                                    @if($schedule->status == 'completed') bg-emerald-50 text-emerald-600 
                                    @elseif($schedule->status == 'ongoing') bg-amber-50 text-amber-600
                                    @else bg-sky-50 text-sky-600 @endif">
                                    {{ $schedule->status }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @if($schedule->status != 'completed')
                                    <a href="{{ route('staff.exam.schedule.edit', $schedule->id) }}" class="p-2.5 bg-white border border-slate-100 text-slate-400 hover:text-indigo-600 rounded-xl shadow-sm transition-all">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                    <form method="POST" action="{{ route('staff.exam.schedule.delete', $schedule->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this schedule?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-white border border-slate-100 text-slate-400 hover:text-rose-600 rounded-xl shadow-sm transition-all">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-8 py-10 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400 py-12">
                                    <i class="fas fa-calendar-times text-4xl mb-4 opacity-30"></i>
                                    <p class="text-sm font-bold uppercase tracking-widest mb-2">No schedules added yet for this exam</p>
                                    <p class="text-xs text-slate-400 mb-4">Click "Schedule New Exam" or "Add Schedule" above to create the timetable</p>
                                    <a href="{{ route('staff.exam.schedule.create') }}?exam_id={{ $currentExam->id }}" class="inline-flex items-center gap-2 bg-sky-500 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-sky-600 transition-all">
                                        <i class="fas fa-plus"></i> Create First Schedule
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($currentSchedules->hasPages())
            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100">
                {{ $currentSchedules->links() }}
            </div>
            @endif
        </div>
    </div>
    @else
    <div class="mb-10">
        <div class="bg-amber-50 border border-amber-200 rounded-[2.5rem] p-8 text-center">
            <i class="fas fa-exclamation-triangle text-4xl text-amber-500 mb-4"></i>
            <h3 class="text-xl font-black text-amber-700 mb-2">No Current Active Exam</h3>
            <p class="text-amber-600 font-medium">Create a new exam session to start building the timetable.</p>
            <a href="{{ route('staff.exam.create') }}" class="inline-flex items-center gap-2 bg-amber-500 text-white px-8 py-4 rounded-2xl font-bold hover:bg-amber-600 transition-all shadow-lg mt-6">
                <i class="fas fa-plus-circle"></i> Create New Exam Session
            </a>
        </div>
    </div>
    @endif

    <!-- All Exam Schedules -->
    <div>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-2xl font-black text-slate-900">All Examination Schedules</h3>
                <p class="text-slate-500 font-medium mt-1">Complete list of all past and upcoming exam schedules</p>
            </div>
            <div class="flex gap-3">
                <select id="examFilter" class="border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    onchange="filterByExam(this.value)">
                    <option value="all">All Exams</option>
                    @foreach($exams as $exam)
                    <option value="{{ $exam->id }}">{{ $exam->name }} ({{ ucfirst($exam->status) }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                            <th class="px-8 py-5">Exam</th>
                            <th class="px-8 py-5">Date & Time</th>
                            <th class="px-8 py-5">Subject / Course</th>
                            <th class="px-8 py-5">Venue</th>
                            <th class="px-8 py-5">Invigilator</th>
                            <th class="px-8 py-5">Status</th>
                            <th class="px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="scheduleTableBody">
                        @forelse($allSchedules as $schedule)
                        <tr class="group hover:bg-slate-50/50 transition-all schedule-row" data-exam-id="{{ $schedule->exam_id }}">
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->exam->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->exam_date->format('l, M d, Y') }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $schedule->start_time }} - {{ $schedule->end_time }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $schedule->subject ? $schedule->subject->name : 'General Exam' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $schedule->course->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $schedule->venue->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">Cap: {{ $schedule->venue->capacity }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $schedule->invigilator->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight 
                                    @if($schedule->status == 'completed') bg-emerald-50 text-emerald-600 
                                    @elseif($schedule->status == 'ongoing') bg-amber-50 text-amber-600
                                    @else bg-sky-50 text-sky-600 @endif">
                                    {{ $schedule->status }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @if($schedule->status != 'completed')
                                    <a href="{{ route('staff.exam.schedule.edit', $schedule->id) }}" class="p-2.5 bg-white border border-slate-100 text-slate-400 hover:text-indigo-600 rounded-xl shadow-sm transition-all">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                    <form method="POST" action="{{ route('staff.exam.schedule.delete', $schedule->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this schedule?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-white border border-slate-100 text-slate-400 hover:text-rose-600 rounded-xl shadow-sm transition-all">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-8 py-10 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400 py-12">
                                    <i class="fas fa-calendar-times text-4xl mb-4 opacity-30"></i>
                                    <p class="text-sm font-bold uppercase tracking-widest">No exam schedules found</p>
                                    <p class="text-xs text-slate-400 mb-4 mt-1">Start by creating an exam session, then add schedules for it.</p>
                                    <a href="{{ route('staff.exam.create') }}" class="inline-flex items-center gap-2 bg-sky-500 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-sky-600 transition-all mt-4">
                                        <i class="fas fa-plus"></i> Create Exam Session
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($allSchedules->hasPages())
            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100">
                {{ $allSchedules->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Create Schedule CTA when no current exam exists -->
    @if(!$currentExam)
    <div class="mt-10 bg-gradient-to-r from-sky-500 to-indigo-600 rounded-[2.5rem] p-10 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-black mb-2">Ready to Schedule Exams?</h3>
                <p class="opacity-90 font-medium">Create a new exam session and start adding examination schedules for the next intake.</p>
            </div>
            <a href="{{ route('staff.exam.create') }}" class="bg-white text-sky-600 px-8 py-4 rounded-2xl font-black hover:bg-slate-100 transition-all shadow-lg flex items-center gap-3">
                <i class="fas fa-plus-circle"></i> Create Exam Session
            </a>
        </div>
    </div>
    @endif
@endsection

@section('scripts')
<script>
    function filterByExam(examId) {
        const rows = document.querySelectorAll('.schedule-row');
        rows.forEach(row => {
            if (examId === 'all' || row.dataset.examId === examId) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection