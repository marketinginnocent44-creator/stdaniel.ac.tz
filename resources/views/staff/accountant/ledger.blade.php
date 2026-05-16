@extends('staff.layouts.accountant-layout')

@section('header_title', 'Institutional Ledger')

@section('accountant_content')
<div class="animate-fade-in">
    <!-- Header Section -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Financial Transaction Log</h2>
            <p class="text-slate-500 font-medium mt-1">Audit and process all pending and historical transactions</p>
        </div>
        
        <form action="{{ route('staff.accountant.ledger') }}" method="GET" class="flex items-center gap-4 w-full md:w-auto">
            <div class="relative flex-1 md:w-80">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ID or Name..." class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl text-sm font-bold focus:outline-none focus:ring-4 focus:ring-sky-500/5 focus:border-sky-500 transition-all">
            </div>
            <select name="status" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-2xl px-6 py-3 text-sm font-black text-slate-600 focus:outline-none focus:ring-4 focus:ring-sky-500/5">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Streams</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Received</option>
            </select>
        </form>
    </div>

    <!-- Ledger Table -->
    <div class="bg-white rounded-[2.5rem] border border-slate-200/60 shadow-sm overflow-hidden min-h-[600px] flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-400 text-[10px] uppercase tracking-[0.2em] font-black border-b border-slate-100">
                        <th class="py-6 px-10">Timestamp</th>
                        <th class="py-6 px-10">Student Dossier</th>
                        <th class="py-6 px-10">Billable Item</th>
                        <th class="py-6 px-10">Amount</th>
                        <th class="py-6 px-10">Status</th>
                        <th class="py-6 px-10 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($invoices as $invoice)
                    <tr class="hover:bg-slate-50/30 transition-colors group">
                        <td class="py-6 px-10">
                            <div class="text-[11px] font-black text-slate-900 leading-none mb-1">{{ $invoice->created_at->format('d M, Y') }}</div>
                            <div class="text-[10px] text-slate-300 font-bold uppercase tracking-widest">{{ $invoice->created_at->format('h:i A') }}</div>
                        </td>
                        <td class="py-6 px-10">
                            <div class="font-black text-slate-800 leading-tight uppercase text-[11px]">{{ $invoice->registration->first_name ?? 'NOT FOUND' }} {{ $invoice->registration->last_name ?? '' }}</div>
                            <div class="text-[10px] text-slate-400 font-bold mt-1 tracking-tight">ST-{{ str_pad($invoice->registration_id, 5, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td class="py-6 px-10">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-sky-500"></div>
                                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">{{ $invoice->payment_type }}</span>
                            </div>
                            <div class="text-[9px] text-slate-300 font-bold mt-1 max-w-[150px] truncate">{{ $invoice->course->name ?? 'General' }}</div>
                        </td>
                        <td class="py-6 px-10">
                            <div class="font-black text-slate-900 text-sm leading-none">{{ number_format($invoice->amount) }}</div>
                            <div class="text-[9px] text-slate-300 font-black tracking-widest mt-1">TZS</div>
                        </td>
                        <td class="py-6 px-10">
                            @if($invoice->status === 'pending')
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black bg-amber-50 text-amber-700 border border-amber-100 uppercase tracking-widest">Awaiting Review</span>
                            @elseif($invoice->status === 'approved')
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black bg-sky-50 text-sky-700 border border-sky-100 uppercase tracking-widest">Invoiced</span>
                            @elseif($invoice->status === 'paid')
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black bg-emerald-50 text-emerald-700 border border-emerald-100 uppercase tracking-widest">Received</span>
                            @else
                                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black bg-rose-50 text-rose-700 border border-rose-100 uppercase tracking-widest">Declined</span>
                            @endif
                        </td>
                        <td class="py-6 px-10 text-right">
                            <div class="flex items-center justify-end gap-2">
                                @if($invoice->status === 'pending')
                                    <form action="{{ route('staff.accountant.invoice.approve', $invoice->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="h-10 px-4 rounded-xl bg-sky-600 text-white text-[10px] font-black uppercase tracking-widest hover:bg-sky-700 transition-all flex items-center gap-2">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                @elseif($invoice->status === 'approved')
                                    <button onclick="document.getElementById('pay-modal-{{ $invoice->id }}').classList.remove('hidden')" class="h-10 px-4 rounded-xl bg-emerald-600 text-white text-[10px] font-black uppercase tracking-widest hover:bg-emerald-700 transition-all flex items-center gap-2">
                                        <i class="fas fa-coins"></i> Confirm Cash
                                    </button>
                                @elseif($invoice->status === 'paid')
                                    <a href="{{ route('staff.accountant.invoice.receipt', $invoice->id) }}" class="h-10 px-4 rounded-xl bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest hover:bg-black transition-all flex items-center gap-2">
                                        <i class="fas fa-file-pdf"></i> Receipt
                                    </a>
                                @endif
                                
                                <a href="#" class="w-10 h-10 rounded-xl bg-white border border-slate-100 text-slate-400 flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all shadow-sm">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                            </div>

                            <!-- Modal for Payment Confirmation -->
                            @if($invoice->status === 'approved')
                            <div id="pay-modal-{{ $invoice->id }}" class="hidden fixed inset-0 z-[100] bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-6 text-left">
                                <div class="bg-white rounded-[2rem] w-full max-w-md p-10 shadow-2xl animate-fade-in relative">
                                    <button onclick="document.getElementById('pay-modal-{{ $invoice->id }}').classList.add('hidden')" class="absolute top-8 right-8 text-slate-300 hover:text-slate-900">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <h3 class="text-2xl font-black text-slate-900 mb-2">Confirm Collection</h3>
                                    <p class="text-slate-400 text-sm font-medium mb-8 uppercase tracking-widest">Verify intake details below</p>
                                    
                                    <div class="p-6 bg-emerald-50 rounded-2xl border border-emerald-100 mb-8">
                                        <div class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-1">Total to Collect</div>
                                        <div class="text-3xl font-black text-emerald-900">{{ number_format($invoice->amount) }} <span class="text-xs">TZS</span></div>
                                    </div>

                                    <form action="{{ route('staff.accountant.invoice.paid', $invoice->id) }}" method="POST" class="space-y-6">
                                        @csrf
                                        <div>
                                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Payment Method</label>
                                            <select name="payment_method" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black focus:ring-4 focus:ring-sky-500/5 focus:outline-none">
                                                <option value="cash">Cash Deposit</option>
                                                <option value="bank">Bank Transfer</option>
                                                <option value="m-pesa">M-Pesa</option>
                                                <option value="tigo-pesa">Tigo-Pesa</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="w-full py-5 bg-emerald-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-emerald-700 shadow-xl shadow-emerald-600/20 transition-all">
                                            Finalize Intake & Issue Receipt
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-20 text-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 border border-slate-50 shadow-inner">
                                <i class="fas fa-file-invoice text-2xl text-slate-100"></i>
                            </div>
                            <h4 class="text-sm font-black text-slate-300 uppercase tracking-widest">No matching transactions found</h4>
                        </td>
                    </tr>
                    @endforelse
                    <tr class="h-20"></tr> <!-- Bottom padding for last row -->
                </tbody>
            </table>
        </div>

        <div class="p-8 border-t border-slate-50 mt-auto bg-slate-50/20">
            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection
