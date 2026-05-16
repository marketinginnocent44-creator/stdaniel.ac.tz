@extends('staff.layouts.secretary-layout')

@section('header_title', 'Warden Office Dashboard')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Hostel & Student Residence Hub</h2>
        <p class="text-slate-500 font-medium mt-1">Manage student housing, room allocations, and campus life welfare.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-sky-50 text-sky-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-bed"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Residents</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total_residents'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Currently housed</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-door-open"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Available Beds</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['available_beds'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Ready for allocation</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-clock"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Room Requests</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['pending_requests'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Awaiting processing</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-tools"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Maintenance</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['maintenance_issues'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Open work orders</p>
        </div>
    </div>

    <!-- Welfare & Rules -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-user-shield text-brand"></i> Student Welfare
            </h3>
            <div class="space-y-4">
                <button class="w-full p-4 bg-slate-50 rounded-2xl flex items-center justify-between hover:bg-slate-100 transition-all">
                    <span class="font-bold">Process Room Change</span>
                    <i class="fas fa-exchange-alt text-slate-400"></i>
                </button>
                <button class="w-full p-4 bg-slate-50 rounded-2xl flex items-center justify-between hover:bg-slate-100 transition-all">
                    <span class="font-bold">Incident Reporting</span>
                    <i class="fas fa-flag text-slate-400"></i>
                </button>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-home text-brand"></i> Hostel News
            </h3>
            <div class="p-4 bg-sky-50 text-sky-700 rounded-2xl text-sm font-bold">
                Announcement: General hostel cleaning scheduled for Saturday at 09:00 AM.
            </div>
        </div>
    </div>
</div>
@endsection
