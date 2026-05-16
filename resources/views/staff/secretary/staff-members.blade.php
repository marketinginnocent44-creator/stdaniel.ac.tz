@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Active Staff Members</h2>
            <p class="text-slate-500 font-medium mt-1">Institutional Staff Directory • Authorized Personnel Registry</p>
        </div>
    </div>

    <!-- Search and Filter Panel -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 mb-12">
        <form method="GET" class="flex flex-col md:flex-row gap-6 items-end">
            <div class="flex-1 w-full">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Staff Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <input type="text" name="search" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 transition-all text-sm font-bold text-slate-700" placeholder="Search by name, email, phone, or employee ID..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="w-full md:w-56">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Staff Role</label>
                <div class="relative">
                    <select name="role" class="w-full pl-5 pr-12 py-4 appearance-none bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 transition-all text-sm font-bold text-slate-700">
                        <option value="all">All Roles</option>
                        @foreach($roles as $role)
                        <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $role)) }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-caret-down"></i>
                    </div>
                </div>
            </div>

            <div class="w-full md:w-auto">
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-slate-900 hover:bg-black text-white text-[10px] font-black rounded-2xl transition-all shadow-xl hover:shadow-black/20 flex items-center justify-center gap-3 uppercase tracking-widest">
                    <i class="fas fa-filter"></i> Apply
                </button>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col transition-all hover:shadow-md">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <h3 class="font-black text-slate-800 flex items-center gap-3 uppercase text-xs tracking-widest">
                <i class="fas fa-users text-blue-600"></i> Active Staff Registry ({{ $staff->total() }} Members)
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-white text-slate-400 text-[9px] uppercase tracking-widest font-black border-b border-slate-50">
                        <th class="py-4 px-8">Employee ID</th>
                        <th class="py-4 px-8">Staff Name</th>
                        <th class="py-4 px-8">Email</th>
                        <th class="py-4 px-8">Phone</th>
                        <th class="py-4 px-8">Role</th>
                        <th class="py-4 px-8">Specialization</th>
                        <th class="py-4 px-8 text-right pr-12">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-50">
                    @forelse($staff as $member)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="py-6 px-8">
                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-50/50 text-blue-600 text-[9px] font-black border border-blue-50 tracking-widest uppercase">
                                {{ $member->employee_id }}
                            </span>
                        </td>
                        <td class="py-6 px-8">
                            <div class="font-black text-slate-900 text-xs leading-none mb-2 uppercase group-hover:text-blue-700 transition-colors">{{ $member->name }}</div>
                            <div class="text-[9px] text-slate-400 font-bold uppercase tracking-tight">Joined: {{ $member->joining_date ? $member->joining_date->format('M d, Y') : 'N/A' }}</div>
                        </td>
                        <td class="py-6 px-8">
                            <div class="text-[9px] flex items-center text-slate-500 font-bold uppercase tracking-tight"><i class="far fa-envelope-open w-4 text-blue-500"></i> {{ $member->email }}</div>
                        </td>
                        <td class="py-6 px-8">
                            <div class="text-[9px] flex items-center text-slate-500 font-bold uppercase tracking-tight"><i class="fas fa-mobile-alt w-4 text-blue-500"></i> {{ $member->phone ?? 'NOT PROVIDED' }}</div>
                        </td>
                        <td class="py-6 px-8">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $member->role === 'admin' ? 'bg-purple-50 text-purple-700 border border-purple-100' : ($member->role === 'secretary' ? 'bg-amber-50 text-amber-700 border border-amber-100' : ($member->role === 'admission' ? 'bg-blue-50 text-blue-700 border border-blue-100' : ($member->role === 'accountant' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : ($member->role === 'examination_officer' ? 'bg-indigo-50 text-indigo-700 border border-indigo-100' : 'bg-slate-50 text-slate-700 border border-slate-100'))))) }}">
                                {{ ucfirst(str_replace('_', ' ', $member->role)) }}
                            </span>
                        </td>
                        <td class="py-6 px-8">
                            <div class="font-black text-slate-800 text-[10px] uppercase">{{ $member->specialization ?? 'N/A' }}</div>
                        </td>
                        <td class="py-6 px-8 text-right pr-12">
                            <a href="mailto:{{ $member->email }}" class="inline-flex items-center gap-3 px-6 py-2.5 bg-white text-slate-800 hover:bg-black hover:text-white rounded-xl font-black transition-all text-[9px] shadow-sm border border-slate-100 tracking-widest uppercase">
                                <i class="fas fa-envelope text-xs"></i> Email
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-24 text-center">
                            <i class="fas fa-users text-6xl text-slate-50 mb-6"></i>
                            <h4 class="text-2xl font-black text-slate-800 mb-2 uppercase tracking-tight">No Active Staff</h4>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">No active staff members match the current filters.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($staff->hasPages())
    <div class="mt-12 flex justify-end">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-3">
            {{ $staff->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>
@endsection