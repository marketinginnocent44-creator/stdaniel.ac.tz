@extends('staff.layouts.chancellor-layout') {{-- Reusing Chancellor layout for high executive positions --}}

@section('chancellor_content')
<div class="animate-slide-up">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div>
            <h2 class="text-3xl font-black text-executive-900 tracking-tight">Vice Chancellor's Hub</h2>
            <p class="text-executive-500 font-medium mt-1">Operational leadership and institutional management oversight.</p>
        </div>
        <div class="flex gap-3">
            <button class="px-6 py-3 bg-white border border-executive-200 rounded-2xl font-bold text-executive-700 hover:bg-executive-50 transition-all flex items-center gap-2">
                <i class="fas fa-file-invoice text-executive-400"></i> Semester Reports
            </button>
            <button class="px-6 py-3 bg-brand text-white rounded-2xl font-bold hover:shadow-lg hover:shadow-brand/20 transition-all flex items-center gap-2">
                <i class="fas fa-users-cog"></i> Staff Governance
            </button>
        </div>
    </div>

    <!-- Executive Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="executive-card p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-sky-50 text-sky-600 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <p class="text-[10px] font-bold text-executive-400 uppercase tracking-widest">Total Enrollment</p>
            <h3 class="text-3xl font-black text-executive-900 mt-1">{{ $stats['total_students'] }}</h3>
            <p class="text-xs text-executive-500 mt-2 font-medium">Across all campuses</p>
        </div>

        <div class="executive-card p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-user-tie"></i>
                </div>
            </div>
            <p class="text-[10px] font-bold text-executive-400 uppercase tracking-widest">Staff Body</p>
            <h3 class="text-3xl font-black text-executive-900 mt-1">{{ $stats['total_staff'] }}</h3>
            <p class="text-xs text-executive-500 mt-2 font-medium">Academic & Admin</p>
        </div>

        <div class="executive-card p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-book"></i>
                </div>
            </div>
            <p class="text-[10px] font-bold text-executive-400 uppercase tracking-widest">Active Programs</p>
            <h3 class="text-3xl font-black text-executive-900 mt-1">{{ $stats['active_courses'] }}</h3>
            <p class="text-xs text-executive-500 mt-2 font-medium">Technical Trades</p>
        </div>

        <div class="executive-card p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-gavel"></i>
                </div>
            </div>
            <p class="text-[10px] font-black text-executive-400 uppercase tracking-widest">Pending Decisions</p>
            <h3 class="text-3xl font-black text-executive-900 mt-1">0{{ $stats['pending_decisions'] }}</h3>
            <p class="text-xs text-executive-500 mt-2 font-medium">Operational Approvals</p>
        </div>
    </div>

    <!-- Management Controls -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 executive-card p-8">
            <h3 class="text-xl font-black text-executive-900 mb-6 flex items-center gap-3">
                <i class="fas fa-project-diagram text-brand"></i> Departmental Oversight
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <button class="p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:bg-slate-900 hover:text-white transition-all text-center">
                    <i class="fas fa-graduation-cap text-2xl mb-2"></i>
                    <p class="text-xs font-black uppercase">Academics</p>
                </button>
                <button class="p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:bg-slate-900 hover:text-white transition-all text-center">
                    <i class="fas fa-coins text-2xl mb-2"></i>
                    <p class="text-xs font-black uppercase">Finances</p>
                </button>
                <button class="p-6 bg-slate-50 rounded-3xl border border-slate-100 hover:bg-slate-900 hover:text-white transition-all text-center">
                    <i class="fas fa-tools text-2xl mb-2"></i>
                    <p class="text-xs font-black uppercase">Operations</p>
                </button>
            </div>
        </div>

        <div class="executive-card p-8">
            <h3 class="text-xl font-black text-executive-900 mb-6 flex items-center gap-3">
                <i class="fas fa-chart-pie text-brand"></i> Key Indicators
            </h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-xs font-black uppercase mb-1">
                        <span>Academic Progress</span>
                        <span>82%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="bg-brand h-full" style="width: 82%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-black uppercase mb-1">
                        <span>Financial Target</span>
                        <span>65%</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full" style="width: 65%"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Governance Module Grid -->
    <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <!-- Council Decisions -->
        @include('staff.chancellor.governance.decisions')

        <!-- Institutional Performance Snapshot -->
        @include('staff.chancellor.governance.performance', ['kpis' => \App\Models\PerformanceIndicator::all()])
    </div>
</div>
</div>
@endsection
