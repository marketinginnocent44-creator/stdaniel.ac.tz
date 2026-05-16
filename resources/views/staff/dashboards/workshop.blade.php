@extends('staff.layouts.secretary-layout')

@section('header_title', 'Workshop Management Dashboard')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Workshop & Projects Hub</h2>
        <p class="text-slate-500 font-medium mt-1">Monitor tool inventory, practical projects, and safety standards.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-tools"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tools in Use</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['tools_in_use'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Currently checked out</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-hammer"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Active Projects</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['active_projects'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Ongoing practicals</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-hard-hat"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Safety Status</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['safety_checks'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Latest audit pass</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-slate-50 text-slate-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-box"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Material Stock</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['material_stock'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Inventory levels</p>
        </div>
    </div>

    <!-- Monitoring Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-list-check text-brand"></i> Inventory Management
            </h3>
            <div class="space-y-4">
                <button class="w-full p-4 bg-slate-50 rounded-2xl flex items-center justify-between hover:bg-slate-100 transition-all">
                    <span class="font-bold">Check-in / Out Tools</span>
                    <i class="fas fa-arrow-right text-slate-400"></i>
                </button>
                <button class="w-full p-4 bg-slate-50 rounded-2xl flex items-center justify-between hover:bg-slate-100 transition-all">
                    <span class="font-bold">Request Consumables</span>
                    <i class="fas fa-plus-circle text-slate-400"></i>
                </button>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-shield-alt text-brand"></i> Safety Protocols
            </h3>
            <div class="p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl">
                <p class="text-sm font-bold">Safety Briefing Required: Welding Shop 02 (Tomorrow 08:00 AM)</p>
            </div>
        </div>
    </div>
</div>
@endsection
