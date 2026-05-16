@extends('staff.layouts.secretary-layout')

@section('header_title', 'Campus Announcements Panel')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Public Ticker Announcements</h2>
            <p class="text-sm text-slate-500 font-medium">Manage the scrolling announcements that appear on the homepage.</p>
        </div>
        <button onclick="document.getElementById('addAnnouncementModal').classList.remove('hidden')" class="px-6 py-3 bg-sky-600 text-white rounded-xl font-bold hover:bg-sky-700 transition-colors shadow-lg shadow-sky-600/30 flex items-center gap-2">
            <i class="fas fa-plus"></i> Post Announcement
        </button>
    </div>

    <!-- Announcements List -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-400">Message</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Event Date</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Sender Office</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Status</th>
                    <th class="p-4 text-[10px] font-black uppercase tracking-widest text-slate-400 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($announcements as $announcement)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4">
                        <p class="font-semibold text-slate-800 text-sm">{{ $announcement->message }}</p>
                        <p class="text-xs text-slate-400 mt-1"><i class="far fa-clock"></i> {{ $announcement->created_at->format('M d, Y h:i A') }}</p>
                    </td>
                    <td class="p-4 text-center">
                        @if($announcement->event_date)
                            <div class="inline-flex flex-col items-center bg-sky-50 text-sky-700 px-3 py-1 rounded-lg border border-sky-100">
                                <span class="text-[10px] font-black leading-none uppercase">{{ $announcement->event_date->format('M') }}</span>
                                <span class="text-sm font-black">{{ $announcement->event_date->format('d') }}</span>
                            </div>
                        @else
                            <span class="text-slate-300 text-xs font-bold italic">No Date</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold border border-slate-200">{{ $announcement->sender_office ?? 'Secretary Office' }}</span>
                    </td>
                    <td class="p-4 text-center">
                        @if($announcement->is_active)
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold border border-emerald-200"><i class="fas fa-eye"></i> Active / Visible</span>
                        @else
                            <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-xs font-bold border border-slate-200"><i class="fas fa-eye-slash"></i> Hidden</span>
                        @endif
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" onclick="openEditModal({{ json_encode($announcement) }})" class="px-3 py-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 hover:text-indigo-700 rounded-lg text-xs font-bold transition-colors">
                                Edit
                            </button>
                            <form action="{{ route('staff.secretary.announcements.toggle', $announcement->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $announcement->is_active ? 'bg-amber-100 text-amber-700 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' }}">
                                    {{ $announcement->is_active ? 'Hide' : 'Show' }}
                                </button>
                            </form>
                            <form action="{{ route('staff.secretary.announcements.delete', $announcement->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this announcement?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-700 rounded-lg text-xs font-bold transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-slate-400">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
                            <i class="fas fa-bullhorn text-2xl text-slate-300"></i>
                        </div>
                        <p class="font-bold">No announcements found.</p>
                        <p class="text-sm mt-1">Click "Post Announcement" to add the first one.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($announcements->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $announcements->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add Announcement Modal -->
<div id="addAnnouncementModal" class="fixed inset-0 z-[100] hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-200 animate-fade-in">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 class="font-black text-slate-800 text-lg flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center"><i class="fas fa-bullhorn"></i></div>
                New Ticker Announcement
            </h3>
            <button onclick="document.getElementById('addAnnouncementModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form action="{{ route('staff.secretary.announcements.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-5">
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Announcement Message <span class="text-red-500">*</span></label>
                <textarea name="message" rows="3" required class="w-full border-2 border-slate-200 rounded-xl p-3 text-sm font-medium text-slate-700 focus:border-sky-500 focus:ring-0 transition-colors" placeholder="e.g. Important: Registration for the upcoming semester closes on Friday..."></textarea>
                <p class="text-xs text-slate-400 mt-1"><i class="fas fa-info-circle"></i> This message will scroll from right to left on the public homepage.</p>
            </div>
            
            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Event Date (Optional)</label>
                    <input type="date" name="event_date" class="w-full border-2 border-slate-200 rounded-xl p-3 text-sm font-bold text-slate-700 focus:border-sky-500 focus:ring-0 transition-colors">
                    <p class="text-[10px] text-slate-400 mt-1">If this is for a specific event/deadline.</p>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Sender Office</label>
                    <select name="sender_office" class="w-full border-2 border-slate-200 rounded-xl p-3 text-sm font-bold text-slate-700 focus:border-sky-500 focus:ring-0 transition-colors">
                        <option value="Secretary Office">Secretary Office</option>
                        <option value="Admission Office">Admission Office</option>
                        <option value="Bursar Office">Bursar / Finance Office</option>
                        <option value="Administration">Administration</option>
                        <option value="Examinations Office">Examinations Office</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('addAnnouncementModal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors text-sm">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-white bg-sky-600 hover:bg-sky-700 transition-colors text-sm shadow-md shadow-sky-600/30">Post to Ticker</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Announcement Modal -->
<div id="editAnnouncementModal" class="fixed inset-0 z-[100] hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-200 animate-fade-in">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 class="font-black text-slate-800 text-lg flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center"><i class="fas fa-edit"></i></div>
                Edit Announcement
            </h3>
            <button onclick="document.getElementById('editAnnouncementModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form id="editAnnouncementForm" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="mb-5">
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Announcement Message <span class="text-red-500">*</span></label>
                <textarea id="edit_message" name="message" rows="3" required class="w-full border-2 border-slate-200 rounded-xl p-3 text-sm font-medium text-slate-700 focus:border-indigo-500 focus:ring-0 transition-colors"></textarea>
            </div>
            
            <div class="mb-6 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Event Date (Optional)</label>
                    <input type="date" id="edit_event_date" name="event_date" class="w-full border-2 border-slate-200 rounded-xl p-3 text-sm font-bold text-slate-700 focus:border-indigo-500 focus:ring-0 transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Sender Office</label>
                    <select id="edit_sender_office" name="sender_office" class="w-full border-2 border-slate-200 rounded-xl p-3 text-sm font-bold text-slate-700 focus:border-indigo-500 focus:ring-0 transition-colors">
                        <option value="Secretary Office">Secretary Office</option>
                        <option value="Admission Office">Admission Office</option>
                        <option value="Bursar Office">Bursar / Finance Office</option>
                        <option value="Administration">Administration</option>
                        <option value="Examinations Office">Examinations Office</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('editAnnouncementModal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors text-sm">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors text-sm shadow-md shadow-indigo-600/30">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(announcement) {
        document.getElementById('edit_message').value = announcement.message;
        document.getElementById('edit_event_date').value = announcement.event_date ? announcement.event_date.split('T')[0] : '';
        document.getElementById('edit_sender_office').value = announcement.sender_office || 'Secretary Office';
        document.getElementById('editAnnouncementForm').action = "{{ url('/staff/secretary/announcements') }}/" + announcement.id;
        document.getElementById('editAnnouncementModal').classList.remove('hidden');
    }
</script>
@endsection
