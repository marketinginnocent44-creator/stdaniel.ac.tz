<div class="executive-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-black text-executive-900 flex items-center gap-3">
            <i class="fas fa-file-contract text-brand"></i> Policies & Regulations
        </h3>
        <span class="px-3 py-1 bg-executive-50 text-executive-600 rounded-full text-[10px] font-bold uppercase tracking-wider">
            {{ $policies->count() }} Total
        </span>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-bold text-executive-400 uppercase tracking-widest border-b border-executive-50">
                    <th class="pb-4">Title</th>
                    <th class="pb-4">Category</th>
                    <th class="pb-4">Status</th>
                    <th class="pb-4">Last Updated</th>
                    <th class="pb-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-executive-50">
                @foreach($policies as $policy)
                <tr class="group hover:bg-slate-50/50 transition-all cursor-pointer" 
                    onclick="openPolicyModal('{{ $policy->id }}', '{{ addslashes($policy->title) }}', '{{ addslashes($policy->category) }}', '{{ addslashes($policy->status) }}', '{{ addslashes($policy->submitted_by) }}', '{{ addslashes($policy->description) }}', '{{ $policy->last_updated_at ? $policy->last_updated_at->format('M d, Y') : ($policy->created_at ? $policy->created_at->format('M d, Y') : 'N/A') }}')">
                    <td class="py-4">
                        <p class="text-sm font-bold text-executive-800 group-hover:text-brand transition-colors">{{ $policy->title }}</p>
                        <p class="text-[10px] text-executive-500 font-medium">Submitted by: {{ $policy->submitted_by }}</p>
                    </td>
                    <td class="py-4">
                        <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-[9px] font-black uppercase">{{ $policy->category }}</span>
                    </td>
                    <td class="py-4">
                        <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase 
                            @if($policy->status == 'Active') bg-emerald-50 text-emerald-600 
                            @elseif($policy->status == 'Pending') bg-amber-50 text-amber-600 
                            @else bg-rose-50 text-rose-600 @endif">
                            {{ $policy->status }}
                        </span>
                    </td>
                    <td class="py-4 text-xs text-executive-500 font-medium">
                        {{ $policy->last_updated_at ? $policy->last_updated_at->format('M d, Y') : ($policy->created_at ? $policy->created_at->format('M d, Y') : 'N/A') }}
                    </td>
                    <td class="py-4 text-right" onclick="event.stopPropagation()">
                        <div class="flex justify-end gap-1">
                            @if($policy->status == 'Pending')
                            <form action="{{ route('staff.governance.policies.approve', $policy->id) }}" method="POST" class="inline">
                                @csrf
                                <button class="p-2 hover:bg-emerald-50 text-emerald-600 rounded-lg transition-colors" title="Approve">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                            </form>
                            <form action="{{ route('staff.governance.policies.reject', $policy->id) }}" method="POST" class="inline">
                                @csrf
                                <button class="p-2 hover:bg-rose-50 text-rose-600 rounded-lg transition-colors" title="Decline">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </form>
                            @else
                            <button class="p-2 text-slate-300 cursor-not-allowed" disabled>
                                <i class="fas fa-check-circle"></i>
                            </button>
                            @endif
                            <button class="p-2 hover:bg-executive-100 text-executive-600 rounded-lg transition-colors" title="View Details"
                                    onclick="openPolicyModal('{{ $policy->id }}', '{{ addslashes($policy->title) }}', '{{ addslashes($policy->category) }}', '{{ addslashes($policy->status) }}', '{{ addslashes($policy->submitted_by) }}', '{{ addslashes($policy->description) }}', '{{ $policy->last_updated_at ? $policy->last_updated_at->format('M d, Y') : ($policy->created_at ? $policy->created_at->format('M d, Y') : 'N/A') }}')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Policy Detail Modal -->
<div id="policyDetailModal" class="fixed inset-0 z-[102] hidden flex items-center justify-center bg-executive-950/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-2xl overflow-hidden shadow-2xl animate-slide-up border border-executive-100">
        <div class="p-8 border-b border-executive-50 flex justify-between items-start bg-slate-50/30">
            <div class="flex-1 min-w-0">
                <h3 id="policyModalTitle" class="text-xl font-black text-executive-900 tracking-tight uppercase truncate">Policy Title</h3>
                <div class="flex items-center gap-4 mt-1">
                    <p id="policyModalCategory" class="text-[10px] text-brand font-black uppercase tracking-widest">CATEGORY</p>
                    <p id="policyModalMeta" class="text-[10px] text-executive-400 font-black uppercase tracking-widest">• Submitted by Office</p>
                </div>
            </div>
            <button onclick="closePolicyModal()" class="p-3 bg-white rounded-2xl text-executive-400 hover:text-executive-900 shadow-sm border border-executive-100 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 space-y-8">
            <div>
                <div class="flex justify-between items-center mb-4">
                    <label class="block text-[10px] font-black text-executive-400 uppercase tracking-widest opacity-60">Status & Compliance</label>
                    <span id="policyModalStatus" class="px-3 py-1 rounded-full text-[10px] font-black uppercase">STATUS</span>
                </div>
                <div id="policyModalDescription" class="bg-slate-50 rounded-3xl p-6 text-executive-700 text-sm leading-relaxed border border-slate-100 whitespace-pre-wrap min-h-[150px]"></div>
            </div>
            
            <div class="flex items-center justify-between text-[10px] font-black uppercase tracking-widest text-executive-400 border-t border-slate-50 pt-6">
                <span>Registry Update Schedule</span>
                <span id="policyModalUpdate" class="text-executive-900 font-black">DATE</span>
            </div>

            <div id="policyModalActions" class="flex gap-4 pt-4">
                <form id="policyApproveForm" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-emerald-600 text-white font-black py-5 rounded-2xl hover:shadow-xl hover:shadow-emerald-200 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                        <i class="fas fa-check-circle"></i> Activate Policy
                    </button>
                </form>
                <form id="policyRejectForm" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-rose-500 text-white font-black py-5 rounded-2xl hover:shadow-xl hover:shadow-rose-200 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                        <i class="fas fa-times-circle"></i> Mark Expired
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openPolicyModal(id, title, category, status, submittedBy, description, date) {
    document.getElementById('policyModalTitle').innerText = title;
    document.getElementById('policyModalCategory').innerText = category;
    document.getElementById('policyModalMeta').innerText = '• Submitted by: ' + submittedBy;
    document.getElementById('policyModalDescription').innerText = description || 'No detailed description provided for this policy record.';
    document.getElementById('policyModalUpdate').innerText = date;
    
    const statusEl = document.getElementById('policyModalStatus');
    statusEl.innerText = status;
    statusEl.className = 'px-3 py-1 rounded-full text-[10px] font-black uppercase ' + 
        (status === 'Active' ? 'bg-emerald-50 text-emerald-600' : 
         (status === 'Pending' ? 'bg-amber-50 text-amber-600' : 'bg-rose-50 text-rose-600'));

    const actionsDiv = document.getElementById('policyModalActions');
    if (status === 'Pending') {
        actionsDiv.classList.remove('hidden');
        document.getElementById('policyApproveForm').action = `/governance/policies/${id}/approve`;
        document.getElementById('policyRejectForm').action = `/governance/policies/${id}/reject`;
    } else {
        actionsDiv.classList.add('hidden');
    }
    
    document.getElementById('policyDetailModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closePolicyModal() {
    document.getElementById('policyDetailModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}
</script>
