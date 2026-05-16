@extends('staff.layouts.secretary-layout')

@section('header_title', 'Institutional Policies & Regulations')

@section('secretary_content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Registrar Registry</h2>
            <p class="text-slate-500 font-medium mt-1">Manage institutional policies, regulations, and official conduct codes.</p>
        </div>
        <button onclick="document.getElementById('policyModal').classList.remove('hidden')" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> New Policy Entry
        </button>
    </div>

    <!-- Policies List -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
            <h3 class="font-black text-slate-800 uppercase text-xs tracking-widest flex items-center gap-2">
                <i class="fas fa-scroll text-sky-500"></i> Active Regulations
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-8 py-5">Policy Title</th>
                        <th class="px-8 py-5">Category</th>
                        <th class="px-8 py-5">Status</th>
                        <th class="px-8 py-5">Last Updated</th>
                        <th class="px-8 py-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($policies as $policy)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-900">{{ $policy->title }}</div>
                            <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">Ref #POL-{{ str_pad($policy->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-tight">
                                {{ $policy->category }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight 
                                @if($policy->status == 'Active') bg-emerald-50 text-emerald-600 
                                @elseif($policy->status == 'Pending') bg-amber-50 text-amber-600 
                                @else bg-rose-50 text-rose-600 @endif">
                                {{ $policy->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-sm text-slate-500 font-medium">
                            {{ $policy->last_updated_at ? $policy->last_updated_at->format('M d, Y') : $policy->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <form action="{{ route('staff.admission.policies.delete', $policy->id) }}" method="POST" onsubmit="return confirm('Archive this policy record?');">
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
                                <i class="fas fa-file-contract text-4xl mb-4"></i>
                                <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">No policy records found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-slate-50">
            {{ $policies->links() }}
        </div>
    </div>
</div>

<!-- Modal -->
<div id="policyModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-2xl overflow-hidden shadow-2xl animate-slide-up">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Register Institutional Policy</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest">Registrar Protocol Entry</p>
            </div>
            <button onclick="document.getElementById('policyModal').classList.add('hidden')" class="p-3 bg-white rounded-2xl text-slate-400 hover:text-slate-900 shadow-sm border border-slate-100 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('staff.admission.policies.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Policy Title</label>
                <input type="text" name="title" required placeholder="e.g. STUDENT CODE OF CONDUCT 2026" class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-sky-100 transition-all outline-none uppercase font-bold">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Category</label>
                    <select name="category" required class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-sky-100 transition-all outline-none font-bold">
                        <option value="Academic">Academic</option>
                        <option value="Human Resources">Human Resources</option>
                        <option value="Financial">Financial</option>
                        <option value="Operational">Operational</option>
                        <option value="Student Affairs">Student Affairs</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Initial Status</label>
                    <select name="status" required class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-sky-100 transition-all outline-none font-bold text-amber-600">
                        <option value="Pending">Pending Review</option>
                        <option value="Active">Active (Immediate)</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Policy Description / Summary</label>
                <textarea name="description" rows="4" required placeholder="Describe the policy scope, key regulations, and compliance requirements..." class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 text-sm focus:bg-white focus:ring-4 focus:ring-sky-100 transition-all outline-none font-medium"></textarea>
            </div>
            
            <div class="p-4 bg-sky-50 rounded-2xl border border-sky-100 flex items-start gap-3">
                <i class="fas fa-info-circle text-sky-500 mt-1"></i>
                <p class="text-[11px] text-sky-700 font-medium leading-relaxed">
                    Once registered, this policy will be transmitted to the Chancellor's Governance Hub for final oversight and compliance tracking.
                </p>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-black py-5 rounded-2xl hover:shadow-xl transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                    <i class="fas fa-save"></i> Commit to Registry
                </button>
                <button type="button" onclick="document.getElementById('policyModal').classList.add('hidden')" class="px-8 bg-slate-50 text-slate-400 font-black py-5 rounded-2xl uppercase tracking-widest text-xs hover:bg-slate-100 transition-all">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
