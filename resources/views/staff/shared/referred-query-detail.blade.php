@php
    $role = session('staff_role');
    $layout = 'staff.layouts.secretary-layout';
    $section = 'secretary_content';

    if ($role == 'accountant') {
        $layout = 'staff.layouts.accountant-layout';
        $section = 'accountant_content';
    } elseif ($role == 'examination' || $role == 'examination_officer') {
        $layout = 'staff.layouts.exam-layout';
        $section = 'exam_content';
    } elseif ($role == 'teacher') {
        $layout = 'staff.layouts.teacher-layout';
        $section = 'teacher_content';
    } elseif ($role == 'chancellor' || $role == 'vice_chancellor') {
        $layout = 'staff.layouts.chancellor-layout';
        $section = 'chancellor_content';
    }
@endphp

@extends($layout)

@section('header_title', 'Referred Query Detail')

@section($section)
<div class="animate-fade-in">
    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Query Details</h2>
        <p class="text-slate-500 font-medium mt-1">View and resolve the referred query from the Admission Office.</p>
    </div>

    <div class="bg-white rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        <!-- Message Header -->
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                        {{ substr($message->sender->first_name ?? 'A', 0, 1) }}{{ substr($message->sender->last_name ?? 'nonymous', 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800">{{ $message->sender->name ?? 'Anonymous Applicant' }}</h3>
                        <p class="text-sm text-slate-500">{{ $message->created_at->format('M d, Y at H:i') }}</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-md text-[11px] font-black uppercase">
                    Referred to: {{ strtoupper($message->assigned_office ?? 'Unknown') }}
                </span>
            </div>
        </div>

        <div class="p-8">
            <!-- Student Info -->
            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-1">Student Name</p>
                    <p class="font-bold text-slate-800">{{ $registration->first_name }} {{ $registration->last_name }}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-1">Student ID</p>
                    <p class="font-bold text-slate-800">{{ $registration->student_id ?? 'ST-' . str_pad($registration->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-1">Course Applied</p>
                    <p class="font-bold text-slate-800">{{ $registration->course->name ?? 'N/A' }}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-1">Email</p>
                    <p class="font-bold text-slate-800">{{ $registration->email }}</p>
                </div>
            </div>

            <!-- Query Message -->
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-8">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fas fa-question-circle text-blue-500"></i>
                    <h4 class="font-black text-slate-800">Original Query</h4>
                </div>
                <p class="text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
            </div>

            <!-- Conversation Thread -->
            <div class="mb-8">
                <h4 class="font-black text-slate-800 text-lg mb-4">Complete Conversation Thread</h4>
                <div class="space-y-4">
                    @foreach($thread as $msg)
                    <div class="flex gap-4 {{ $msg->sender_type == 'staff' ? 'flex-row-reverse' : '' }}">
                        <div class="w-8 h-8 rounded-lg {{ $msg->sender_type == 'staff' ? 'bg-brand/10 text-brand' : 'bg-slate-200 text-slate-600' }} flex items-center justify-center font-bold text-xs flex-shrink-0">
                            {{ substr($msg->sender_type == 'staff' ? ($msg->sender->name ?? 'S') : ($msg->sender->first_name ?? 'A'), 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <div class="bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-[10px] font-black text-slate-500">{{ $msg->sender_type == 'staff' ? 'Staff: ' . ($msg->sender->name ?? 'Admin') : ($msg->sender->name ?? 'Applicant') }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $msg->created_at->format('M d, H:i') }}</span>
                                </div>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $msg->message }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <form action="{{ route('staff.referred.query.resolve', $message->id) }}" method="POST" class="flex-1">
                    @csrf
                    <div class="flex gap-3">
                        <div class="flex-1">
                            <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 block">Add Resolution Note</label>
                            <textarea name="resolution_note" rows="3" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent" placeholder="Enter your resolution response here..."></textarea>
                        </div>
                    </div>
                    <div class="flex gap-3 mt-4">
                        <button type="submit" name="status" value="resolved" class="flex-1 bg-green-600 text-white px-6 py-3 rounded-xl font-black text-sm uppercase hover:bg-green-700 transition-all shadow-sm">
                            <i class="fas fa-check mr-2"></i> Resolve & Close
                        </button>
                        <button type="submit" name="status" value="forwarded" class="flex-1 bg-amber-500 text-white px-6 py-3 rounded-xl font-black text-sm uppercase hover:bg-amber-600 transition-all shadow-sm">
                            <i class="fas fa-forward mr-2"></i> Forward
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection