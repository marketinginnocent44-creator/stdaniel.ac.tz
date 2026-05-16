@extends('staff.layouts.accountant-layout')

@section('header_title', 'Finance Overview')

@section('accountant_content')
<div class="animate-fade-in">
    <!-- Welcome Banner -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Financial Command Center</h2>
            <p class="text-slate-500 font-medium mt-1">St. Daniel Vocational Training Center • Analytics & Collection Suite</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="bg-white px-5 py-2.5 rounded-2xl shadow-sm border border-slate-200 text-sm font-bold text-slate-600 flex items-center gap-3">
                <i class="fas fa-calendar-day text-sky-600"></i> {{ date('l, F j, Y') }}
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-12">
        <a href="{{ route('staff.accountant.ledger') }}" class="block bg-gradient-to-br from-sky-600 to-sky-700 rounded-3xl p-6 text-white shadow-xl shadow-sky-200/50 relative overflow-hidden group transition-all hover:-translate-y-1 cursor-pointer">
            <div class="absolute top-0 right-0 p-4 opacity-20 group-hover:scale-110 transition-transform">
                <i class="fas fa-money-bill-wave text-6xl"></i>
            </div>
            <div class="relative z-10">
                <div class="text-[10px] font-black text-sky-100 uppercase tracking-widest mb-2 opacity-80">Total Collected</div>
                <div class="text-3xl font-black mb-1 leading-none">{{ number_format($stats['total_collected']) }} <span class="text-sm">TZS</span></div>
                <div class="text-[11px] text-sky-50 font-bold mt-2 flex items-center gap-1">
                    <i class="fas fa-chart-line"></i> Lifetime Revenue
                </div>
            </div>
        </a>

        <a href="{{ route('staff.accountant.ledger') }}" class="block bg-gradient-to-br from-emerald-600 to-emerald-700 rounded-3xl p-6 text-white shadow-xl shadow-emerald-200/50 relative overflow-hidden group transition-all hover:-translate-y-1 cursor-pointer">
            <div class="absolute top-0 right-0 p-4 opacity-20 group-hover:scale-110 transition-transform">
                <i class="fas fa-calendar-check text-6xl"></i>
            </div>
            <div class="relative z-10">
                <div class="text-[10px] font-black text-emerald-100 uppercase tracking-widest mb-2 opacity-80">Daily Intake</div>
                <div class="text-3xl font-black mb-1 leading-none">{{ number_format($stats['today_revenue']) }} <span class="text-sm">TZS</span></div>
                <div class="text-[11px] text-emerald-50 font-bold mt-2 flex items-center gap-1">
                    <i class="fas fa-arrow-trend-up"></i> Collected Today
                </div>
            </div>
        </a>

        <a href="{{ route('staff.accountant.ledger') }}?status=pending" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group transition-all hover:border-sky-300 hover:shadow-sky-200 cursor-pointer">
            <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center mb-3 border border-slate-100 group-hover:bg-sky-600 group-hover:text-white transition-all">
                <i class="fas fa-clock text-sky-600 group-hover:text-white transition-colors"></i>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 mb-0.5">{{ $stats['pending_requests'] }}</div>
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Awaiting Approval</div>
                <div class="mt-2 text-[10px] text-amber-600 font-black uppercase tracking-tighter flex items-center gap-1">
                    <i class="fas fa-exclamation-triangle"></i> Invoice Requests
                </div>
            </div>
        </a>

        <a href="{{ route('staff.accountant.ledger') }}?status=approved" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group transition-all hover:border-red-300 hover:shadow-red-200 cursor-pointer">
            <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center mb-3 border border-slate-100 group-hover:bg-red-600 group-hover:text-white transition-all text-red-600">
                <i class="fas fa-file-invoice-dollar group-hover:text-white transition-colors"></i>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 mb-0.5">{{ $stats['unpaid_invoices'] }}</div>
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Active Invoices</div>
                <div class="mt-2 text-[10px] text-red-600 font-black uppercase tracking-tighter flex items-center gap-1">
                    <i class="fas fa-hand-holding-dollar"></i> Collections Pending
                </div>
            </div>
        </a>

        <a href="{{ route('staff.accountant.students') }}" class="block bg-white rounded-3xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group transition-all hover:border-indigo-300 hover:shadow-indigo-200 cursor-pointer">
            <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center mb-3 border border-slate-100 group-hover:bg-indigo-600 group-hover:text-white transition-all text-indigo-600">
                <i class="fas fa-users group-hover:text-white transition-colors"></i>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-900 mb-0.5">{{ $stats['total_registered'] }}</div>
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Registered Students</div>
                <div class="mt-2 text-[10px] text-indigo-600 font-black uppercase tracking-tighter flex items-center gap-1">
                    <i class="fas fa-id-card"></i> Total Enrollment
                </div>
            </div>
        </a>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-10">
        <!-- Revenue Graph -->
        <div class="xl:col-span-2 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm p-8 flex flex-col">
            <div class="flex justify-between items-center mb-10">
                <div>
                    <h3 class="font-black text-slate-800 uppercase text-xs tracking-[0.2em] mb-1">Collections Trend</h3>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest leading-none">Last 7 Active Days</p>
                </div>
            </div>
            
            <div class="flex-1 flex items-end justify-between gap-4 pt-10 px-4 min-h-[300px]">
                @php $maxVal = collect($revenueData)->max('total') ?: 1; @endphp
                @foreach($revenueData as $day)
                    <div class="flex-1 flex flex-col items-center group relative">
                        <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-all pointer-events-none bg-slate-900 text-white px-3 py-1.5 rounded-xl text-[10px] font-black whitespace-nowrap z-20">
                            {{ number_format($day['total']) }} TZS
                        </div>
                        <div class="w-full bg-slate-50 rounded-full h-64 relative overflow-hidden group-hover:bg-slate-100 transition-colors border border-slate-50">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-sky-600 to-sky-400 rounded-full transition-all duration-1000" style="height: {{ ($day['total'] / $maxVal) * 100 }}%"></div>
                        </div>
                        <div class="mt-4 text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $day['date'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Accountant Office Charter (12 Responsibilities) -->
        <div class="xl:col-span-2 bg-white rounded-[2.5rem] border border-slate-200 shadow-xl shadow-sky-900/5 overflow-hidden flex flex-col transition-all">
            <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-900 text-white">
                <div>
                    <h3 class="font-black flex items-center gap-3 uppercase text-sm tracking-[0.2em]">
                        <i class="fas fa-shield-halved text-sky-400"></i> Accountant Office Charter
                    </h3>
                    <p class="text-[10px] text-sky-400/60 font-bold uppercase tracking-widest mt-1">Official Institutional Protocols</p>
                </div>
            </div>
            <div class="p-8 overflow-y-auto max-h-[500px] custom-scrollbar space-y-4 bg-slate-50/30">
                @php
                    $responsibilities = [
                        ['icon' => 'fa-coins', 'text' => 'Manage student fees: define structures, assign fees, and update records.'],
                        ['icon' => 'fa-file-invoice', 'text' => 'Process payments: record transactions (cash/bank/mobile) and generate receipts.'],
                        ['icon' => 'fa-scale-balanced', 'text' => 'Track balances: monitor outstanding debt, overpayments, and cleared accounts.'],
                        ['icon' => 'fa-chart-pie', 'text' => 'Generate financial reports: revenue, payments, and financial summaries.'],
                        ['icon' => 'fa-receipt', 'text' => 'Manage invoices and receipts: issue official digital receipts and maintain history.'],
                        ['icon' => 'fa-folder-open', 'text' => 'Handle financial records: maintain accurate and secure transaction logs.'],
                        ['icon' => 'fa-user-clock', 'text' => 'Monitor payment compliance: identify and flag students with unpaid fees.'],
                        ['icon' => 'fa-handshake', 'text' => 'Coordinate with administration: share financial status for institutional decisions.'],
                        ['icon' => 'fa-rotate-left', 'text' => 'Manage refunds and adjustments: process corrections, discounts, or scholarships.'],
                        ['icon' => 'fa-clipboard-check', 'text' => 'Support audits: provide detailed data for internal or external auditing.'],
                        ['icon' => 'fa-laptop-code', 'text' => 'Monitor system transactions: track all activities to ensure zero duplicate entries.'],
                        ['icon' => 'fa-shield-heart', 'text' => 'Data Accuracy & Security: verify all entries and maintain absolute confidentiality.'],
                    ];
                @endphp

                @foreach($responsibilities as $index => $res)
                <div class="flex gap-4 p-5 bg-white rounded-2xl border border-slate-100 shadow-sm group hover:border-sky-200 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 flex flex-shrink-0 items-center justify-center text-sky-600 font-black text-sm group-hover:bg-sky-600 group-hover:text-white transition-all shadow-sm">
                        <i class="fas {{ $res['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-1">Standard #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <p class="text-sm font-bold text-slate-600 leading-relaxed">{{ $res['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="p-6 bg-slate-900 flex justify-center items-center gap-4">
                <div class="h-[1px] flex-1 bg-white/10"></div>
                <p class="text-[10px] font-black text-white/40 uppercase tracking-[0.4em]">St. Daniel Institutional Protocol</p>
                <div class="h-[1px] flex-1 bg-white/10"></div>
            </div>
        </div>
    </div>

    <!-- Recent Audit Log -->
    <div class="mt-12 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <h3 class="font-black text-slate-800 uppercase text-sm tracking-widest">
                <i class="fas fa-history text-sky-500 mr-2"></i> Recent Financial Intake
            </h3>
            <a href="{{ route('staff.accountant.ledger') }}" class="text-[10px] font-black text-sky-600 uppercase tracking-widest hover:text-sky-800 transition-colors">View All Streams <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 divide-x divide-y divide-slate-50">
            @forelse($recentPayments as $payment)
            <div class="p-8 hover:bg-slate-50/50 transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <div class="text-[10px] font-black text-sky-600 bg-sky-50 px-3 py-1 rounded-full border border-sky-100 uppercase tracking-widest">{{ $payment->payment_method ?? 'BANK' }}</div>
                    <div class="text-[10px] font-bold text-slate-300 uppercase tracking-tighter">{{ $payment->paid_at ? $payment->paid_at->diffForHumans() : 'Just Now' }}</div>
                </div>
                <h4 class="font-black text-slate-800 text-lg leading-tight group-hover:text-sky-600 transition-colors mb-4">
                    {{ $payment->registration->first_name ?? 'Student' }} 
                    {{ $payment->registration->last_name ?? '' }}
                </h4>
                <div class="flex justify-between items-center bg-slate-50 p-4 rounded-xl border border-slate-100">
                    <div class="text-[10px] font-black text-slate-400 uppercase">Amount</div>
                    <div class="font-black text-slate-900 text-lg">+{{ number_format($payment->amount) }} <span class="text-xs">TZS</span></div>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <span class="text-[9px] font-bold text-slate-300">Invoice: {{ $payment->invoice_number }}</span>
                </div>
            </div>
            @empty
            <div class="col-span-3 p-20 text-center">
                <i class="fas fa-receipt text-6xl text-slate-100 mb-6"></i>
                <p class="text-xs font-black text-slate-300 uppercase tracking-[0.4em]">No Recorded Intake Data</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
