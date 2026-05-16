@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Student Service Requests</h2>
            <p class="text-slate-500 font-medium mt-1">Administrative Support Pipeline • Processing Student Queries & Clearances.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="bg-white border border-slate-100 shadow-sm text-[10px] font-black text-slate-600 px-5 py-2.5 rounded-2xl flex items-center gap-3 uppercase tracking-widest">
                <i class="fas fa-inbox text-blue-600"></i>
                {{ count($requests) }} Pending Signal
            </span>
        </div>
    </div>

    <!-- Requests Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-10">
        @forelse($requests as $req)
        <!-- Request Card -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden flex flex-col h-full group hover:shadow-xl hover:-translate-y-1 transition-all">
            <div class="p-8 border-b border-slate-50 flex justify-between items-start bg-slate-50/30">
                <div class="flex items-start gap-6">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 font-black shrink-0 shadow-sm">
                        {{ substr($req->first_name, 0, 1) }}{{ substr($req->last_name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-black text-slate-900 text-lg mb-1 uppercase tracking-tighter leading-none"><a href="{{ route('staff.secretary.student.view', $req->id) }}" class="hover:text-blue-600 transition-colors">{{ $req->first_name }} {{ $req->last_name }}</a></h3>
                        <div class="text-[10px] font-black text-slate-400 flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-4 mt-2">
                            <span class="flex items-center gap-2 uppercase tracking-widest"><i class="fas fa-id-card text-[9px] text-blue-500"></i> ST-{{ str_pad($req->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span class="hidden sm:inline text-slate-200">|</span>
                            <span class="flex items-center gap-2 uppercase tracking-widest"><i class="fas fa-graduation-cap text-[9px] text-blue-500"></i> {{ $req->course->code ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black bg-amber-50 text-amber-700 border border-amber-100 shrink-0 uppercase tracking-widest animate-pulse">
                    PRIORITY
                </span>
            </div>
            
            <div class="p-8 flex-grow flex flex-col">
                <div class="bg-slate-50/50 rounded-[1.5rem] p-6 border border-slate-50 mb-8 relative">
                    <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-3">Request Payload</div>
                    <p class="text-slate-700 text-xs font-bold leading-relaxed italic">"Institutional review requested for academic standing and standard administrative form processing as initialized via student portal linkage."</p>
                </div>
                
                <div class="mt-auto">
                    <form method="POST" action="{{ route('staff.secretary.request.process', $req->id) }}" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Official Response / Registry Notes</label>
                            <textarea name="notes" rows="4" class="w-full p-5 bg-white border border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-50 focus:border-blue-400 transition-all text-xs font-bold text-slate-700 outline-none resize-none placeholder-slate-300" placeholder="Type administrative response or internal resolution notes..." required></textarea>
                        </div>
                        <div class="flex justify-end gap-4 pt-2">
                            <button type="submit" class="w-full px-8 py-4 bg-slate-900 hover:bg-black text-white text-[10px] font-black rounded-xl transition-all shadow-xl hover:shadow-black/20 flex items-center justify-center gap-3 uppercase tracking-widest">
                                <i class="fas fa-paper-plane"></i> Finalize Response
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-24 text-center">
                <div class="w-36 h-36 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-10 border border-slate-50 shadow-inner">
                    <i class="fas fa-inbox text-6xl text-slate-100"></i>
                </div>
                <h3 class="text-3xl font-black text-slate-900 mb-4 uppercase tracking-tighter">Queue Empty</h3>
                <p class="text-slate-400 font-bold text-sm max-w-md mx-auto leading-relaxed">System state perfect. All student service requests have been processed and resolved.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection