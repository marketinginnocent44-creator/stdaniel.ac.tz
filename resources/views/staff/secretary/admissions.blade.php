@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Admissions Pipeline</h2>
            <p class="text-slate-500 font-medium mt-1">Review and process incoming student applications for official enrollment.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <!-- Pending -->
        <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-sm relative overflow-hidden group transition-all hover:border-amber-200">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full flex items-center justify-center opacity-50 group-hover:scale-110 transition-transform">
                <i class="fas fa-history text-3xl text-amber-500"></i>
            </div>
            <div class="relative z-10">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Queue Management</div>
                <div class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['pending'] }}</div>
                <div class="text-[10px] font-bold text-amber-600 mt-2 uppercase tracking-tighter">Requires Office Review</div>
            </div>
        </div>

        <!-- Admitted -->
        <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-sm relative overflow-hidden group transition-all hover:border-emerald-200">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center opacity-50 group-hover:scale-110 transition-transform">
                <i class="fas fa-check-double text-3xl text-emerald-500"></i>
            </div>
            <div class="relative z-10">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Successful Batch</div>
                <div class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['accepted'] }}</div>
                <div class="text-[10px] font-bold text-emerald-600 mt-2 uppercase tracking-tighter">Moved to Registrar</div>
            </div>
        </div>

        <!-- Rejected -->
        <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-sm relative overflow-hidden group transition-all hover:border-rose-200">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50 rounded-full flex items-center justify-center opacity-50 group-hover:scale-110 transition-transform">
                <i class="fas fa-ban text-3xl text-rose-500"></i>
            </div>
            <div class="relative z-10">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Ineligible Count</div>
                <div class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['rejected'] }}</div>
                <div class="text-[10px] font-bold text-rose-600 mt-2 uppercase tracking-tighter">Archived Applications</div>
            </div>
        </div>
    </div>

    <!-- Filter Panel -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 mb-12">
        <form method="GET" class="flex flex-col md:flex-row gap-8 items-end">
            <div class="w-full md:flex-1">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Registry Type</label>
                <div class="relative">
                    <select name="status" class="w-full pl-5 pr-12 py-4 appearance-none bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold text-slate-700 transition-all">
                        <option value="all">All Pipeline Entries</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Office Review</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Verified Enrolled</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Archived Applications</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-slate-400">
                        <i class="fas fa-caret-down"></i>
                    </div>
                </div>
            </div>
            
            <div class="w-full md:flex-1">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Start Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold text-slate-700 transition-all">
            </div>

            <div class="w-full md:flex-1">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">End Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-sm font-bold text-slate-700 transition-all">
            </div>
            
            <div class="w-full md:w-auto">
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-slate-900 hover:bg-black text-white text-[10px] font-black rounded-2xl transition-all shadow-xl hover:shadow-black/20 flex items-center justify-center gap-3 uppercase tracking-widest">
                    <i class="fas fa-sync-alt"></i> Synchronize
                </button>
            </div>
        </form>
    </div>

    <!-- Applications List -->
    <div class="space-y-8">
        @if(isset($is_restricted) && $is_restricted)
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-20 text-center">
                <div class="w-32 h-32 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-8 border border-amber-100 shadow-sm">
                    <i class="fas fa-lock text-5xl text-amber-300"></i>
                </div>
                <h3 class="text-2xl font-black text-slate-900 mb-3 uppercase tracking-tighter">Identity Protection Active</h3>
                <p class="text-slate-500 font-bold text-sm max-w-sm mx-auto leading-relaxed">As per institutional privacy protocols, the Secretary Office is permitted to view <strong>pipeline volume</strong> only. Individual dossiers are restricted to the Admission Office.</p>
                <div class="mt-8 flex justify-center gap-4">
                    <div class="px-6 py-2 bg-slate-100 rounded-full text-[10px] font-black text-slate-400 uppercase tracking-widest">Protocol 6.1.A</div>
                </div>
            </div>
        @else
            @forelse($registrations as $registration)
            <!-- ... existing registration card ... -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden transition-all hover:shadow-xl hover:-translate-y-1 group">
                <!-- (Rest of the card content) -->
            </div>
            @empty
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-24 text-center">
                <div class="w-36 h-36 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-10 border border-slate-50 shadow-inner">
                    <i class="fas fa-inbox text-6xl text-slate-200"></i>
                </div>
                <h3 class="text-3xl font-black text-slate-900 mb-4 uppercase tracking-tighter">Pipeline Empty</h3>
                <p class="text-slate-400 font-bold text-sm max-w-md mx-auto leading-relaxed">No student applications were found in the current pipeline.</p>
            </div>
            @endforelse
        @endif
    </div>

    @if($registrations->hasPages())
    <div class="mt-12 flex justify-end">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-3">
            {{ $registrations->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>
@endsection