@extends('staff.layouts.chancellor-layout')

@section('chancellor_content')
<div class="animate-slide-up">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div>
            <h2 class="text-3xl font-black text-executive-900 tracking-tight">Chancellor's Executive Hub</h2>
            <p class="text-executive-500 font-medium mt-1">High-level strategic oversight and institutional decision making.</p>
        </div>
        <div class="flex gap-3">
            <button class="px-6 py-3 bg-white border border-executive-200 rounded-2xl font-bold text-executive-700 hover:bg-executive-50 transition-all flex items-center gap-2">
                <i class="fas fa-file-invoice text-executive-400"></i> Annual Reports
            </button>
            <button class="px-6 py-3 bg-brand text-white rounded-2xl font-bold hover:shadow-lg hover:shadow-brand/20 transition-all flex items-center gap-2">
                <i class="fas fa-gavel"></i> Strategic Approvals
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
            <h3 class="text-3xl font-black text-executive-900 mt-1">{{ $stats['total_students'] ?? 0 }}</h3>
            <p class="text-xs text-executive-500 mt-2 font-medium">Verified student body</p>
        </div>

        <div class="executive-card p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
            <p class="text-[10px] font-bold text-executive-400 uppercase tracking-widest">Annual Revenue</p>
            <h3 class="text-3xl font-black text-executive-900 mt-1">{{ $stats['annual_revenue'] ?? '0' }}</h3>
            <p class="text-xs text-executive-500 mt-2 font-medium">Financial health</p>
        </div>

        <div class="executive-card p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>
            <p class="text-[10px] font-bold text-executive-400 uppercase tracking-widest">Graduation Rate</p>
            <h3 class="text-3xl font-black text-executive-900 mt-1">{{ $stats['graduation_rate'] ?? '0' }}%</h3>
            <p class="text-xs text-executive-500 mt-2 font-medium">Academic success</p>
        </div>

        <div class="executive-card p-6">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-xl">
                    <i class="fas fa-project-diagram"></i>
                </div>
            </div>
            <p class="text-[10px] font-black text-executive-400 uppercase tracking-widest">Active Projects</p>
            <h3 class="text-3xl font-black text-executive-900 mt-1">0{{ $stats['active_projects'] ?? 0 }}</h3>
            <p class="text-xs text-executive-500 mt-2 font-medium">Strategic initiatives</p>
        </div>
    </div>

    <!-- Governance Module Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Main Column (Left) -->
        <div class="lg:col-span-8 space-y-8">
            <!-- 1. Policies & Regulations -->
            @include('staff.chancellor.governance.policies')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- 2. Governing Council Decisions -->
                @include('staff.chancellor.governance.decisions')

                <!-- 4. Risk & Issue Tracking -->
                @include('staff.chancellor.governance.risks')
            </div>
        </div>

        <!-- Sidebar (Right) -->
        <div class="lg:col-span-4 space-y-8">
            <!-- 5. Institutional Performance Snapshot -->
            @include('staff.chancellor.governance.performance')

            <!-- 3. Compliance Dashboard -->
            @include('staff.chancellor.governance.compliance')

            <!-- 6. Executive Reports -->
            @include('staff.chancellor.governance.reports')
        </div>
    </div>
</div>
@endsection
