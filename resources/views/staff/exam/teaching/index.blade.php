@extends('staff.layouts.exam-layout')

@section('header_title', 'Teaching Timetable')

@section('exam_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Teaching Timetable</h2>
            <p class="text-slate-500 font-medium mt-1">Weekly schedule of study sessions and assigned teachers.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <button type="button" onclick="document.getElementById('autoGenTeachingModal').style.display='flex'" class="bg-amber-50 text-amber-600 px-5 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
                <i class="fas fa-magic"></i> Auto-Generate
            </button>
            <form action="{{ route('staff.exam.teaching.clear') }}" method="POST" onsubmit="return confirm('WARNING: This will delete the ENTIRE teaching timetable. Are you sure?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-rose-50 text-rose-600 px-5 py-3 rounded-2xl font-bold hover:bg-rose-100 transition-all flex items-center gap-2 border border-rose-100">
                    <i class="fas fa-trash-alt"></i> Clear All
                </button>
            </form>
            <a href="{{ route('staff.exam.teaching.create') }}" class="bg-slate-900 text-white px-5 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
                <i class="fas fa-plus"></i> Add Session
            </a>
        </div>
    </div>

    <div class="space-y-12">
        @forelse($schedules as $courseName => $courseSchedules)
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-8 py-6 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">{{ $courseName }}</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">{{ $courseSchedules->count() }} Weekly Sessions</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                            <th class="px-8 py-5">Day</th>
                            <th class="px-8 py-5">Time</th>
                            <th class="px-8 py-5">Assigned Teacher</th>
                            <th class="px-8 py-5">Venue</th>
                            <th class="px-8 py-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($courseSchedules as $schedule)
                        <tr class="group hover:bg-slate-50/50 transition-all">
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-black uppercase tracking-tight">
                                    {{ $schedule->day_of_week }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $schedule->teacher->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">
                                    @if($schedule->subject)
                                        {{ $schedule->subject->name }}
                                    @else
                                        @if(str_contains(strtolower($schedule->venue), 'library'))
                                            Library Research Session
                                        @elseif(str_contains(strtolower($schedule->venue), 'computer'))
                                            Computer Practical
                                        @elseif(str_contains(strtolower($schedule->venue), 'workshop'))
                                            Workshop Practice
                                        @else
                                            Program Core Session
                                        @endif
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $schedule->venue ?? 'N/A' }}</div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('staff.exam.teaching.edit', $schedule->id) }}" class="p-2.5 bg-white border border-slate-100 text-slate-400 hover:text-indigo-600 rounded-xl shadow-sm transition-all">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('staff.exam.teaching.delete', $schedule->id) }}" method="POST" onsubmit="return confirm('Delete this teaching session?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-white border border-slate-100 text-slate-400 hover:text-rose-600 rounded-xl shadow-sm transition-all">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-20 text-center">
            <i class="fas fa-calendar-times text-4xl text-slate-200 mb-4"></i>
            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">No teaching schedules found</p>
            <p class="text-xs text-slate-400 mt-2">Use the "Auto-Generate" button or "Add Session" to start.</p>
        </div>
        @endforelse
    </div>
</div>
    <!-- Auto Gen Modal -->
    <div id="autoGenTeachingModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-6" style="display: none;">
        <div class="bg-white rounded-[3rem] shadow-2xl max-w-lg w-full overflow-hidden">
            <div class="p-10">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight">Generate Teaching Schedule</h3>
                    <button type="button" onclick="document.getElementById('autoGenTeachingModal').style.display='none'" class="text-slate-400 hover:text-slate-900">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <form action="{{ route('staff.exam.teaching.auto_generate') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Academic Year</label>
                        <select name="academic_year" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-amber-500 outline-none">
                            @foreach($academicYears as $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                            @if($academicYears->isEmpty())
                                <option value="{{ date('Y') }}">{{ date('Y') }}</option>
                            @endif
                        </select>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Intake Number</label>
                        <select name="intake_number" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-amber-500 outline-none">
                            <option value="1">Intake 1</option>
                            <option value="2">Intake 2</option>
                        </select>
                    </div>
                    
                    <div class="bg-amber-50 p-4 rounded-2xl border border-amber-100 flex gap-3">
                        <i class="fas fa-info-circle text-amber-500 mt-1"></i>
                        <p class="text-xs text-amber-700 leading-relaxed font-medium">
                            This will clear existing teaching schedules and generate a new weekly timetable (Mon-Fri) for the selected intake, including specialized sessions.
                        </p>
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="button" onclick="document.getElementById('autoGenTeachingModal').style.display='none'" class="flex-1 px-6 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition-all">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 bg-amber-500 text-white px-6 py-4 rounded-2xl font-black hover:bg-amber-600 shadow-lg shadow-amber-500/20 transition-all">
                            Generate Now
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
