<div class="executive-card p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-black text-executive-900 flex items-center gap-3">
            <i class="fas fa-file-invoice text-brand"></i> Executive Reports
        </h3>
        <button class="p-2 hover:bg-slate-100 rounded-xl transition-all">
            <i class="fas fa-filter text-executive-400"></i>
        </button>
    </div>
    
    <div class="space-y-4 max-h-[500px] overflow-y-auto custom-scrollbar pr-2">
        @foreach($executiveReports as $report)
        <div class="group p-4 bg-white border border-slate-100 rounded-2xl hover:border-brand/30 hover:shadow-lg hover:shadow-slate-200/50 transition-all cursor-pointer"
             onclick="openReportModal('{{ $report->id }}', '{{ addslashes($report->title) }}', '{{ addslashes($report->author) }}', '{{ addslashes($report->summary) }}', '{{ addslashes($report->content) }}', '{{ $report->created_at->format('M d, Y') }}')">
            <div class="flex justify-between items-start mb-2">
                <h4 class="text-sm font-black text-executive-800 group-hover:text-brand transition-colors">{{ $report->title }}</h4>
                <span class="text-[9px] font-bold text-executive-400 uppercase">{{ $report->created_at->format('M d') }}</span>
            </div>
            <p class="text-xs text-executive-500 line-clamp-2 mb-3 leading-relaxed">{{ $report->summary }}</p>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 bg-slate-100 rounded-full flex items-center justify-center text-[10px] font-black text-executive-600">
                        {{ substr($report->author, 0, 1) }}
                    </div>
                    <span class="text-[10px] font-bold text-executive-600">{{ $report->author }}</span>
                </div>
                <span class="text-[10px] font-black text-brand uppercase tracking-widest flex items-center gap-1 group-hover:gap-2 transition-all">
                    VIEW FULL <i class="fas fa-arrow-right"></i>
                </span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Report View Modal -->
<div id="reportModal" class="fixed inset-0 z-[101] hidden flex items-center justify-center bg-executive-950/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-3xl overflow-hidden shadow-2xl animate-slide-up border border-executive-100">
        <div class="p-8 border-b border-executive-50 flex justify-between items-start bg-slate-50/30">
            <div class="flex-1 min-w-0">
                <h3 id="reportModalTitle" class="text-2xl font-black text-executive-900 tracking-tight uppercase leading-tight pr-8">Report Title</h3>
                <div class="flex items-center gap-4 mt-2">
                    <p id="reportModalAuthor" class="text-[10px] text-brand font-black uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-user-tie"></i> AUTHOR
                    </p>
                    <p id="reportModalDate" class="text-[10px] text-executive-400 font-black uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-calendar-alt"></i> DATE
                    </p>
                </div>
            </div>
            <button onclick="closeReportModal()" class="p-3 bg-white rounded-2xl text-executive-400 hover:text-executive-900 shadow-sm border border-executive-100 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 max-h-[70vh] overflow-y-auto custom-scrollbar">
            <div class="mb-8">
                <label class="block text-[10px] font-black text-brand uppercase tracking-[0.2em] mb-4 opacity-60">Executive Summary</label>
                <div id="reportModalSummary" class="text-executive-800 font-bold text-base leading-relaxed italic border-l-4 border-brand/20 pl-6 py-2"></div>
            </div>
            
            <div>
                <label class="block text-[10px] font-black text-executive-400 uppercase tracking-[0.2em] mb-4 opacity-60">Full Report Content</label>
                <div id="reportModalContent" class="text-executive-700 text-sm leading-loose whitespace-pre-wrap"></div>
            </div>
        </div>
        <div class="p-8 bg-slate-50/50 border-t border-slate-100 flex justify-end">
            <button onclick="closeReportModal()" class="px-8 py-4 bg-executive-900 text-white font-black rounded-2xl uppercase tracking-widest text-xs hover:shadow-xl transition-all">
                Acknowledge Report
            </button>
        </div>
    </div>
</div>

<script>
function openReportModal(id, title, author, summary, content, date) {
    document.getElementById('reportModalTitle').innerText = title;
    document.getElementById('reportModalAuthor').innerHTML = '<i class="fas fa-user-tie"></i> ' + author;
    document.getElementById('reportModalDate').innerHTML = '<i class="fas fa-calendar-alt"></i> ' + date;
    document.getElementById('reportModalSummary').innerText = summary;
    document.getElementById('reportModalContent').innerText = content || 'Detailed content for this report is currently being synchronized...';
    
    document.getElementById('reportModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

function closeReportModal() {
    document.getElementById('reportModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}
</script>
