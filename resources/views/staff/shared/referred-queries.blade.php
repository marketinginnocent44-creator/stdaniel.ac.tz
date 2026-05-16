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

@section('header_title', 'Referred Queries')

@section($section)
<div class="animate-fade-in">
    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Office Referrals</h2>
        <p class="text-slate-500 font-medium mt-1">Queries forwarded from the Admission Office requiring your attention.</p>
    </div>

    <div class="bg-white rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest">Student / Applicant</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest">Course</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest">Message</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest">Date</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest">Referred To</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase text-slate-400 tracking-widest text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($queries as $query)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-brand/10 text-brand flex items-center justify-center font-bold text-xs">
                                    {{ substr($query->registration->first_name, 0, 1) }}{{ substr($query->registration->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $query->registration->first_name }} {{ $query->registration->last_name }}</p>
                                    <p class="text-[10px] text-slate-500 font-bold">
                                        @if($query->registration->student_id)
                                            ID: {{ $query->registration->student_id }}
                                        @else
                                            REG: ST-{{ str_pad($query->registration->id, 5, '0', STR_PAD_LEFT) }}
                                        @endif
                                    </p>
                                    <p class="text-[10px] text-slate-400 font-medium opacity-70">{{ $query->registration->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-600">
                            {{ $query->registration->course->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs text-slate-600 line-clamp-2 max-w-xs">{{ $query->message }}</p>
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500 font-medium">
                            {{ $query->created_at->format('M d, Y') }}
                            <span class="block text-[10px] opacity-60">{{ $query->created_at->format('H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($query->is_read)
                                <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded-md text-[10px] font-black uppercase">Handled</span>
                            @else
                                <span class="px-2 py-1 bg-amber-50 text-amber-600 rounded-md text-[10px] font-black uppercase">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('staff.referred.query.detail', $query->id) }}" class="p-2 px-6 bg-blue-50 text-blue-600 border border-blue-100 rounded-xl font-black text-[10px] uppercase hover:bg-blue-600 hover:text-white transition-all shadow-sm flex items-center gap-2 justify-center ml-auto w-fit">
                                <i class="fas fa-check-double"></i> View & Resolve
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-slate-400">
                                <i class="fas fa-inbox text-4xl mb-4 opacity-20"></i>
                                <p class="text-sm font-bold uppercase tracking-widest">No referred queries</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($queries->hasPages())
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
            {{ $queries->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
