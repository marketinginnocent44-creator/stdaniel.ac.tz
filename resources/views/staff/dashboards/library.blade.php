@extends('staff.layouts.secretary-layout')

@section('header_title', 'Library Management Dashboard')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Digital & Physical Library Hub</h2>
        <p class="text-slate-500 font-medium mt-1">Manage cataloging, book borrowing, and student memberships.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-sky-50 text-sky-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-book-reader"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Books Borrowed</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['books_borrowed'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Active loans</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Overdue Books</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['overdue_books'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Fines pending</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-plus-circle"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">New Arrivals</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['new_arrivals'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Current month</p>
        </div>

        <div class="bg-white p-6 rounded-[32px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <div class="w-12 h-12 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center text-xl mb-4">
                <i class="fas fa-id-card"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Active Members</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['active_members'] }}</h3>
            <p class="text-xs text-slate-500 mt-2">Registered students</p>
        </div>
    </div>

    <!-- Catalog Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-search text-brand"></i> Catalog Management
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <button class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-brand hover:text-white transition-all text-center">
                    <i class="fas fa-plus text-xl mb-1"></i>
                    <p class="text-xs font-bold">Add Book</p>
                </button>
                <button class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-brand hover:text-white transition-all text-center">
                    <i class="fas fa-list text-xl mb-1"></i>
                    <p class="text-xs font-bold">View Catalog</p>
                </button>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[40px] border border-slate-200 shadow-xl shadow-slate-200/50">
            <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                <i class="fas fa-bell text-brand"></i> Overdue Alerts
            </h3>
            <div class="space-y-4">
                <div class="p-4 bg-red-50 text-red-700 rounded-2xl flex justify-between items-center">
                    <span class="text-sm font-bold">15 Overdue Notices Pending</span>
                    <button class="px-3 py-1 bg-red-600 text-white text-[10px] font-black rounded-lg uppercase">Send All</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
