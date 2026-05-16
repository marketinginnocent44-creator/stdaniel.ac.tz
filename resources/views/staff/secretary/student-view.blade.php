@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-8 flex items-center justify-between">
        <a href="{{ route('staff.secretary.students') }}" class="inline-flex items-center text-[10px] font-black text-slate-500 hover:text-blue-600 transition-all bg-white px-6 py-3 rounded-2xl border border-slate-100 shadow-sm hover:shadow uppercase tracking-widest">
            <i class="fas fa-arrow-left mr-3"></i> Back to Registry
        </a>
        
        <div class="flex items-center gap-3">
            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">System Record Status</span>
            @if(strtolower($student->status) === 'accepted')
                <span class="px-4 py-1.5 rounded-full text-[9px] font-black bg-emerald-50 text-emerald-700 border border-emerald-100 uppercase tracking-widest shadow-sm">ACTIVE</span>
            @elseif(strtolower($student->status) === 'pending')
                <span class="px-4 py-1.5 rounded-full text-[9px] font-black bg-amber-50 text-amber-700 border border-amber-100 uppercase tracking-widest shadow-sm animate-pulse">PENDING</span>
            @else
                <span class="px-4 py-1.5 rounded-full text-[9px] font-black bg-rose-50 text-rose-700 border border-rose-100 uppercase tracking-widest shadow-sm">{{ strtoupper($student->status) }}</span>
            @endif
        </div>
    </div>
    
    <!-- Profile Header Card -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden mb-12 transition-all hover:shadow-md">
        <div class="h-40 bg-gradient-to-r from-blue-700 via-indigo-800 to-slate-900 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <i class="fas fa-shield-halved text-[15rem] absolute -right-20 -top-20"></i>
            </div>
        </div>
        <div class="px-10 pb-10 relative flex flex-col md:flex-row gap-8 md:items-end">
            <div class="w-40 h-40 rounded-[2.5rem] border-[6px] border-white bg-white shadow-xl flex items-center justify-center text-5xl font-black text-blue-600 uppercase -mt-20 shrink-0 z-10">
                {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
            </div>
            
            <div class="flex-1 pb-2">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <h2 class="text-4xl font-black text-slate-900 mb-2 uppercase tracking-tighter">{{ $student->first_name }} {{ $student->last_name }}</h2>
                        <div class="flex flex-wrap items-center gap-6 mt-4">
                            <span class="flex items-center gap-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                <i class="fas fa-id-card text-blue-500"></i> ST-{{ str_pad($student->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="hidden md:inline text-slate-200">|</span>
                            <span class="flex items-center gap-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                <i class="fas fa-graduation-cap text-blue-500"></i> {{ $student->course->name ?? 'N/A' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Left Column (Bio) -->
        <div class="lg:col-span-1 space-y-10">
            <!-- Personal Info Card -->
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-md">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30">
                    <h4 class="font-black text-slate-900 text-xs uppercase tracking-widest flex items-center gap-3">
                        <i class="fas fa-user-shield text-blue-600"></i> Bio Registry
                    </h4>
                </div>
                <div class="p-8 space-y-8">
                    <div>
                        <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Legal Identity</label>
                        <div class="text-slate-800 font-black text-sm uppercase tracking-tight">{{ $student->first_name }} {{ $student->last_name }}</div>
                    </div>
                    <div>
                        <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Digital Signal</label>
                        <div class="text-slate-800 font-black text-sm lowercase tracking-tight">
                            <a href="mailto:{{ $student->email }}" class="text-blue-600 hover:underline">{{ $student->email }}</a>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Mobile Response</label>
                        <div class="text-slate-800 font-black text-sm tracking-widest">
                            {{ $student->phone ? '+'.$student->phone : 'PROTOCOL NULL' }}
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-6 pt-2 border-t border-slate-50">
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Bio-Gender</label>
                            <div class="text-slate-800 font-black text-xs uppercase tracking-widest">{{ $student->gender ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Birth Matrix</label>
                            <div class="text-slate-800 font-black text-xs uppercase tracking-widest">
                                {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact -->
            @if(isset($student->guardian_name) || isset($student->guardian_phone))
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-md">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30">
                    <h4 class="font-black text-slate-900 text-xs uppercase tracking-widest flex items-center gap-3">
                        <i class="fas fa-heart-pulse text-rose-500"></i> Emergency Link
                    </h4>
                </div>
                <div class="p-8 space-y-6">
                    <div>
                        <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Guardian Name</label>
                        <div class="text-slate-800 font-black text-xs uppercase tracking-widest">{{ $student->guardian_name ?? 'PROTOCOL NULL' }}</div>
                    </div>
                    <div>
                        <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Mobile Link</label>
                        <div class="text-slate-800 font-black text-xs tracking-widest">{{ $student->guardian_phone ?? 'PROTOCOL NULL' }}</div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column (Academic) -->
        <div class="lg:col-span-2 space-y-10">
            <!-- Academic Profile -->
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-md">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30">
                    <h4 class="font-black text-slate-900 text-xs uppercase tracking-widest flex items-center gap-3">
                        <i class="fas fa-graduation-cap text-indigo-600"></i> Academic Dossier
                    </h4>
                </div>
                <div class="p-0">
                    <table class="w-full text-left border-collapse">
                        <tbody class="divide-y divide-slate-50">
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <th class="py-6 px-10 text-[9px] font-black text-slate-400 uppercase tracking-widest w-1/3">Target Program</th>
                                <td class="py-6 px-10 font-black text-slate-800 uppercase text-xs tracking-tight">{{ $student->course->name ?? 'UNSPECIFIED' }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <th class="py-6 px-10 text-[9px] font-black text-slate-400 uppercase tracking-widest">Department Link</th>
                                <td class="py-6 px-10 font-black text-indigo-600 uppercase text-xs tracking-widest">{{ $student->course->category->name ?? 'SYSTEM N/A' }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <th class="py-6 px-10 text-[9px] font-black text-slate-400 uppercase tracking-widest">Registry State</th>
                                <td class="py-6 px-10 font-black text-slate-800 uppercase text-xs tracking-widest">{{ $student->status }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <th class="py-6 px-10 text-[9px] font-black text-slate-400 uppercase tracking-widest">Initial Signal</th>
                                <td class="py-6 px-10 font-black text-slate-800 uppercase text-xs tracking-widest">{{ $student->created_at->format('d M Y - h:i A') }}</td>
                            </tr>
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <th class="py-6 px-10 text-[9px] font-black text-slate-400 uppercase tracking-widest">Admission Heartbeat</th>
                                <td class="py-6 px-10 font-black text-emerald-600 uppercase text-xs tracking-widest">{{ $student->admission_date ? \Carbon\Carbon::parse($student->admission_date)->format('d M Y') : 'PROCESSING' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Management Actions -->
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-10 transition-all hover:shadow-md">
                <h4 class="font-black text-slate-900 text-xs uppercase tracking-widest mb-10 flex items-center gap-3">
                    <i class="fas fa-microchip text-amber-500"></i> Command & Control
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <button type="button" class="flex flex-col items-center justify-center p-8 bg-slate-50 rounded-[2rem] border border-slate-50 hover:bg-blue-600 hover:text-white transition-all group text-center cursor-pointer shadow-sm">
                        <i class="fas fa-user-edit text-3xl text-slate-300 group-hover:text-white mb-4 transition-colors"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Modify Data</span>
                    </button>
                    
                    <a href="{{ route('staff.secretary.documents') }}?search={{ $student->email }}" class="flex flex-col items-center justify-center p-8 bg-slate-50 rounded-[2rem] border border-slate-50 hover:bg-indigo-600 hover:text-white transition-all group text-center cursor-pointer shadow-sm">
                        <i class="fas fa-file-shield text-3xl text-slate-300 group-hover:text-white mb-4 transition-colors"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Registry Files</span>
                    </a>
                    
                    <a href="{{ route('staff.secretary.appointments') }}?student_id={{ $student->id }}" class="flex flex-col items-center justify-center p-8 bg-slate-50 rounded-[2rem] border border-slate-50 hover:bg-emerald-600 hover:text-white transition-all group text-center cursor-pointer shadow-sm">
                        <i class="fas fa-calendar-plus text-3xl text-slate-300 group-hover:text-white mb-4 transition-colors"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Start Meeting</span>
                    </a>
                    
                    <button type="button" class="flex flex-col items-center justify-center p-8 bg-slate-50 rounded-[2rem] border border-slate-50 hover:bg-amber-600 hover:text-white transition-all group text-center cursor-pointer shadow-sm">
                        <i class="fas fa-satellite-dish text-3xl text-slate-300 group-hover:text-white mb-4 transition-colors"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Broadcast Alert</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection