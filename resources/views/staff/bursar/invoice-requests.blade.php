<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Requests - Staff Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/staff-dashboard.css') }}">
    <style>
        .invoice-card { background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 15px; border: 1px solid #e2e8f0; }
        .invoice-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
        .invoice-title { font-weight: 700; font-size: 1.1rem; color: #1e3a5f; }
        .invoice-meta { color: #64748b; font-size: 0.85rem; margin-top: 5px; }
        .invoice-amount { font-size: 1.3rem; font-weight: 800; color: #2563eb; }
        .invoice-actions { display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap; }
        .btn-approve { background: #059669; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 5px; }
        .btn-approve:hover { background: #047857; }
        .btn-reject { background: #dc2626; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .btn-reject:hover { background: #b91c1c; }
        .btn-paid { background: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 5px; }
        .btn-paid:hover { background: #1d4ed8; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #dbeafe; color: #1e40af; }
        .status-paid { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .tab-navigation { display: flex; gap: 20px; margin-bottom: 25px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .tab-link { padding: 10px 20px; font-weight: 600; color: #64748b; cursor: pointer; }
        .tab-link.active { color: #2563eb; }
        .invoice-number { background: #1e3a5f; color: white; padding: 5px 10px; border-radius: 5px; font-family: monospace; }
    </style>
</head>
<body>
    @include('staff.partials.sidebar')

    <div class="main-content">
        @include('staff.partials.topbar', ['title' => 'Invoice Management'])

        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-file-invoice"></i> Student Invoice Requests</h2>
                </div>
                <div class="card-body">
                    <div class="tab-navigation">
                        <div class="tab-link active">Pending ({{ $pendingInvoices->total() }})</div>
                        <div class="tab-link" style="color: #059669;">Approved & Ready to Pay ({{ $approvedInvoices->total() ?? 0 }})</div>
                        <div class="tab-link" style="color: #2563eb;">Paid ({{ $paidInvoices->total() ?? 0 }})</div>
                    </div>
                    
                    @forelse($pendingInvoices as $invoice)
                    <div class="invoice-card">
                        <div class="invoice-header">
                            <div>
                                <div class="invoice-title">{{ $invoice->registration->first_name ?? '' }} {{ $invoice->registration->last_name ?? '' }}</div>
                                <div class="invoice-meta">
                                    <i class="fas fa-envelope"></i> {{ $invoice->registration->user->email ?? 'N/A' }} | 
                                    <i class="fas fa-graduation-cap"></i> {{ $invoice->course->name ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="invoice-amount">TZS {{ number_format($invoice->amount, 0) }}</div>
                        </div>
                        <div style="background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 10px;">
                            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                                <div><strong>Payment Type:</strong> 
                                    @switch($invoice->payment_type)
                                        @case('fee') Fee @break
                                        @case('other') Other @break
                                        @default {{ $invoice->payment_type }}
                                    @endswitch
                                </div>
                                <div><strong>Requested:</strong> {{ $invoice->created_at->format('d M Y') }}</div>
                            </div>
                            @if($invoice->notes)
                            <div style="margin-top: 10px; color: #64748b; font-size: 0.9rem;">
                                <strong>Notes:</strong> {{ $invoice->notes }}
                            </div>
                            @endif
                        </div>
                        <div class="invoice-actions">
                            <form method="POST" action="{{ route('staff.bursar.invoice.approve', $invoice) }}">
                                @csrf
                                <button type="submit" class="btn-approve" onclick="return confirm('Approve this invoice? Student will be able to download and pay.')">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                            </form>
                            <form method="POST" action="{{ route('staff.bursar.invoice.reject', $invoice) }}">
                                @csrf
                                <button type="submit" class="btn-reject" onclick="return confirm('Reject this invoice request?')">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 40px; color: #64748b;">
                        <i class="fas fa-check-circle" style="font-size: 3rem; color: #059669; margin-bottom: 15px;"></i>
                        <p>No pending invoice requests</p>
                    </div>
                    @endforelse

                    @if($pendingInvoices->hasPages())
                    <div style="margin-top: 20px;">
                        {{ $pendingInvoices->links() }}
                    </div>
                    @endif
                </div>
            </div>

            @if(isset($approvedInvoices) && $approvedInvoices->count() > 0)
            <div class="card" style="margin-top: 30px;">
                <div class="card-header">
                    <h2><i class="fas fa-money-check-alt"></i> Approved - Awaiting Payment</h2>
                </div>
                <div class="card-body">
                    @foreach($approvedInvoices as $invoice)
                    <div class="invoice-card">
                        <div class="invoice-header">
                            <div>
                                <div class="invoice-title">
                                    {{ $invoice->registration->first_name ?? '' }} {{ $invoice->registration->last_name ?? '' }}
                                    <span class="invoice-number">{{ $invoice->invoice_number }}</span>
                                </div>
                                <div class="invoice-meta">
                                    {{ $invoice->course->name ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="invoice-amount">TZS {{ number_format($invoice->amount, 0) }}</div>
                        </div>
                        <div class="invoice-actions">
                            <form method="POST" action="{{ route('staff.bursar.invoice.paid', $invoice) }}">
                                @csrf
                                <button type="submit" class="btn-paid" onclick="return confirm('Mark as paid? Confirm that student has paid.')">
                                    <i class="fas fa-check-double"></i> Mark as Paid
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if(isset($paidInvoices) && $paidInvoices->count() > 0)
            <div class="card" style="margin-top: 30px;">
                <div class="card-header">
                    <h2><i class="fas fa-check-circle" style="color: #059669;"></i> Paid Invoices</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Invoice No</th>
                                    <th>Student</th>
                                    <th>Program</th>
                                    <th>Payment Type</th>
                                    <th>Amount</th>
                                    <th>Paid Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($paidInvoices as $invoice)
                                <tr>
                                    <td><span class="invoice-number">{{ $invoice->invoice_number }}</span></td>
                                    <td>{{ $invoice->registration->first_name ?? '' }} {{ $invoice->registration->last_name ?? '' }}</td>
                                    <td>{{ $invoice->course->name ?? 'N/A' }}</td>
                                    <td>{{ $invoice->payment_type }}</td>
                                    <td>TZS {{ number_format($invoice->amount, 0) }}</td>
                                    <td>{{ $invoice->paid_at->format('d M Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</body>
</html>