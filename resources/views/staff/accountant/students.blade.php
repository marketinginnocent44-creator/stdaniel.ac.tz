@extends('staff.layouts.accountant-layout')

@section('header_title', 'Student Accounts & Invoices')

@section('accountant_content')
<div class="animate-fade-in">
    <!-- Header Section -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Student Accounts & Invoices</h2>
            <p class="text-slate-500 font-medium mt-1">View fee structure, outstanding balances, and invoice payment records</p>
        </div>

        <form action="{{ route('staff.accountant.students') }}" method="GET" class="flex items-center gap-4 w-full md:w-auto">
            <div class="relative flex-1 md:w-96">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Student Name, Registry ID, or Student ID..." class="w-full pl-12 pr-4 py-3.5 bg-white border border-slate-200 rounded-2xl text-sm font-bold focus:outline-none focus:ring-4 focus:ring-sky-500/5 focus:border-sky-500 transition-all">
            </div>
            <button type="submit" class="bg-slate-900 text-white px-8 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition-all">Filter</button>
        </form>
    </div>

    <!-- Student Cards Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
        @forelse($students as $student)
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden group hover:shadow-xl hover:shadow-sky-500/5 transition-all duration-500">
                <div class="flex flex-col md:flex-row h-full">
                    <!-- Student Identity -->
                    <div class="w-full md:w-64 p-8 bg-slate-50/50 border-r border-slate-50 flex flex-col">
                        <div class="w-20 h-20 rounded-3xl bg-white shadow-sm flex items-center justify-center text-sky-600 border border-slate-100 text-2xl font-black mb-6">
                            {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                        </div>
                        <h3 class="font-black text-slate-900 text-lg leading-tight mb-1">{{ $student->first_name }} {{ $student->last_name }}</h3>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Reg ID: ST-{{ str_pad($student->id, 5, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-6">
                            @if($student->student_id)
                                {{ $student->student_id }}
                            @else
                                <span class="text-amber-600">No Student ID</span>
                            @endif
                        </p>

                        <div class="mt-auto">
                            <span class="text-[9px] font-black bg-sky-50 text-sky-700 px-3 py-1.5 rounded-full border border-sky-100 uppercase tracking-widest">
                                {{ $student->course->code ?? 'General' }}
                            </span>
                        </div>
                    </div>

                    <!-- Financial Status -->
                    <div class="flex-1 p-8">
                        @php
                            $course = $student->course;
                            $tuitionFee = $course->fee ?? 0;
                            $installment1 = $course->installment_1 ?? 0;
                            $installment2 = $course->installment_2 ?? 0;
                            $uniformFee = $course->uniform_fee ?? 0;
                            $stationeryFee = $course->stationery_fee ?? 0;
                            $formFee = $course->form_fee ?? 0;

                            // Total course fee from course structure
                            $totalCourseFee = $tuitionFee + $installment1 + $installment2 + $uniformFee + $stationeryFee + $formFee;

                            // Separate tuition (fee + installments) from other expenses
                            $totalTuition = $tuitionFee + $installment1 + $installment2;
                            $totalOtherExpenses = $uniformFee + $stationeryFee + $formFee;

                            // Total paid from invoices
                            $totalPaid = $student->total_paid ?? 0;

                            // Outstanding balance
                            $balance = $totalCourseFee - $totalPaid;

                            // Collect all accepted/paid invoices for this student
                            $studentInvoices = $student->invoices->whereIn('status', ['approved', 'paid']);
                            $pendingInvoices = $student->invoices->where('status', 'pending');
                        @endphp

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <!-- Total Course Fee -->
                            <div>
                                <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Fee (Course)</div>
                                <div class="text-lg font-black text-slate-800 leading-none">{{ number_format($totalCourseFee) }} <span class="text-[9px] opacity-50">TZS</span></div>
                            </div>
                            <!-- Total Paid -->
                            <div>
                                <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Paid</div>
                                <div class="text-lg font-black text-emerald-600 leading-none">{{ number_format($totalPaid) }} <span class="text-[9px] opacity-50">TZS</span></div>
                            </div>
                        </div>

                        <!-- Fee Breakdown -->
                        <div class="bg-slate-50 rounded-xl p-4 mb-6 border border-slate-100">
                            <div class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-3">Fee Breakdown</div>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center text-[10px]">
                                    <span class="text-slate-600 font-medium">Tuition Fee</span>
                                    <span class="font-black text-slate-800">{{ number_format($tuitionFee) }}</span>
                                </div>
                                @if($installment1 > 0)
                                <div class="flex justify-between items-center text-[10px]">
                                    <span class="text-slate-600 font-medium">Installment 1</span>
                                    <span class="font-black text-slate-800">{{ number_format($installment1) }}</span>
                                </div>
                                @endif
                                @if($installment2 > 0)
                                <div class="flex justify-between items-center text-[10px]">
                                    <span class="text-slate-600 font-medium">Installment 2</span>
                                    <span class="font-black text-slate-800">{{ number_format($installment2) }}</span>
                                </div>
                                @endif
                                @if($uniformFee > 0)
                                <div class="flex justify-between items-center text-[10px]">
                                    <span class="text-slate-600 font-medium">Uniform Fee</span>
                                    <span class="font-black text-slate-800">{{ number_format($uniformFee) }}</span>
                                </div>
                                @endif
                                @if($stationeryFee > 0)
                                <div class="flex justify-between items-center text-[10px]">
                                    <span class="text-slate-600 font-medium">Stationery Fee</span>
                                    <span class="font-black text-slate-800">{{ number_format($stationeryFee) }}</span>
                                </div>
                                @endif
                                @if($formFee > 0)
                                <div class="flex justify-between items-center text-[10px]">
                                    <span class="text-slate-600 font-medium">Form Fee</span>
                                    <span class="font-black text-slate-800">{{ number_format($formFee) }}</span>
                                </div>
                                @endif
                                <div class="flex justify-between items-center pt-2 border-t border-slate-200 text-sm font-black">
                                    <span class="text-slate-900">Total</span>
                                    <span class="text-slate-900">{{ number_format($totalCourseFee) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Outstanding Balance -->
                        <div class="mb-4">
                            <div class="flex justify-between items-center px-4 py-3 rounded-xl {{ $balance > 0 ? 'bg-red-50 border border-red-100' : 'bg-emerald-50 border border-emerald-100' }}">
                                <div>
                                    <div class="text-[9px] font-black {{ $balance > 0 ? 'text-red-600' : 'text-emerald-600' }} uppercase tracking-widest">
                                        {{ $balance > 0 ? 'Outstanding Balance' : 'Balance Cleared' }}
                                    </div>
                                    <div class="text-xl font-black {{ $balance > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                                        @if($balance <= 0)
                                            <i class="fas fa-check-circle text-sm mr-1"></i> CLEARED
                                        @else
                                            TZS {{ number_format($balance) }}
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right">
                                    @if($balance > 0)
                                        <!-- Collect Payment Button -->
                                        <button onclick="document.getElementById('collect-modal-{{ $student->id }}').classList.remove('hidden')" class="px-6 py-2.5 rounded-xl bg-sky-600 text-white text-[10px] font-black uppercase tracking-widest hover:bg-sky-700 transition-all shadow-lg shadow-sky-600/20">
                                            <i class="fas fa-money-bill-wave mr-1"></i> Collect Payment
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

<!-- Payment/Invoice Records -->
                         <div class="border border-slate-100 rounded-2xl overflow-hidden mb-2">
                             <div class="p-3 bg-slate-50/50 border-b border-slate-100">
                                 <div class="flex justify-between items-center">
                                     <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Invoice & Payment Records</span>
                                 </div>
                             </div>
                            <div class="max-h-48 overflow-y-auto">
                                <table class="w-full text-left">
                                    <thead class="bg-slate-50 text-[9px] text-slate-400 uppercase tracking-widest">
                                        <tr>
                                            <th class="py-3 px-4">Invoice #</th>
                                            <th class="py-3 px-4">Type</th>
                                            <th class="py-3 px-4">Amount</th>
                                            <th class="py-3 px-4">Status</th>
                                            <th class="py-3 px-4">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-xs divide-y divide-slate-50">
                                        @forelse($studentInvoices as $invoice)
                                        <tr class="hover:bg-slate-50/50">
                                            <td class="py-3 px-4 font-black text-slate-800">
                                                {{ $invoice->invoice_number ?? 'INV-' . str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}
                                                @if($invoice->control_number_fee)
                                                    <div class="text-[8px] text-slate-400">Ctrl: {{ $invoice->control_number_fee }}</div>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                <span class="font-medium text-slate-700">
                                                    @if(in_array($invoice->payment_type, ['fee', 'full_payment', 'first_installment', 'second_installment']))
                                                        Tuition Fee
                                                    @elseif($invoice->payment_type === 'uniform')
                                                        Uniform
                                                    @elseif($invoice->payment_type === 'stationery')
                                                        Stationery
                                                    @elseif($invoice->payment_type === 'form')
                                                        Form Fee
                                                    @else
                                                        {{ ucfirst($invoice->payment_type ?? 'Other') }}
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 font-bold text-slate-800">TZS {{ number_format($invoice->amount) }}</td>
                                            <td class="py-3 px-4">
                                                @if($invoice->status === 'paid')
                                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[8px] font-black bg-emerald-50 text-emerald-700 border border-emerald-100">
                                                        <i class="fas fa-check-circle text-[8px]"></i> Paid
                                                    </span>
                                                @elseif($invoice->status === 'approved')
                                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[8px] font-black bg-sky-50 text-sky-700 border border-sky-100">
                                                        <i class="fas fa-check-circle text-[8px]"></i> Approved
                                                    </span>
                                                @elseif($invoice->status === 'pending')
                                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[8px] font-black bg-amber-50 text-amber-700 border border-amber-100">
                                                        <i class="fas fa-clock text-[8px]"></i> Pending
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-[8px] font-black bg-rose-50 text-rose-700 border border-rose-100">
                                                        <i class="fas fa-times-circle text-[8px]"></i> {{ ucfirst($invoice->status) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-slate-500">
                                                {{ $invoice->paid_at ? $invoice->paid_at->format('d M Y') : ($invoice->processed_at ? $invoice->processed_at->format('d M Y') : $invoice->created_at->format('d M Y')) }}
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="py-8 text-center text-slate-400 text-[10px]">
                                                @if($studentInvoices->count() === 0 && $pendingInvoices->count() === 0)
                                                    No invoices generated yet
                                                @elseif($pendingInvoices->count() > 0)
                                                    <span class="text-amber-600 font-medium">{{ $pendingInvoices->count() }} invoice(s) pending approval</span>
                                                @else
                                                    <span class="text-emerald-600 font-medium">All invoices cleared!</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if($pendingInvoices->count() > 0)
                        <div class="border border-amber-200 rounded-2xl bg-amber-50/50 p-4 mb-2">
                            <div class="text-[9px] font-black text-amber-700 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <i class="fas fa-clock"></i> Pending Invoices ({{ $pendingInvoices->count() }})
                            </div>
                            @foreach($pendingInvoices as $pInv)
                            <div class="flex justify-between items-center text-[10px] py-1">
                                <span class="text-slate-600">{{ $pInv->payment_type ?? 'Invoice' }} - TZS {{ number_format($pInv->amount) }}</span>
                                <span class="text-amber-600 font-bold">Awaiting Approval</span>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <!-- Collect Payment Modal -->
                        <div id="collect-modal-{{ $student->id }}" class="hidden fixed inset-0 z-[100] bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-6 text-left">
                            <div class="bg-white rounded-[2rem] w-full max-w-md p-10 shadow-2xl animate-fade-in relative">
                                <button onclick="document.getElementById('collect-modal-{{ $student->id }}').classList.add('hidden')" class="absolute top-8 right-8 text-slate-300 hover:text-slate-900">
                                    <i class="fas fa-times"></i>
                                </button>
                                <h3 class="text-2xl font-black text-slate-900 mb-2">Collect Payment</h3>
                                <p class="text-slate-400 text-sm font-medium mb-2 uppercase tracking-widest">Student: {{ $student->first_name }} {{ $student->last_name }}</p>
                                <p class="text-slate-400 text-sm font-medium mb-8 uppercase tracking-widest">Student ID: {{ $student->student_id ?? 'N/A' }} | Reg ID: ST-{{ str_pad($student->id, 5, '0', STR_PAD_LEFT) }}</p>

                                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 mb-8">
                                    <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Outstanding Balance</div>
                                    <div class="text-3xl font-black text-red-600">TZS {{ number_format($balance) }}</div>
                                </div>

                                <form action="{{ route('staff.accountant.invoice.paid-by-student', $student->id) }}" method="POST" class="space-y-6">
                                    @csrf
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Payment Type</label>
                                        <select name="payment_type" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black focus:ring-4 focus:ring-sky-500/5 focus:outline-none">
                                            <option value="fee">Tuition Fee</option>
                                            <option value="uniform">Uniform Fee</option>
                                            <option value="stationery">Stationery Fee</option>
                                            <option value="form">Form Fee</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Payment Method</label>
                                        <select name="payment_method" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black focus:ring-4 focus:ring-sky-500/5 focus:outline-none">
                                            <option value="cash">Cash Deposit</option>
                                            <option value="bank">Bank Transfer</option>
                                            <option value="m-pesa">M-Pesa</option>
                                            <option value="tigo-pesa">Tigo-Pesa</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Amount (TZS)</label>
                                        <input type="number" name="amount" value="{{ $balance }}" min="1" max="{{ $balance }}" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black focus:ring-4 focus:ring-sky-500/5 focus:outline-none" required>
                                    </div>
                                    <div>
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Notes (Optional)</label>
                                        <textarea name="notes" class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-black focus:ring-4 focus:ring-sky-500/5 focus:outline-none" rows="2"></textarea>
                                    </div>
                                    <button type="submit" class="w-full py-5 bg-sky-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-sky-700 shadow-xl shadow-sky-600/20 transition-all">
                                        <i class="fas fa-money-bill-wave mr-2"></i> Record Payment
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="xl:col-span-2 py-32 text-center bg-white rounded-[3rem] border border-slate-100 shadow-sm">
                <i class="fas fa-users-slash text-6xl text-slate-100 mb-6"></i>
                <h3 class="text-xl font-black text-slate-300 uppercase tracking-[0.2em]">No Students Found</h3>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-2">No students match the current filters.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12 p-8 bg-white rounded-[2rem] border border-slate-100 shadow-sm">
        {{ $students->links() }}
    </div>
</div>
@endsection