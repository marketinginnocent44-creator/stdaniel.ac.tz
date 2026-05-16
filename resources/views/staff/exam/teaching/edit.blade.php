@extends('staff.layouts.exam-layout')

@section('header_title', 'Edit Teaching Schedule')

@section('exam_content')
<div class="max-w-4xl animate-fade-in">
    <div class="mb-10 text-center md:text-left">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Edit Teaching Session</h2>
        <p class="text-slate-500 font-medium mt-1">Modify the time, teacher, or venue for this study session.</p>
    </div>

    <form action="{{ route('staff.exam.teaching.update', $schedule->id) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Course Info (Read Only for safety, but can be changed if needed) -->
                <div class="space-y-3 md:col-span-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Course / Program</label>
                    <select name="course_id" id="course_id" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ $schedule->course_id == $course->id ? 'selected' : '' }}>
                                {{ $course->name }} ({{ $course->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Subject Selection -->
                <div class="space-y-3 md:col-span-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Select Subject (Optional)</label>
                    <select name="subject_id" id="subject_id" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                        <option value="">Select Subject</option>
                        @if($schedule->subject)
                            <option value="{{ $schedule->subject_id }}" selected>{{ $schedule->subject->name }}</option>
                        @endif
                    </select>
                </div>

                <!-- Teacher Selection -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Teacher / Instructor</label>
                    <select name="staff_id" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                        <option value="">Select Teacher</option>
                        @foreach($staff as $member)
                            <option value="{{ $member->id }}" {{ $schedule->staff_id == $member->id ? 'selected' : '' }}>
                                {{ $member->name }} ({{ $member->role }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Day of Week -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Day of Week</label>
                    <select name="day_of_week" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                        @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                            <option value="{{ $day }}" {{ $schedule->day_of_week == $day ? 'selected' : '' }}>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Start Time -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Start Time</label>
                    <input type="time" name="start_time" value="{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                </div>

                <!-- End Time -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">End Time</label>
                    <input type="time" name="end_time" value="{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                </div>

                <!-- Venue -->
                <div class="space-y-3 md:col-span-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Venue / Room</label>
                    <input type="text" name="venue" value="{{ $schedule->venue }}" placeholder="e.g. Room 101, Computer Lab" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500/20 transition-all">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('staff.exam.teaching.timetable') }}" class="px-8 py-4 rounded-2xl font-bold text-slate-400 hover:text-slate-600 transition-all">Cancel</a>
            <button type="submit" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold hover:shadow-xl hover:-translate-y-1 transition-all">
                Update Schedule
            </button>
        </div>
    </form>
</div>

<script>
function fetchSubjects(courseId, selectedSubjectId = null) {
    const subjectSelect = document.getElementById('subject_id');
    subjectSelect.innerHTML = '<option value="">Loading...</option>';
    
    if (courseId) {
        fetch(`/api/courses/${courseId}/subjects`)
            .then(response => response.json())
            .then(data => {
                subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                if (data.length > 0) {
                    data.forEach(subject => {
                        const option = document.createElement('option');
                        option.value = subject.id;
                        option.textContent = subject.name;
                        if (selectedSubjectId && subject.id == selectedSubjectId) {
                            option.selected = true;
                        }
                        subjectSelect.appendChild(option);
                    });
                }
            });
    }
}

document.getElementById('course_id').addEventListener('change', function() {
    fetchSubjects(this.value);
});

// Initial load
@if($schedule->course_id)
    fetchSubjects({{ $schedule->course_id }}, {{ $schedule->subject_id ?? 'null' }});
@endif
</script>
@endsection
