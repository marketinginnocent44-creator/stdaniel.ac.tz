@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">System Alerts & Action Center</h2>
            <p class="text-slate-500 font-medium mt-1">Real-time Registry Signals • Priority Queue & Administrative Tasking.</p>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" class="bg-white border border-slate-100 shadow-sm text-[10px] font-black text-slate-500 px-6 py-3 rounded-2xl hover:bg-slate-900 hover:text-white transition-all flex items-center gap-3 uppercase tracking-widest">
                <i class="fas fa-check-double text-emerald-500"></i>
                Synchronize All
            </button>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="space-y-8 max-w-5xl">
        <!-- Admissions Notification -->
        @if($notifications['new_applications'] > 0)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-8 flex flex-col lg:flex-row lg:items-center gap-8 group hover:shadow-xl hover:-translate-y-1 transition-all relative overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-2 bg-amber-500"></div>
            <div class="w-20 h-20 rounded-[1.8rem] bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 shadow-inner border border-amber-100">
                <i class="fas fa-user-clock text-3xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center gap-4 mb-3">
                    <h4 class="font-black text-slate-900 text-xl uppercase tracking-tighter leading-none">Incoming Applications</h4>
                    <span class="px-4 py-1 rounded-full bg-amber-100 text-amber-800 text-[9px] font-black uppercase tracking-widest animate-pulse">Action Required</span>
                </div>
                <p class="text-slate-500 text-xs font-bold leading-relaxed">System detection: <span class="font-black text-slate-900">{{ $notifications['new_applications'] }}</span> student applications are currently awaiting administrative review and admission decision.</p>
            </div>
            <div class="shrink-0 lg:self-center mt-3 lg:mt-0">
                <a href="{{ route('staff.secretary.admissions') }}" class="inline-flex px-10 py-4 bg-slate-900 text-white hover:bg-black text-[10px] font-black rounded-2xl transition-all shadow-xl shadow-black/20 uppercase tracking-widest border border-slate-900">
                    Review Pipeline
                </a>
            </div>
        </div>
        @endif

        <!-- Requests Notification -->
        @if($notifications['pending_requests'] > 0)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-8 flex flex-col lg:flex-row lg:items-center gap-8 group hover:shadow-xl hover:-translate-y-1 transition-all relative overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-2 bg-blue-600"></div>
            <div class="w-20 h-20 rounded-[1.8rem] bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 shadow-inner border border-blue-50">
                <i class="fas fa-envelope-open text-3xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center gap-4 mb-3">
                    <h4 class="font-black text-slate-900 text-xl uppercase tracking-tighter leading-none">Student Service Req</h4>
                </div>
                <p class="text-slate-500 text-xs font-bold leading-relaxed">System state: <span class="font-black text-slate-900">{{ $notifications['pending_requests'] }}</span> pending service requests from enrolled students requiring registry resolution.</p>
            </div>
            <div class="shrink-0 lg:self-center mt-3 lg:mt-0">
                <a href="{{ route('staff.secretary.requests') }}" class="inline-flex px-10 py-4 bg-slate-900 text-white hover:bg-black text-[10px] font-black rounded-2xl transition-all shadow-xl shadow-black/20 uppercase tracking-widest border border-slate-900">
                    Process Signal
                </a>
            </div>
        </div>
        @endif

        <!-- Appointments Notification -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-8 flex flex-col lg:flex-row lg:items-center gap-8 group hover:shadow-xl hover:-translate-y-1 transition-all relative overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-2 bg-emerald-500"></div>
            <div class="w-20 h-20 rounded-[1.8rem] bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 shadow-inner border border-emerald-50">
                <i class="fas fa-calendar-check text-3xl"></i>
            </div>
            <div class="flex-grow">
                <div class="flex items-center gap-4 mb-3">
                    <h4 class="font-black text-slate-900 text-xl uppercase tracking-tighter leading-none">Agenda Heartbeat</h4>
                </div>
                <p class="text-slate-500 text-xs font-bold leading-relaxed">
                    @if($notifications['today_appointments'] > 0)
                        Operational Overview: <span class="font-black text-slate-900">{{ $notifications['today_appointments'] }}</span> scheduled appointments or meetings are active for the current calendar cycle.
                    @else
                        Operational Overview: No appointments scheduled for the current cycle. Registry protocol suggests catching up on pending documentation tasks.
                    @endif
                </p>
            </div>
            <div class="shrink-0 lg:self-center mt-3 lg:mt-0">
                <a href="{{ route('staff.secretary.appointments') }}" class="inline-flex px-10 py-4 bg-slate-900 text-white hover:bg-black text-[10px] font-black rounded-2xl transition-all shadow-xl shadow-black/20 uppercase tracking-widest border border-slate-900">
                    Sync Calendar
                </a>
            </div>
        </div>

        @if($notifications['new_applications'] == 0 && $notifications['pending_requests'] == 0 && $notifications['today_appointments'] == 0)
        <!-- Empty State -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-24 text-center">
            <div class="w-36 h-36 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-10 border border-slate-50 shadow-inner">
                <i class="fas fa-check-circle text-6xl text-emerald-400"></i>
            </div>
            <h3 class="text-3xl font-black text-slate-900 mb-4 uppercase tracking-tighter">Registry Zero</h3>
            <p class="text-slate-400 font-bold text-sm max-w-sm mx-auto leading-relaxed">System state optimized. You have no urgent alerts or pending actions requiring immediate registry intervention.</p>
        </div>
        @endif
    </div>
</div>
@endsection