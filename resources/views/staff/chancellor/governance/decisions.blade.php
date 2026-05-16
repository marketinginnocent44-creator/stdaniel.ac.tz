<div class="executive-card p-6">
    <h3 class="text-xl font-black text-executive-900 mb-6 flex items-center gap-3">
        <i class="fas fa-gavel text-brand"></i> Council Decisions
    </h3>
    
    <div class="space-y-4 max-h-[500px] overflow-y-auto custom-scrollbar pr-2">
        @foreach($councilDecisions as $decision)
        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-brand/30 hover:shadow-md transition-all cursor-pointer group"
             onclick="openDecisionModal('{{ $decision->id }}', '{{ addslashes($decision->agenda_title) }}', '{{ addslashes($decision->decision_summary) }}', '{{ $decision->meeting_date->format('M d, Y') }}', '{{ $decision->status }}')">
            <div class="flex justify-between items-start mb-2">
                <div class="flex-1 min-w-0">
                    <p class="text-[10px] font-bold text-brand uppercase tracking-widest">{{ $decision->meeting_date->format('M d, Y') }}</p>
                    <h4 class="text-sm font-black text-executive-800 uppercase truncate pr-4 group-hover:text-brand transition-colors">{{ $decision->agenda_title }}</h4>
                </div>
                <span class="flex-shrink-0 px-2 py-1 rounded-md text-[9px] font-black uppercase tracking-tight 
                    @if($decision->status == 'Approved') bg-emerald-50 text-emerald-600 
                    @elseif($decision->status == 'Pending') bg-amber-50 text-amber-600 
                    @else bg-sky-50 text-sky-600 @endif">
                    {{ $decision->status }}
                </span>
            </div>
            <p class="text-[11px] text-executive-600 line-clamp-2 mb-4 leading-relaxed">{{ $decision->decision_summary }}</p>
            <div class="flex gap-2" onclick="event.stopPropagation()">
                @if($decision->status == 'Pending')
                <form action="{{ route('staff.governance.decisions.approve', $decision->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button class="w-full py-2 bg-white border border-executive-200 rounded-xl text-[10px] font-black text-executive-700 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-all uppercase">
                        APPROVE
                    </button>
                </form>
                <form action="{{ route('staff.governance.decisions.reject', $decision->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button class="w-full py-2 bg-white border border-executive-200 rounded-xl text-[10px] font-black text-executive-700 hover:bg-amber-50 hover:text-amber-600 hover:border-amber-200 transition-all uppercase">
                        CLARIFY
                    </button>
                </form>
                @else
                <div class="w-full py-2 bg-slate-100 rounded-xl text-[10px] font-black text-slate-400 text-center uppercase tracking-widest">
                    {{ $decision->status }}
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Detailed View Modal -->
<div id="councilModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-executive-950/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-2xl overflow-hidden shadow-2xl animate-slide-up border border-executive-100">
        <div class="p-8 border-b border-executive-50 flex justify-between items-center bg-slate-50/30">
            <div class="flex-1 min-w-0">
                <h3 id="modalTitle" class="text-xl font-black text-executive-900 tracking-tight uppercase truncate">Council Decision</h3>
                <p id="modalMeta" class="text-[10px] text-brand font-black uppercase mt-1 tracking-[0.2em]">Institutional Registry</p>
            </div>
            <button onclick="closeDecisionModal()" class="ml-4 p-3 bg-white rounded-2xl text-executive-400 hover:text-executive-900 shadow-sm border border-executive-100 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 space-y-8">
            <div>
                <label class="block text-[10px] font-black text-executive-400 uppercase tracking-widest mb-3">Decision Summary & Details</label>
                <div id="modalSummary" class="bg-slate-50 rounded-3xl p-6 text-executive-700 text-sm leading-relaxed border border-slate-100 whitespace-pre-wrap"></div>
            </div>
            
            <div id="modalActions" class="flex gap-4 pt-4">
                <form id="approveForm" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-emerald-600 text-white font-black py-5 rounded-2xl hover:shadow-xl hover:shadow-emerald-200 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                        <i class="fas fa-check-circle"></i> Approve Decision
                    </button>
                </form>
                <form id="rejectForm" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-amber-500 text-white font-black py-5 rounded-2xl hover:shadow-xl hover:shadow-amber-200 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                        <i class="fas fa-question-circle"></i> Request Clarification
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openDecisionModal(id, title, summary, date, status) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalMeta').innerText = 'Meeting Date: ' + date + ' • Status: ' + status;
    document.getElementById('modalSummary').innerText = summary;
    
    const approveForm = document.getElementById('approveForm');
    const rejectForm = document.getElementById('rejectForm');
    const modalActions = document.getElementById('modalActions');
    
    if (status === 'Pending') {
        modalActions.classList.remove('hidden');
        approveForm.action = `/governance/council-decisions/${id}/approve`;
        rejectForm.action = `/governance/council-decisions/${id}/reject`;
    } else {
        modalActions.classList.add('hidden');
    }
    
    document.getElementById('councilModal').classList.remove('hidden');
}

function closeDecisionModal() {
    document.getElementById('councilModal').classList.add('hidden');
}
</script>
