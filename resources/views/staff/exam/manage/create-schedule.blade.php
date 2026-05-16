@extends('staff.layouts.exam-layout')

@section('header_title', isset($schedule) ? 'Edit Exam Schedule' : 'Schedule New Exam')

@section('exam_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ isset($schedule) ? 'Edit Exam Schedule' : 'Schedule New Exam' }}</h2>
            <p class="text-slate-500 font-medium mt-1">{{ isset($schedule) ? 'Modify existing exam schedule details' : 'Create a new examination schedule for the upcoming exams' }}</p>
        </div>
        
        <div class="flex items-center gap-4">
            @if(!isset($schedule))
            <div class="bg-indigo-50 p-6 rounded-[2rem] border border-indigo-100 shadow-sm flex items-center gap-6">
                <div>
                    <h4 class="text-xs font-black text-indigo-900 uppercase tracking-widest mb-1">Quick Auto-Arrange</h4>
                    <p class="text-[10px] text-indigo-600 font-bold uppercase">Generate timetable in one click</p>
                </div>
                <button type="button" onclick="document.getElementById('autoGenModal').style.display='flex'" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2 text-sm">
                    <i class="fas fa-magic"></i> Auto-Generate
                </button>
            </div>
            @endif
            <a href="{{ route('staff.exam.timetable') }}" class="bg-slate-100 text-slate-700 px-6 py-3 rounded-2xl font-bold hover:bg-slate-200 transition-all flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back to Timetable
            </a>
        </div>
    </div>

    <!-- Auto Gen Modal -->
    <div id="autoGenModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-6" style="display: none;">
        <div class="bg-white rounded-[3rem] shadow-2xl max-w-lg w-full overflow-hidden">
            <div class="p-10">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight">Auto-Generate Timetable</h3>
                    <button type="button" onclick="document.getElementById('autoGenModal').style.display='none'" class="text-slate-400 hover:text-slate-900">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <form action="{{ route('staff.exam.schedule.auto_generate') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Select Exam Session</label>
                        <select name="exam_id" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                            @foreach($exams as $exam)
                            <option value="{{ $exam->id }}">{{ $exam->name }} ({{ $exam->academic_year }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Start Date</label>
                        <input type="date" name="start_date" required value="{{ date('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    
                    <div class="bg-amber-50 p-4 rounded-2xl border border-amber-100 flex gap-3">
                        <i class="fas fa-info-circle text-amber-500 mt-0.5"></i>
                        <p class="text-[10px] text-amber-800 font-medium leading-relaxed uppercase">The system will automatically assign all active courses to available venues and staff, avoiding conflicts. Existing schedules are preserved.</p>
                    </div>
                    
                    <button type="submit" class="w-full bg-slate-900 text-white font-black py-4 rounded-2xl hover:shadow-xl transition-all uppercase tracking-widest text-xs">
                        Start Auto-Generation
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <form action="{{ isset($schedule) ? route('staff.exam.schedule.update', $schedule->id) : route('staff.exam.schedule.store') }}" method="POST" class="p-10">
            @csrf
            @if(isset($schedule))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Exam Selection -->
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Exam Session *</label>
                    <select name="exam_id" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('exam_id') border-rose-400 @enderror">
                        <option value="">Select Exam Session</option>
                        @foreach($exams as $exam)
                        <option value="{{ $exam->id }}" {{ (isset($schedule) && $schedule->exam_id == $exam->id) ? 'selected' : '' }}>
                            {{ $exam->name }} ({{ ucfirst($exam->type) }} - {{ $exam->academic_year }})
                        </option>
                        @endforeach
                    </select>
                    @error('exam_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Course Selection -->
                <div class="md:col-span-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Select Course (Program Module) *</label>
                    <select name="course_id" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('course_id') border-rose-400 @enderror">
                        <option value="">Select Course</option>
                        @foreach($coursesByCategory as $categoryName => $courses)
                            <optgroup label="{{ $categoryName }}">
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ (isset($schedule) && $schedule->course_id == $course->id) ? 'selected' : '' }}>
                                        {{ $course->name }} ({{ $course->code }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('course_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Exam Date -->
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Exam Date *</label>
                    <input type="date" name="exam_date" value="{{ isset($schedule) ? $schedule->exam_date->format('Y-m-d') : old('exam_date') }}" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('exam_date') border-rose-400 @enderror">
                    @error('exam_date') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Start Time -->
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Start Time *</label>
                    <input type="time" name="start_time" value="{{ isset($schedule) ? $schedule->start_time : old('start_time') }}" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('start_time') border-rose-400 @enderror">
                    @error('start_time') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- End Time -->
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">End Time *</label>
                    <input type="time" name="end_time" value="{{ isset($schedule) ? $schedule->end_time : old('end_time') }}" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('end_time') border-rose-400 @enderror">
                    @error('end_time') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Venue Selection -->
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Venue *</label>
                    <select name="venue_id" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('venue_id') border-rose-400 @enderror">
                        <option value="">Select Venue</option>
                        @foreach($venues as $venue)
                        <option value="{{ $venue->id }}" {{ (isset($schedule) && $schedule->venue_id == $venue->id) ? 'selected' : '' }}>
                            {{ $venue->name }} (Capacity: {{ $venue->capacity }})
                        </option>
                        @endforeach
                    </select>
                    @error('venue_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Invigilator Selection -->
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Invigilator *</label>
                    <select name="invigilator_id" required class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('invigilator_id') border-rose-400 @enderror">
                        <option value="">Select Invigilator</option>
                        @foreach($staff as $member)
                        <option value="{{ $member->id }}" {{ (isset($schedule) && $schedule->invigilator_id == $member->id) ? 'selected' : '' }}>
                            {{ $member->name }} ({{ ucfirst($member->role) }})
                        </option>
                        @endforeach
                    </select>
                    @error('invigilator_id') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-2xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-lg flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    {{ isset($schedule) ? 'Update Schedule' : 'Create Schedule' }}
                </button>
            </div>
        </form>
    </div>

    <!-- General Timetable View -->
    <div class="mt-12">
        <div class="mb-6">
            <h3 class="text-2xl font-black text-slate-900 tracking-tight">General Examination Timetable</h3>
            <p class="text-slate-500 font-medium mt-1">Review existing schedules to avoid time or venue conflicts.</p>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                            <th class="px-8 py-5">Exam Session</th>
                            <th class="px-8 py-5">Date & Time</th>
                            <th class="px-8 py-5">Course / Subject</th>
                            <th class="px-8 py-5">Venue</th>
                            <th class="px-8 py-5">Invigilator</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($allSchedules as $existing)
                        <tr class="hover:bg-slate-50/50 transition-all {{ (isset($schedule) && $schedule->id == $existing->id) ? 'bg-indigo-50/30' : '' }}">
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $existing->exam->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $existing->exam_date->format('M d, Y') }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $existing->start_time }} - {{ $existing->end_time }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-900">{{ $existing->subject ? $existing->subject->name : 'General Exam' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $existing->course->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $existing->venue->name }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-sm font-bold text-slate-700">{{ $existing->invigilator->name }}</div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-8 py-10 text-center text-slate-400 font-medium">
                                No exams scheduled yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection