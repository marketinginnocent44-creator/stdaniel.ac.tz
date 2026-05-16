@extends('staff.layouts.accountant-layout')

@section('header_title', 'Control Numbers & Payments')

@section('accountant_content')
<div class="animate-fade-in">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Control Numbers &amp; Payments</h2>
            <p class="text-slate-500 font-medium mt-1">Track issued control numbers, payment records, and fee status across all students.</p>
        </div>
        <a href="{{ route('staff.bursar.create') }}" class="bg-red-600 text-white px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-xs hover:shadow-xl transition-all flex items-center gap-3">
            <i class="fas fa-plus"></i>
            Create Control Number
        </a>
    </div>

    @if(session('success'))
    <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-fade-in shadow-sm">
        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
            <i class="fas fa-check"></i>
        </div>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="font-black text-slate-800 uppercase text-xs tracking-widest">
                <i class="fas fa-receipt text-sky-600 mr-2"></i> All Control Numbers
            </h3>
        </div>
        <div class="table-responsive">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 bg-slate-50/30">
                        <th class="px-8 py-6">C.N Number</th>
                        <th class="px-8 py-6">Payee Name</th>
                        <th class="px-8 py-6">Type</th>
                        <th class="px-8 py-6">Amount (TZS)</th>
                        <th class="px-8 py-6">Status</th>
                        <th class="px-8 py-6">Date Created</th>
                        <th class="px-8 py-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($controlNumbers as $cn)
                    <tr class="group hover:bg-slate-50/50 transition-all">
                        <td class="px-8 py-6">
                            <span class="font-black text-slate-800">{{ $cn->number }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-sm font-bold text-slate-700">{{ $cn->payee_name ?? 'N/A' }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-tight bg-slate-100 text-slate-500">{{ ucfirst($cn->type) }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-sm font-black text-slate-900">{{ number_format($cn->amount, 2) }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-tight {{ $cn->status == 'paid' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                {{ ucfirst($cn->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <span class="text-sm text-slate-500">{{ $cn->created_at->format('M d, Y') }}</span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center gap-2 justify-end">
                                <button class="w-9 h-9 rounded-xl bg-slate-50 text-slate-400 hover:text-sky-600 hover:bg-sky-50 transition-all flex items-center justify-center" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="w-9 h-9 rounded-xl bg-slate-50 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-all flex items-center justify-center" title="Print"><i class="fas fa-print"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-8 py-20 text-center text-slate-400">
                            <i class="fas fa-receipt text-4xl mb-4 block opacity-20"></i>
                            <span class="text-sm font-bold uppercase tracking-widest">No control numbers found</span>
                            <p class="text-xs mt-2">Create a new control number to get started.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8">
        {{ $controlNumbers->links() }}
    </div>
</div>
@endsection
