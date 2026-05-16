@extends('staff.layouts.secretary-layout') {{-- Reusing secretary layout for base staff dashboards --}}

@section('header_title', 'Admissions Office Dashboard')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Admissions Command Center</h2>
            <p class="text-slate-500 font-medium mt-1">Manage enrollment, evaluate applications, and track institutional growth.</p>
        </div>
        <div class="flex flex-col md:flex-row items-center gap-4 bg-white p-3 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex flex-col">
                <span class="text-[9px] font-black uppercase text-slate-400 tracking-widest">Public Intake</span>
                <span class="text-xs font-bold @if($stats['registration_window'] == 'open') text-emerald-600 @else text-rose-600 @endif uppercase">
                    Registration {{ $stats['registration_window'] }}
                </span>
                @if($stats['registration_window'] == 'closed' && !empty($stats['next_open_date']))
                    <span class="text-[8px] text-slate-400">Next: {{ \Carbon\Carbon::parse($stats['next_open_date'])->format('M d, Y') }}</span>
                @endif
            </div>
            <form action="{{ route('staff.admission.toggle-window') }}" method="POST" class="flex items-center gap-3">
                @csrf
                @if($stats['registration_window'] == 'open')
                    <div class="flex flex-col">
                        <label class="text-[8px] font-bold uppercase text-slate-400">Next Opening Date</label>
                        <input type="date" name="next_open_date" class="text-[10px] p-1 border border-slate-200 rounded-lg outline-none focus:border-brand">
                    </div>
                @endif
                <button type="submit" class="p-2 px-4 rounded-xl font-bold text-[10px] uppercase transition-all {{ $stats['registration_window'] == 'open' ? 'bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white' }}">
                    {{ $stats['registration_window'] == 'open' ? 'Close Window' : 'Open Window' }}
                </button>
            </form>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <a href="{{ route('staff.registrations') }}?status=pending" class="block bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50 hover:border-sky-300 hover:shadow-sky-200 transition-all cursor-pointer group">
            <div class="w-12 h-12 bg-sky-50 text-sky-500 rounded-2xl flex items-center justify-center text-xl mb-4 group-hover:bg-sky-500 group-hover:text-white transition-colors">
                <i class="fas fa-user-plus"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">New Applications</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['new_applications'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Awaiting Review</p>
        </a>

        <a href="{{ route('staff.registrations') }}?status=accepted" class="block bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50 hover:border-emerald-300 hover:shadow-emerald-200 transition-all cursor-pointer group">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-xl mb-4 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                <i class="fas fa-check-circle"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Accepted Today</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['accepted_today'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Processed successfully</p>
        </a>

        <a href="{{ route('staff.registrations') }}?status=accepted" class="block bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50 hover:border-brand/30 hover:shadow-brand/20 transition-all cursor-pointer group">
            <div class="w-12 h-12 bg-brand/5 text-brand rounded-2xl flex items-center justify-center text-xl mb-4 group-hover:bg-brand group-hover:text-white transition-colors">
                <i class="fas fa-users"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Enrolled</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total_enrolled'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Active Student Body</p>
        </a>

        <a href="{{ route('staff.admission.queries') }}" class="block bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50 hover:border-amber-300 hover:shadow-amber-200 transition-all cursor-pointer group">
            <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center text-xl mb-4 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                <i class="fas fa-question-circle"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Open Queries</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['queries'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Applicant messages</p>
        </a>
    </div>

    <!-- Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-tasks text-brand"></i> Primary Actions
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('staff.registrations', ['status' => 'pending']) }}" class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-brand hover:text-white transition-all text-center">
                    <i class="fas fa-window-restore text-2xl mb-2"></i>
                    <p class="text-sm font-bold">Open Registration Window</p>
                </a>
                <a href="{{ route('staff.admission.policies') }}" class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-brand hover:text-white transition-all text-center group">
                    <i class="fas fa-file-contract text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <p class="text-sm font-bold">Manage Policies</p>
                    <p class="text-[9px] uppercase font-black opacity-40 mt-1">Registrar Role</p>
                </a>
                <a href="{{ route('staff.admission.batches') }}" class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-brand hover:text-white transition-all text-center group">
                    <i class="fas fa-layer-group text-2xl mb-2 group-hover:scale-110 transition-transform"></i>
                    <p class="text-sm font-bold">Manage Batches</p>
                    <p class="text-[9px] uppercase font-black opacity-40 mt-1">Intake Control</p>
                </a>
                <a href="{{ route('staff.admission.teachers.create') }}" class="p-4 bg-brand/5 rounded-2xl border border-brand/20 hover:bg-brand hover:text-white transition-all text-center group">
                    <i class="fas fa-user-plus text-2xl mb-2 group-hover:scale-110 transition-transform text-brand group-hover:text-white"></i>
                    <p class="text-sm font-bold text-brand group-hover:text-white">Register Teacher</p>
                    <p class="text-[9px] uppercase font-black opacity-40 mt-1">Create Login Account</p>
                </a>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-bullhorn text-brand"></i> Admissions News
            </h3>
            <div class="space-y-4">
                <div class="p-4 bg-emerald-50 text-emerald-700 rounded-2xl text-sm font-bold">
                    New Intake 2026/27 is now live for all technical courses.
                </div>
                <div class="p-4 bg-sky-50 text-sky-700 rounded-2xl text-sm font-bold">
                    Update: NHC Campus capacity increased by 15%.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
