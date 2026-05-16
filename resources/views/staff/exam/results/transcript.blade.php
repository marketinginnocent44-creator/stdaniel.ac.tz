@extends('staff.layouts.exam-layout')

@section('header_title', 'Student Transcript')

@section('exam_content')
<div class="animate-fade-in max-w-4xl mx-auto">
    <div class="mb-10 flex justify-between items-center">
        <div>
            <a href="{{ route('staff.exam.results') }}" class="text-slate-400 hover:text-slate-900 transition-colors flex items-center gap-2 text-sm font-bold uppercase tracking-widest mb-4">
                <i class="fas fa-arrow-left"></i> Back to Results
            </a>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Academic Transcript</h2>
        </div>
        <button onclick="window.print()" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2 print:hidden">
            <i class="fas fa-print"></i> Print Transcript
        </button>
    </div>

    <div class="bg-white rounded-[3rem] border border-slate-100 shadow-xl overflow-hidden p-12 print:shadow-none print:border-none print:p-0">
        <!-- Institution Header -->
        <div class="text-center mb-12 pb-12 border-b-2 border-slate-50">
            <h1 class="text-2xl font-black text-slate-900 uppercase tracking-widest mb-2">St. Daniel Vocational Training Center</h1>
            <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">Office of the Examination Officer</p>
            <p class="text-[10px] text-slate-400 font-bold uppercase mt-2">Official Academic Record</p>
        </div>

        <!-- Student Info -->
        <div class="grid grid-cols-2 gap-12 mb-12">
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Student Name</p>
                <p class="text-lg font-black text-slate-900">{{ $student->first_name }} {{ $student->last_name }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Registration Number</p>
                <p class="text-lg font-black text-slate-900">{{ $student->student_id }}</p>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Program of Study</p>
                <p class="text-sm font-bold text-slate-700">{{ $student->course->name }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Cumulative GPA</p>
                <p class="text-2xl font-black text-indigo-600">{{ $gpa }}</p>
            </div>
        </div>

        <!-- Results Table -->
        <table class="w-full text-left mb-12">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b-2 border-slate-100">
                    <th class="py-4">Course Code / Subject</th>
                    <th class="py-4 text-center">Marks</th>
                    <th class="py-4 text-center">Grade</th>
                    <th class="py-4 text-right">Points</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($results as $result)
                <tr>
                    <td class="py-5">
                        <div class="text-sm font-bold text-slate-900">{{ $result->schedule->subject->name }}</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $result->schedule->exam->name }}</div>
                    </td>
                    <td class="py-5 text-center font-bold text-slate-700">{{ $result->marks }}</td>
                    <td class="py-5 text-center">
                        <span class="font-black text-slate-900">{{ $result->grade }}</span>
                    </td>
                    <td class="py-5 text-right font-black text-slate-900">{{ number_format($result->points, 1) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Grading Legend -->
        <div class="grid grid-cols-4 gap-4 p-6 bg-slate-50 rounded-2xl border border-slate-100">
            <div class="text-center">
                <p class="text-[8px] font-black text-slate-400 uppercase mb-1">A: 80-100</p>
                <p class="text-xs font-black text-slate-700">Excellent (5.0)</p>
            </div>
            <div class="text-center">
                <p class="text-[8px] font-black text-slate-400 uppercase mb-1">B: 70-79</p>
                <p class="text-xs font-black text-slate-700">Very Good (4.0)</p>
            </div>
            <div class="text-center">
                <p class="text-[8px] font-black text-slate-400 uppercase mb-1">C: 60-69</p>
                <p class="text-xs font-black text-slate-700">Good (3.0)</p>
            </div>
            <div class="text-center">
                <p class="text-[8px] font-black text-slate-400 uppercase mb-1">D: 50-59</p>
                <p class="text-xs font-black text-slate-700">Pass (2.0)</p>
            </div>
        </div>

        <!-- Footer Signatures -->
        <div class="mt-20 flex justify-between">
            <div class="text-center border-t border-slate-300 pt-4 w-48">
                <p class="text-[10px] font-black text-slate-900 uppercase">Examination Officer</p>
                <p class="text-[8px] text-slate-400 font-bold mt-1 uppercase">Official Signature</p>
            </div>
            <div class="text-center border-t border-slate-300 pt-4 w-48">
                <p class="text-[10px] font-black text-slate-900 uppercase">College Registrar</p>
                <p class="text-[8px] text-slate-400 font-bold mt-1 uppercase">Official Stamp</p>
            </div>
        </div>
    </div>
</div>

<style print>
    @page { size: A4; margin: 2cm; }
    body { background: white !important; }
    .print\:hidden { display: none !important; }
</style>
@endsection
