@extends('college.student-layout')

@section('student_content')
<style>
    .section-header { margin-bottom: 30px; }
    .section-header h2 { color: #1e3a5f; margin: 0 0 8px; }
    .section-header p { color: #64748b; margin: 0; }
    .balance-card { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; border-radius: 20px; padding: 30px; margin-bottom: 30px; }
    .balance-amount { font-size: 2.5rem; font-weight: 800; margin: 10px 0; }
    .fee-card { background: #f8fafc; border-radius: 16px; padding: 25px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
    .fee-card h4 { margin: 0 0 15px; color: #1e3a5f; display: flex; align-items: center; gap: 10px; }
    .fee-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
    .fee-row:last-child { border-bottom: none; }
    .fee-label { color: #64748b; font-size: 0.9rem; }
    .fee-value { color: #1e3a5f; font-weight: 700; }
    .payment-option { background: #fff; border: 2px solid #e2e8f0; border-radius: 12px; padding: 18px 20px; margin-bottom: 12px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 15px; }
    .payment-option:hover { border-color: #2563eb; transform: translateX(5px); }
    .payment-option.selected { border-color: #2563eb; background: #eff6ff; }
    .payment-option input[type="radio"] { width: 20px; height: 20px; accent-color: #2563eb; }
    .payment-option-details { flex: 1; }
    .payment-option-title { font-weight: 700; color: #1e3a5f; font-size: 1rem; }
    .payment-option-subtitle { color: #64748b; font-size: 0.85rem; margin-top: 2px; }
    .payment-option-amount { font-size: 1.1rem; font-weight: 800; color: #2563eb; white-space: nowrap; }
    .request-btn { background: linear-gradient(135deg, #059669, #10b981); color: white; border: none; padding: 16px 30px; border-radius: 12px; font-weight: 700; cursor: pointer; width: 100%; font-size: 1rem; display: flex; align-items: center; justify-content: center; gap: 10px; }
    .request-btn:hover { background: #047857; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3); }
    .payment-item { display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; background: #f8fafc; border-radius: 12px; margin-bottom: 10px; border: 1px solid #e2e8f0; }
    .payment-status { font-weight: 600; }
    .status-paid { color: #059669; }
    .status-pending { color: #d97706; }
    .empty-state { text-align: center; padding: 60px 20px; background: #f8fafc; border-radius: 16px; border: 1px dashed #cbd5e1; }
    .empty-state i { font-size: 3rem; color: #94a3b8; margin-bottom: 20px; }
    .notes-input { width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 1rem; margin-top: 10px; }
    .notes-input:focus { outline: none; border-color: #2563eb; }
    .alert-success { background: #d1fae5; border: 1px solid #34d399; color: #065f46; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .alert-error { background: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .invoice-summary { background: #f0fdf4; border: 2px solid #22c55e; border-radius: 12px; padding: 20px; margin-bottom: 20px; }
    .invoice-summary h4 { color: #166534; margin: 0 0 10px; }
    .invoice-summary-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #86efac; }
    .invoice-summary-row:last-child { border-bottom: none; font-weight: 700; font-size: 1.1rem; }
    .amount-display { font-size: 1.2rem; font-weight: 800; color: #2563eb; }
    .btn-download { display: inline-flex; align-items: center; gap: 8px; background: #2563eb; color: white; text-decoration: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; }
    .btn-download:hover { background: #1d4ed8; }
    .btn-primary { display: inline-flex; align-items: center; gap: 8px; background: #059669; color: white; text-decoration: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; }
    .btn-primary:hover { background: #047857; }
    .receipt-card { background: linear-gradient(135deg, #059669, #10b981); color: white; border-radius: 12px; padding: 25px; margin-top: 20px; }
    .receipt-card h4 { margin: 0 0 15px; display: flex; align-items: center; gap: 10px; }
    .receipt-number { background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 8px; font-family: monospace; font-size: 1.2rem; }
</style>

@php
$course = $userRegistration->course ?? null;
$category = $course->category ?? null;
$totalFee = $course->fee ?? 500000;
$totalPaid = $paymentHistory->sum('amount');
$outstandingBalance = $totalFee - $totalPaid;
@endphp

<div class="section-header">
    <h2><i class="fas fa-money-bill-wave" style="margin-right:10px;color:#2563eb;"></i>Payment</h2>
    <p>Manage your fee payments</p>
</div>

@if(session('success'))
<div class="alert-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert-error">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

@if($course)
<div class="balance-card">
    <div>Outstanding Balance</div>
    <div class="balance-amount">TZS {{ number_format($outstandingBalance, 0) }}</div>
    <div style="display: flex; gap: 20px; font-weight: 600; opacity: 0.9;">
        <span>Total: TZS {{ number_format($totalFee, 0) }}</span>
        <span>|</span>
        <span>Paid: TZS {{ number_format($totalPaid, 0) }}</span>
    </div>
</div>

<!-- Official Payment History -->
<div class="fee-card" style="background: #fff; border-top: 4px solid #059669;">
    <h4><i class="fas fa-history" style="color: #059669;"></i> Official Payment History</h4>
    <p style="color:#64748b;font-size:0.85rem;margin-bottom:20px;">This history reflects payments verified by the Accountant Office.</p>
    
    @forelse($paymentHistory as $payment)
    <div class="payment-item" style="background: #f0fdf4; border-color: #dcfce7;">
        <div>
            <div style="font-weight:700; color: #166534;">
                <i class="fas fa-check-circle"></i> {{ $payment->invoice_number }}
            </div>
            <div style="color:#64748b;font-size:0.85rem;">{{ $payment->processed_at->format('d M Y, H:i') }}</div>
        </div>
        <div style="text-align:right;">
            <div style="font-weight:800; color: #059669; font-size: 1.1rem;">+ TZS {{ number_format($payment->amount, 0) }}</div>
            <div style="font-size:0.75rem;color:#64748b;">Method: {{ $payment->payment_method ?? 'CASH/BANK' }}</div>
        </div>
    </div>
    @empty
    <div style="text-align:center; padding:20px; color:#94a3b8; font-style:italic; font-size:0.9rem;">
        No verified payments found in your history.
    </div>
    @endforelse
</div>

<div class="fee-card">
    <h4><i class="fas fa-file-invoice"></i> Create Invoice</h4>
    <p style="color:#64748b;margin-bottom:20px;">Select payment type:</p>
    
    <form id="invoiceForm" method="POST" action="{{ route('student.fees.request-invoice') }}">
        @csrf
        
        <label class="payment-option" onclick="selectPayment(this, 'full_payment', '{{ $totalFee }}')">
            <input type="radio" name="payment_type" value="full_payment" checked>
            <div class="payment-option-details">
                <div class="payment-option-title">Tuition Fee</div>
                <div class="payment-option-subtitle">Full program fee</div>
            </div>
            <div class="payment-option-amount">TZS {{ number_format($totalFee, 0) }}</div>
        </label>
        
        <label class="payment-option" onclick="selectPayment(this, 'other', '0')">
            <input type="radio" name="payment_type" value="other">
            <div class="payment-option-details">
                <div class="payment-option-title">Other Payment</div>
                <div class="payment-option-subtitle">Any other payment</div>
            </div>
            <div class="payment-option-amount">--</div>
        </label>
        
        <div style="margin-top:20px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;color:#1e3a5f;">Amount</label>
            <input type="number" name="amount" id="amountInput" placeholder="Enter amount" class="notes-input" required min="1" value="{{ $totalFee }}">
        </div>
        
        <div style="margin-top:15px;">
            <label style="display:block;margin-bottom:8px;font-weight:600;color:#1e3a5f;">Notes (Optional)</label>
            <textarea name="notes" class="notes-input" placeholder="Add any notes..." rows="2"></textarea>
        </div>
        
        <button type="submit" class="request-btn" style="margin-top:20px;">
            <i class="fas fa-plus-circle"></i> Create Invoice
        </button>
    </form>
</div>

@if(isset($invoiceRequests) && $invoiceRequests->count() > 0)
<div class="fee-card" style="margin-top:30px;">
    <h4><i class="fas fa-list"></i> My Generated Invoices</h4>
    @foreach($invoiceRequests as $inv)
    <div class="payment-item">
        <div>
            <div style="font-weight:600;">
                @if(in_array($inv->payment_type, ['fee', 'full_payment', 'first_installment', 'second_installment'])) Tuition Fee @else Other @endif
            </div>
            <div style="color:#64748b;font-size:0.85rem;">{{ $inv->created_at->format('d M Y, H:i') }}</div>
        </div>
        <div style="text-align:right;">
            @if($inv->status == 'approved')
                <a href="{{ route('student.invoice.download', $inv) }}" class="btn-download">
                    <i class="fas fa-download"></i> Download for Payment
                </a>
                <div style="font-size:0.8rem;color:#64748b;margin-top:5px;">Invoice: {{ $inv->invoice_number }}</div>
            @elseif($inv->status == 'paid')
                <div style="background: #059669; color: white; padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; display: inline-block; font-weight: 700;">
                    <i class="fas fa-check-circle"></i> PAYMENT VERIFIED
                </div>
                <div style="font-size:0.8rem;color:#059669;margin-top:5px;">Paid: {{ $inv->invoice_number }}</div>
            @elseif($inv->status == 'rejected')
                <span style="color:#dc2626;font-weight:600;">Rejected</span>
            @else
                <span class="payment-status status-pending"><i class="fas fa-clock"></i> Pending Approval</span>
            @endif
            <div style="font-weight:700;margin-top:5px;">TZS {{ number_format($inv->amount, 0) }}</div>
        </div>
    </div>
    @endforeach
</div>
@endif

<div class="fee-card" style="margin-top:30px;">
    <h4><i class="fas fa-university"></i> Bank Details</h4>
    <div style="background:#f8fafc;padding:15px;border-radius:10px;border-left:4px solid #dc2626;">
        <p style="margin:0;font-weight:700;color:#1e3a5f;">Account Name: S.T DANIEL VOCATIONAL TRAINING CENTRE</p>
        <p style="margin:10px 0 0;font-size:1.2rem;font-weight:800;color:#1e3a5f;">Account No: 0340204001</p>
        <p style="margin:10px 0 0;color:#64748b;">Bank: DTB</p>
    </div>
</div>

<script>
let selectedType = '';

function selectPayment(element, type, amount) {
    document.querySelectorAll('.payment-option').forEach(e => e.classList.remove('selected'));
    element.classList.add('selected');
    selectedType = type;
    var amt = parseInt(amount) || 0;
    document.getElementById('amountInput').value = amt;
}

document.getElementById('amountInput').addEventListener('input', function() {
    if (selectedType === 'other') {
        var amount = parseInt(this.value) || 0;
    }
});
</script>

@else
<div class="empty-state">
    <i class="fas fa-money-bill-wave"></i>
    <h4>No Payment Available</h4>
    <p>Please enroll in a program first.</p>
</div>
@endif
@endsection