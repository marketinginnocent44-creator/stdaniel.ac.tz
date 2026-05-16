@extends('staff.layouts.exam-layout')

@section('header_title', 'Teacher Management')

@section('exam_content')
<div class="animate-fade-in">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">System Teachers</h2>
            <p class="text-slate-500 font-medium mt-1">Manage teacher accounts and profiles.</p>
        </div>
        <a href="{{ route('staff.exam.teachers.create') }}" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:shadow-xl transition-all flex items-center gap-3">
            <i class="fas fa-plus"></i>
            Register New Teacher
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50 bg-slate-50/30">
                    <th class="px-8 py-6">ID & Name</th>
                    <th class="px-8 py-6">Contact Info</th>
                    <th class="px-8 py-6">Specialization</th>
                    <th class="px-8 py-6">Status</th>
                    <th class="px-8 py-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($teachers as $teacher)
                <tr class="group hover:bg-slate-50/50 transition-all">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-sm shrink-0">
                                {{ substr($teacher->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-slate-900">{{ $teacher->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">ID: {{ $teacher->employee_id ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-medium text-slate-700">{{ $teacher->email }}</div>
                        <div class="text-[10px] text-slate-400 font-bold uppercase mt-1">{{ $teacher->phone ?? 'No Phone' }}</div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-xs font-bold text-slate-600">{{ $teacher->specialization ?? 'General' }}</span>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-tight {{ $teacher->is_active ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                            {{ $teacher->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <button class="text-slate-400 hover:text-indigo-600 transition-colors">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="flex flex-col items-center opacity-30">
                            <i class="fas fa-chalkboard-teacher text-4xl mb-4"></i>
                            <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">No teachers registered yet</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $teachers->links() }}
    </div>
</div>
@endsection
