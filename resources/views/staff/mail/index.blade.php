@extends('staff.layouts.secretary-layout')

@section('header_title', 'Staff Communication Hub')

@section('secretary_content')
<div class="animate-fade-in flex flex-col lg:flex-row gap-8 min-h-[700px]">
    <!-- Sidebar / Folders -->
    <div class="lg:w-72 flex-shrink-0 bg-white p-6 rounded-[2.5rem] border border-slate-200 shadow-sm h-fit">
        <button onclick="document.getElementById('composeModal').classList.remove('hidden'); document.getElementById('composeModalTitle').innerText='New Internal Message'; document.getElementById('composeModalSubtitle').innerText='Encrypted Staff Communication'; document.getElementById('composeSubject').value=''; document.getElementById('composeReceiver').value='';" class="w-full bg-black text-white py-5 rounded-2xl font-black shadow-xl mb-8 flex items-center justify-center gap-3 hover:bg-brand transition-all group">
            <i class="fas fa-plus-circle text-brand group-hover:text-white"></i> COMPOSE NEW
        </button>
        
        <div class="space-y-2">
            <button onclick="showFolder('inbox')" id="btn-inbox" class="w-full flex items-center justify-between px-6 py-4 rounded-2xl font-black transition-all bg-brand text-white shadow-lg shadow-brand/20">
                <div class="flex items-center gap-3 text-sm">
                    <i class="fas fa-inbox"></i> <span class="text-blue-600">Inbox Messages</span>
                </div>
                <span class="text-[10px] bg-white text-brand px-2.5 py-1 rounded-full font-black">{{ $inbox->where('is_read', false)->count() }}</span>
            </button>
            
            <button onclick="showFolder('outbox')" id="btn-outbox" class="w-full flex items-center gap-3 px-6 py-4 rounded-2xl font-black text-black hover:bg-slate-100 transition-all text-sm">
                <i class="fas fa-paper-plane text-slate-400"></i> Sent Items
            </button>
            
            <div class="pt-6 mt-6 border-t border-slate-100">
                <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest px-6 mb-4">Mail Folders</p>
                <button class="w-full flex items-center gap-3 px-6 py-3 rounded-xl font-bold text-slate-400 hover:text-black transition-all text-xs cursor-not-allowed">
                    <i class="fas fa-trash-alt"></i> Trash
                </button>
                <button class="w-full flex items-center gap-3 px-6 py-3 rounded-xl font-bold text-slate-400 hover:text-black transition-all text-xs cursor-not-allowed">
                    <i class="fas fa-star"></i> Starred
                </button>
            </div>
        </div>
    </div>

    <!-- Mail List -->
    <div class="flex-1 bg-slate-100 rounded-[2.5rem] border border-slate-200 shadow-inner overflow-hidden flex flex-col">
        <!-- Search & Filter -->
        <div class="p-6 border-b border-slate-200 bg-white/80 flex flex-col md:flex-row gap-4 justify-between items-center">
            <h3 id="folderTitle" class="text-lg font-black text-black uppercase tracking-tight">Inbox</h3>
            <div class="relative w-full md:w-64">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" placeholder="Search messages..." class="w-full bg-white border border-slate-200 rounded-xl py-2.5 pl-10 pr-4 text-xs font-black text-black focus:ring-2 focus:ring-brand/20 outline-none transition-all">
            </div>
        </div>

        <div id="inbox-list" class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-3">
            @forelse($inbox as $msg)
            <div onclick="viewMessage('{{ $msg->id }}', '{{ addslashes($msg->sender->name) }}', '{{ addslashes($msg->subject) }}', '{{ addslashes($msg->body) }}', '{{ $msg->created_at->format('M d, H:i') }}', true, '{{ $msg->sender_id }}')" 
                 class="group bg-white rounded-2xl border border-slate-200 p-6 flex items-center gap-6 cursor-pointer hover:shadow-lg transition-all {{ !$msg->is_read ? 'border-l-4 border-l-brand shadow-sm' : '' }}">
                <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-xs font-black text-black group-hover:bg-brand group-hover:text-white transition-all flex-shrink-0">
                    {{ substr($msg->sender->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-black text-black">{{ $msg->sender->name }}</span>
                        <span class="text-[10px] font-bold text-slate-500">{{ $msg->created_at->format('M d') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <h4 class="text-xs font-black text-black truncate max-w-[200px]">{{ $msg->subject }}</h4>
                        <span class="text-slate-300">•</span>
                        <p class="text-[11px] text-slate-600 truncate flex-1 leading-relaxed">{{ $msg->body }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-20 text-center flex flex-col items-center opacity-40">
                <i class="fas fa-envelope-open text-4xl mb-4"></i>
                <p class="text-sm font-bold uppercase tracking-widest text-slate-500">Your inbox is empty</p>
            </div>
            @endforelse
        </div>

        <!-- Outbox List (Hidden by default) -->
        <div id="outbox-list" class="hidden flex-1 overflow-y-auto custom-scrollbar p-4 space-y-3">
            @forelse($outbox as $msg)
            <div onclick="viewMessage('{{ $msg->id }}', 'To: {{ addslashes($msg->receiver->name) }}', '{{ addslashes($msg->subject) }}', '{{ addslashes($msg->body) }}', '{{ $msg->created_at->format('M d, H:i') }}', false, null)" 
                 class="group bg-white rounded-2xl border border-slate-200 p-6 flex items-center gap-6 cursor-pointer hover:shadow-lg transition-all">
                <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-xs font-black text-black group-hover:bg-slate-900 group-hover:text-white transition-all flex-shrink-0">
                    {{ substr($msg->receiver->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-black text-black">To: {{ $msg->receiver->name }}</span>
                        <span class="text-[10px] font-bold text-slate-500">{{ $msg->created_at->format('M d') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <h4 class="text-xs font-black text-black truncate max-w-[200px]">{{ $msg->subject }}</h4>
                        <span class="text-slate-300">•</span>
                        <p class="text-[11px] text-slate-600 truncate flex-1 leading-relaxed">{{ $msg->body }}</p>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-20 text-center flex flex-col items-center opacity-40">
                <i class="fas fa-paper-plane text-4xl mb-4"></i>
                <p class="text-sm font-bold uppercase tracking-widest text-slate-500">No sent messages</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Message Content View (Sticky) -->
    <div id="messageView" class="lg:w-[450px] bg-slate-50 rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 hidden flex-col overflow-hidden">
        <div class="p-8 border-b border-slate-200 bg-white flex justify-between items-center">
            <h3 class="text-lg font-black text-black uppercase tracking-tight">Message Details</h3>
            <button onclick="document.getElementById('messageView').classList.add('hidden')" class="text-slate-400 hover:text-black transition-all"><i class="fas fa-times"></i></button>
        </div>
        <div class="p-8 flex-1 overflow-y-auto custom-scrollbar">
            <div class="flex items-center gap-4 mb-8">
                <div id="viewSenderInitial" class="w-12 h-12 bg-brand text-white rounded-2xl flex items-center justify-center text-lg font-black shadow-lg shadow-brand/20">A</div>
                <div>
                    <h4 id="viewSenderName" class="font-black text-black tracking-tight">Sender Name</h4>
                    <p id="viewDate" class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Date</p>
                </div>
            </div>
            <h2 id="viewSubject" class="text-xl font-black text-black mb-6 leading-tight">Message Subject</h2>
            <div id="viewBody" class="text-sm text-black font-bold leading-relaxed bg-white rounded-3xl p-6 border border-slate-200 shadow-sm whitespace-pre-wrap">
                Message body...
            </div>
        </div>
        <div class="p-8 border-t border-slate-100 flex gap-4">
            <button id="replyBtn" class="flex-1 bg-slate-900 text-white font-black py-4 rounded-xl text-xs uppercase tracking-widest hover:shadow-xl transition-all flex items-center justify-center gap-2">
                <i class="fas fa-reply"></i> Reply
            </button>
            <form id="deleteForm" method="POST" class="flex-shrink-0">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-4 bg-red-50 text-red-600 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Compose Modal -->
<div id="composeModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2.5rem] w-full max-w-2xl overflow-hidden shadow-2xl animate-slide-up border border-slate-100">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight" id="composeModalTitle">New Internal Message</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-widest" id="composeModalSubtitle">Encrypted Staff Communication</p>
            </div>
            <button onclick="document.getElementById('composeModal').classList.add('hidden')" class="p-3 bg-white rounded-2xl text-slate-400 hover:text-slate-900 shadow-sm border border-slate-100 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('staff.mail.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Recipient</label>
                <select name="receiver_id" id="composeReceiver" required class="w-full bg-slate-50 border-slate-200 rounded-2xl px-5 py-4 text-sm text-black focus:bg-white focus:ring-4 focus:ring-brand/10 transition-all outline-none font-black">
                    <option value="" disabled selected class="text-slate-400">Select Staff Member...</option>
                    @foreach($staffList as $staff)
                    <option value="{{ $staff->id }}" class="text-black">{{ $staff->name }} ({{ strtoupper($staff->role) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Subject</label>
                <input type="text" name="subject" id="composeSubject" required placeholder="Regarding..." class="w-full bg-slate-50 border-slate-200 rounded-2xl px-5 py-4 text-sm text-black placeholder:text-slate-400 focus:bg-white focus:ring-4 focus:ring-brand/10 transition-all outline-none font-black">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Message</label>
                <textarea name="body" id="composeBody" rows="6" required placeholder="Type your message here..." class="w-full bg-slate-50 border-slate-200 rounded-2xl px-5 py-4 text-sm text-black placeholder:text-slate-400 focus:bg-white focus:ring-4 focus:ring-brand/10 transition-all outline-none font-black"></textarea>
            </div>
            <div class="pt-4">
                <button type="submit" class="w-full bg-brand text-white font-black py-5 rounded-2xl hover:shadow-xl hover:shadow-brand/20 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane"></i> Send Secure Message
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showFolder(folder) {
    const inboxList = document.getElementById('inbox-list');
    const outboxList = document.getElementById('outbox-list');
    const btnInbox = document.getElementById('btn-inbox');
    const btnOutbox = document.getElementById('btn-outbox');
    const folderTitle = document.getElementById('folderTitle');

    if (folder === 'inbox') {
        inboxList.classList.remove('hidden');
        outboxList.classList.add('hidden');
        btnInbox.classList.add('bg-brand', 'text-white', 'shadow-lg', 'shadow-brand/20');
        btnInbox.classList.remove('text-black', 'hover:bg-slate-100');
        btnOutbox.classList.remove('bg-brand', 'text-white', 'shadow-lg', 'shadow-brand/20');
        btnOutbox.classList.add('text-black', 'hover:bg-slate-100');
        folderTitle.innerText = 'Inbox Messages';
    } else {
        outboxList.classList.remove('hidden');
        inboxList.classList.add('hidden');
        btnOutbox.classList.add('bg-brand', 'text-white', 'shadow-lg', 'shadow-brand/20');
        btnOutbox.classList.remove('text-black', 'hover:bg-slate-100');
        btnInbox.classList.remove('bg-brand', 'text-white', 'shadow-lg', 'shadow-brand/20');
        btnInbox.classList.add('text-black', 'hover:bg-slate-100');
        folderTitle.innerText = 'Sent Messages';
    }
    document.getElementById('messageView').classList.add('hidden');
}

function viewMessage(id, name, subject, body, date, canReply, senderId) {
    document.getElementById('viewSenderName').innerText = name;
    document.getElementById('viewSenderInitial').innerText = name.substring(0, 1);
    document.getElementById('viewSubject').innerText = subject;
    document.getElementById('viewBody').innerText = body;
    document.getElementById('viewDate').innerText = date;
    
    document.getElementById('deleteForm').action = `/mail/${id}`;
    
    const replyBtn = document.getElementById('replyBtn');
    if (canReply) {
        replyBtn.classList.remove('hidden');
        replyBtn.onclick = function() {
            document.getElementById('composeModal').classList.remove('hidden');
            document.getElementById('composeModalTitle').innerText = "Reply to Message";
            document.getElementById('composeModalSubtitle').innerText = "To: " + name;
            document.getElementById('composeSubject').value = "Re: " + subject;
            document.getElementById('composeReceiver').value = senderId;
            document.getElementById('composeBody').focus();
        };
        
        // Mark as read via AJAX
        fetch(`/mail/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });
    } else {
        replyBtn.classList.add('hidden');
    }

    document.getElementById('messageView').classList.remove('hidden');
}
</script>
@endsection
