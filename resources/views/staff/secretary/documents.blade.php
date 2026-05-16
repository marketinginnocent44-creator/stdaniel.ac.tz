@extends('staff.layouts.secretary-layout')

@section('secretary_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Secure Document Hub</h2>
            <p class="text-slate-500 font-medium mt-1">Registry Filing System • Academic Certificates & Identification Linkage.</p>
        </div>
    </div>

    <!-- Search Panel -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 mb-12 transition-all hover:shadow-md">
        <form method="GET" class="flex flex-col md:flex-row gap-6 items-end">
            <div class="flex-1 w-full">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Identity Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <input type="text" name="search" class="w-full pl-12 pr-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-blue-50 focus:border-blue-400 transition-all text-sm font-bold text-slate-700 outline-none" placeholder="Find records to attach files..." value="{{ request('search') }}">
                </div>
            </div>
            
            <div class="w-full md:w-auto">
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-slate-900 hover:bg-black text-white text-[10px] font-black rounded-2xl transition-all shadow-xl hover:shadow-black/20 flex items-center justify-center gap-3 uppercase tracking-widest">
                    <i class="fas fa-search-plus"></i> Synchronize
                </button>
            </div>
        </form>
    </div>

    @if(count($errors) > 0)
    <div class="mb-10 rounded-[2.5rem] bg-rose-50 p-8 border border-rose-100 shadow-sm flex flex-col gap-4">
        <div class="flex items-center gap-4 text-rose-800 font-black uppercase text-xs tracking-widest">
            <i class="fas fa-exclamation-triangle text-rose-500 text-2xl"></i>
            <span>Registry Protocol Error</span>
        </div>
        <ul class="space-y-1 text-xs text-rose-700 font-bold list-disc list-inside ml-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Document Upload Target List -->
    <div class="space-y-8">
        @forelse($students as $student)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all">
            <div class="p-8 flex flex-col lg:flex-row items-center justify-between gap-10">
                
                <!-- Student Identity -->
                <div class="flex items-center gap-6 w-full lg:w-1/3">
                    <div class="w-16 h-16 rounded-[1.5rem] bg-blue-50 border border-blue-100 flex flex-shrink-0 items-center justify-center text-xl font-black text-blue-600 shadow-sm">
                        {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900 mb-1 leading-none uppercase tracking-tighter">
                            <a href="{{ route('staff.secretary.student.view', $student->id) }}" class="hover:text-blue-600 transition-colors">{{ $student->first_name }} {{ $student->last_name }}</a>
                        </h3>
                        <div class="text-[10px] text-blue-600 font-black tracking-widest uppercase bg-blue-50/50 px-2 py-0.5 rounded-lg mt-2 inline-block border border-blue-50">ST-{{ str_pad($student->id, 5, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
                
                <!-- Program Info -->
                <div class="w-full lg:w-1/4 hidden lg:block">
                    <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Registry Category</div>
                    <div class="text-xs text-slate-700 font-black uppercase leading-tight">{{ $student->course->name ?? 'N/A' }}</div>
                    <div class="text-[9px] text-slate-400 font-bold mt-1 uppercase">{{ $student->course->code ?? 'GEN-OFFICE' }}</div>
                </div>

                <!-- Upload Action -->
                <div class="w-full lg:w-auto flex-1 bg-slate-50/50 p-6 rounded-[2rem] border border-slate-50 border-dashed group-hover:bg-blue-50/20 transition-all">
                    <form method="POST" action="{{ route('staff.secretary.document.upload', $student->id) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center justify-between gap-6 w-full">
                        @csrf
                        <div class="w-full sm:flex-1 flex flex-col sm:flex-row gap-4 items-center">
                            <select name="document_type" class="w-full sm:w-44 px-4 py-3 bg-white border border-slate-100 rounded-xl focus:ring-4 focus:ring-blue-50 focus:border-blue-400 text-[10px] font-black text-slate-600 uppercase tracking-widest outline-none h-12 shadow-sm appearance-none cursor-pointer">
                                <option value="certificate">CERTIFICATE</option>
                                <option value="transcript">TRANSCRIPT</option>
                                <option value="id_proof">ID PROOF</option>
                                <option value="medical">MEDICAL FORM</option>
                                <option value="other">OTHER RECORD</option>
                            </select>
                            
                            <div class="relative w-full sm:flex-1">
                                <input type="file" name="document" class="block w-full text-[10px] font-black text-slate-500
                                    file:mr-4 file:py-3 file:px-6 file:h-12
                                    file:rounded-xl file:border-0
                                    file:text-[10px] file:font-black file:uppercase
                                    file:bg-slate-900 file:text-white
                                    hover:file:bg-black cursor-pointer outline-none bg-white rounded-xl shadow-sm border border-slate-100" required>
                            </div>
                        </div>
                        <button type="submit" class="w-full sm:w-auto h-12 px-8 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-black rounded-xl transition-all shadow-xl shadow-blue-200/50 flex items-center justify-center gap-3 uppercase tracking-widest">
                            <i class="fas fa-cloud-upload-alt"></i> Upload
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
        @empty
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-24 text-center">
            <div class="w-36 h-36 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-10 border border-slate-50 shadow-inner">
                <i class="fas fa-folder-open text-6xl text-slate-100"></i>
            </div>
            <h3 class="text-3xl font-black text-slate-900 mb-4 uppercase tracking-tighter">Zero Record Matches</h3>
            <p class="text-slate-400 font-bold text-sm max-w-md mx-auto leading-relaxed">System scan complete. No student profile matches the current search signal.</p>
        </div>
        @endforelse
    </div>

    @if($students->hasPages())
    <div class="mt-12 flex justify-end">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-3">
            {{ $students->appends(request()->query())->links() }}
        </div>
    </div>
    @endif
</div>
@endsection