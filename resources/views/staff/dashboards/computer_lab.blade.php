@extends('staff.layouts.secretary-layout')

@section('header_title', 'Computer Lab Dashboard')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">ICT & Lab Management</h2>
        <p class="text-slate-500 font-medium mt-1">Monitor network health, workstation status, and student IT support.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-desktop"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Active Stations</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['active_workstations'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Currently operational</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-wifi"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Network Status</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['network_status'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Campus Connectivity</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-headset"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">IT Help Tickets</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['help_tickets'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Pending resolution</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-sky-50 text-sky-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Upcoming Labs</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['upcoming_labs'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Scheduled sessions</p>
        </div>
    </div>

    <!-- Network Health & Lab Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-server text-brand"></i> Lab Controls
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <button class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-slate-900 hover:text-white transition-all">
                    <i class="fas fa-lock text-xl mb-1"></i>
                    <p class="text-xs font-bold">Lock Lab</p>
                </button>
                <button class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-sky-500 hover:text-white transition-all">
                    <i class="fas fa-sync text-xl mb-1"></i>
                    <p class="text-xs font-bold">Update OS</p>
                </button>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-info-circle text-brand"></i> Help Desk
            </h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl">
                    <div>
                        <p class="font-bold text-sm">Station 14: Keyboard Fault</p>
                        <p class="text-[10px] text-slate-500 uppercase font-black mt-1">High Priority</p>
                    </div>
                    <button class="px-3 py-1 bg-brand text-white text-[10px] font-black rounded-lg uppercase">Resolve</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
