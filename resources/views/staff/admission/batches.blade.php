@extends('staff.layouts.secretary-layout')

@section('header_title', 'Admission Batch Management')

@section('secretary_content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Admission Batches</h2>
            <p class="text-slate-500 font-medium mt-1">Define intake cohorts and automated registration number patterns.</p>
        </div>
        <button onclick="document.getElementById('batchModal').classList.remove('hidden')" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> New Batch Entry
        </button>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl font-bold text-sm animate-slide-up">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-600 rounded-2xl font-bold text-sm animate-slide-up">
        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
    </div>
    @endif

    <!-- Batches List -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
            <h3 class="font-black text-slate-800 uppercase text-xs tracking-widest flex items-center gap-2">
                <i class="fas fa-layer-group text-brand"></i> Active & Historical Batches
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-8 py-5">Batch Details</th>
                        <th class="px-8 py-5">Prefix / Pattern</th>
                        <th class="px-8 py-5">Progress</th>
                        <th class="px-8 py-5">Status</th>
                        <th class="px-8 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($batches as $batch)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $batch->name }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">Academic Year {{ $batch->academic_year }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <code class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[11px] font-black uppercase tracking-tight">
                                {{ $batch->prefix }}XXXX
                            </code>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="text-sm font-bold text-slate-900">{{ $batch->last_number }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase">Students Enrolled</div>
                            </div>
                            <div class="w-32 h-1 bg-slate-100 rounded-full mt-2 overflow-hidden">
                                <div class="bg-brand h-full" style="width: {{ min(100, ($batch->last_number / 100) * 100) }}%"></div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight 
                                @if($batch->is_active) bg-emerald-50 text-emerald-600 
                                @else bg-slate-100 text-slate-400 @endif">
                                {{ $batch->is_active ? 'Active Intake' : 'Archived' }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <form action="{{ route('staff.admission.batches.toggle', $batch->id) }}" method="POST">
                                    @csrf
                                    <button class="p-2.5 bg-slate-50 text-slate-400 hover:text-sky-600 hover:bg-sky-50 rounded-xl transition-all" title="Toggle Status">
                                        <i class="fas @if($batch->is_active) fa-toggle-on @else fa-toggle-off @endif"></i>
                                    </button>
                                </form>
                                <form action="{{ route('staff.admission.batches.delete', $batch->id) }}" method="POST" onsubmit="return confirm('Delete this batch record? This action cannot be undone.');">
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
                        <td colspan="5" class="px-8 py-10 text-center">
                            <div class="flex flex-col items-center opacity-40">
                                <i class="fas fa-layer-group text-4xl mb-4"></i>
                                <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">No admission batches found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-slate-50">
            {{ $batches->links() }}
        </div>
    </div>
</div>

<!-- Modal -->
<div id="batchModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-2xl overflow-hidden shadow-2xl animate-slide-up">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Create Admission Batch</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Intake Configuration Registry</p>
            </div>
            <button onclick="document.getElementById('batchModal').classList.add('hidden')" class="p-3 bg-white rounded-2xl text-slate-400 hover:text-slate-900 shadow-sm border border-slate-100 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('staff.admission.batches.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Batch Name</label>
                <input type="text" name="name" required placeholder="e.g. JANUARY 2026 INTAKE (MAIN CAMPUS)" class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-sky-100 transition-all outline-none uppercase font-bold">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">ID Prefix Pattern</label>
                    <input type="text" name="prefix" required placeholder="e.g. SDV/2026/A/" class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-sky-100 transition-all outline-none font-bold uppercase">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Academic Year</label>
                    <input type="number" name="academic_year" value="{{ date('Y') }}" required class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-sky-100 transition-all outline-none font-bold">
                </div>
            </div>
            
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Starting Sequence Number</label>
                <input type="number" name="start_number" value="1" required class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-sky-100 transition-all outline-none font-bold">
                <p class="text-[9px] text-slate-400 font-bold mt-2 uppercase tracking-tight">The first student in this batch will be assigned ID: [PREFIX]0001</p>
            </div>
            
            <div class="p-4 bg-amber-50 rounded-2xl border border-amber-100 flex items-start gap-3">
                <i class="fas fa-info-circle text-amber-500 mt-1"></i>
                <p class="text-[11px] text-amber-700 font-medium leading-relaxed">
                    Important: Automated student ID generation relies on the active status of the batch. Ensure only one batch is active per intake period to avoid sequence overlaps.
                </p>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-black py-5 rounded-2xl hover:shadow-xl transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                    <i class="fas fa-save"></i> Initialize Batch
                </button>
                <button type="button" onclick="document.getElementById('batchModal').classList.add('hidden')" class="px-8 bg-slate-50 text-slate-400 font-black py-5 rounded-2xl uppercase tracking-widest text-xs hover:bg-slate-100 transition-all">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
