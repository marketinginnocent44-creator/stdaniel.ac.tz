@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Governing Council Registry</h2>
            <p class="text-slate-500 font-medium mt-1">Record and transmit official council decisions to executive offices.</p>
        </div>
        <button onclick="document.getElementById('decisionModal').classList.remove('hidden')" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> New Decision Record
        </button>
    </div>

    <!-- Council Decisions List -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
            <h3 class="font-black text-slate-800 uppercase text-xs tracking-widest flex items-center gap-2">
                <i class="fas fa-gavel text-amber-500"></i> Recorded Decisions
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-8 py-5">Meeting Date</th>
                        <th class="px-8 py-5">Agenda Title</th>
                        <th class="px-8 py-5">Summary</th>
                        <th class="px-8 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($decisions as $decision)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $decision->meeting_date->format('M d, Y') }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">Registry #{{ $decision->id }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-black text-slate-800 uppercase tracking-tight">{{ $decision->agenda_title }}</div>
                        </td>
                        <td class="px-8 py-6 max-w-md">
                            <p class="text-xs text-slate-600 line-clamp-2">{{ $decision->decision_summary }}</p>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <form action="{{ route('staff.secretary.council-decisions.delete', $decision->id) }}" method="POST" onsubmit="return confirm('Remove this decision from registry?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-2.5 bg-slate-50 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <i class="fas fa-folder-open text-4xl mb-4"></i>
                                <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">No decisions recorded yet</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-slate-50">
            {{ $decisions->links() }}
        </div>
    </div>
</div>

<!-- Modal -->
<div id="decisionModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-2xl overflow-hidden shadow-2xl animate-slide-up">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Record Council Decision</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Internal Registry Protocol</p>
            </div>
            <button onclick="document.getElementById('decisionModal').classList.add('hidden')" class="p-3 bg-white rounded-2xl text-slate-400 hover:text-slate-900 shadow-sm border border-slate-100 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('staff.secretary.council-decisions.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Meeting Date</label>
                    <input type="date" name="meeting_date" required class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Agenda Title</label>
                    <input type="text" name="agenda_title" required placeholder="e.g. INFRASTRUCTURE EXPANSION" class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all outline-none uppercase font-bold">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Decision Summary</label>
                <textarea name="decision_summary" rows="5" required placeholder="Describe the final decision and key points..." class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-blue-100 transition-all outline-none"></textarea>
            </div>
            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-black py-5 rounded-2xl hover:shadow-xl transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane"></i> Record & Transmit
                </button>
                <button type="button" onclick="document.getElementById('decisionModal').classList.add('hidden')" class="px-8 bg-slate-50 text-slate-400 font-black py-5 rounded-2xl uppercase tracking-widest text-xs hover:bg-slate-100 transition-all">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
