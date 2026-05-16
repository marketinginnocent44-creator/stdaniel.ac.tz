@extends('staff.layouts.admission-layout')

@section('header_title', 'Staff Directory')

@section('admission_content')
<div class="animate-fade-in">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-10">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Staff & Teachers</h2>
            <p class="text-slate-500 font-medium mt-1">View and manage all institutional staff accounts across every department.</p>
        </div>
        <a href="{{ route('staff.admission.staff.create') }}" class="bg-brand text-white px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:shadow-xl transition-all flex items-center gap-3">
            <i class="fas fa-user-plus"></i>
            Register New Staff
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <form method="GET" class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm mb-8 flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 space-y-3">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, employee ID or phone…" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-3.5 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all">
        </div>
        <div class="space-y-3 w-full md:w-56">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Filter by Role</label>
            <select name="role_filter" class="w-full bg-slate-50 border-2 border-slate-50 rounded-2xl px-6 py-3.5 font-bold text-slate-700 outline-none focus:border-brand focus:bg-white transition-all appearance-none cursor-pointer">
                <option value="all" @if(request('role_filter') == 'all') selected @endif>All Roles</option>
                @foreach($roles as $role)
                <option value="{{ $role }}" @if(request('role_filter') == $role) selected @endif>{{ ucwords(str_replace('_', ' ', $role)) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="w-full md:w-auto px-8 py-3.5 rounded-2xl bg-brand text-white font-black uppercase tracking-widest text-xs hover:shadow-lg transition-all">
            <i class="fas fa-search mr-2"></i> Search
        </button>
        @if(request('search') || (request('role_filter') && request('role_filter') !== 'all'))
        <a href="{{ route('staff.admission.staff.index') }}" class="w-full md:w-auto px-6 py-3.5 rounded-2xl bg-slate-50 text-slate-500 font-bold uppercase tracking-widest text-xs hover:bg-slate-100 transition-all">
            Clear
        </a>
        @endif
    </form>

    <!-- Staff Table -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                    <th class="px-8 py-6">Staff Details</th>
                    <th class="px-8 py-6">Role</th>
                    <th class="px-8 py-6">Login Email</th>
                    <th class="px-8 py-6">Contact</th>
                    <th class="px-8 py-6 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($staff as $member)
                <tr class="group hover:bg-slate-50/50 transition-all">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-brand/10 text-brand rounded-xl flex items-center justify-center font-bold text-sm shrink-0">
                                {{ substr($member->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-slate-900">{{ $member->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">ID: {{ $member->employee_id ?? 'TBA' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-tight
                            @if($member->role == 'admin') bg-rose-50 text-rose-600
                            @elseif($member->role == 'admission') bg-violet-50 text-violet-600
                            @elseif($member->role == 'secretary') bg-emerald-50 text-emerald-600
                            @elseif($member->role == 'teacher') bg-blue-50 text-blue-600
                            @elseif($member->role == 'bursar') bg-amber-50 text-amber-600
                            @else bg-slate-100 text-slate-500
                            @endif">
                            {{ str_replace('_', ' ', ucwords($member->role)) }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-medium text-slate-700 flex items-center gap-2">
                            <i class="fas fa-envelope text-[10px] text-slate-400"></i>
                            {{ $member->email }}
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-medium text-slate-700">{{ $member->phone ?? 'N/A' }}</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $member->specialization ?? '' }}</div>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight {{ $member->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                            {{ $member->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center text-slate-400">
                        <i class="fas fa-users text-4xl mb-4 block opacity-20"></i>
                        <span class="text-sm font-bold uppercase tracking-widest">No staff members found</span>
                        <p class="text-xs mt-2">Try adjusting your search or filter criteria.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $staff->appends(request()->query())->links() }}
    </div>
</div>
@endsection
