<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $invoice->status == 'paid' ? 'Receipt' : 'Invoice' }} - {{ $invoice->invoice_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; padding: 20px; }
        .invoice-container { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .invoice-header { background: linear-gradient(135deg, #1e3a5f, #2563eb); color: white; padding: 40px; display: flex; justify-content: space-between; align-items: center; }
        .invoice-title { font-size: 2rem; font-weight: 700; }
        .invoice-number { font-size: 1.5rem; font-weight: 600; background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 8px; }
        .invoice-body { padding: 40px; }
        .college-info { margin-bottom: 30px; }
        .college-name { font-size: 1.5rem; font-weight: 700; color: #1e3a5f; }
        .college-address { color: #64748b; margin-top: 8px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .info-box { background: #f8fafc; padding: 20px; border-radius: 10px; }
        .info-label { color: #64748b; font-size: 0.85rem; margin-bottom: 5px; }
        .info-value { color: #1e3a5f; font-weight: 600; font-size: 1.1rem; }
        .invoice-table { width: 100%; border-collapse: collapse; margin: 30px 0; }
        .invoice-table th { background: #1e3a5f; color: white; padding: 15px; text-align: left; }
        .invoice-table td { padding: 15px; border-bottom: 1px solid #e2e8f0; }
        .invoice-table tr:last-child td { border-bottom: none; }
        .amount-column { text-align: right; }
        .total-row { background: #eff6ff; font-weight: 700; font-size: 1.2rem; }
        .control-section { background: #fef3c7; border: 1px solid #fbbf24; border-radius: 10px; padding: 20px; margin: 20px 0; }
        .control-title { font-weight: 700; color: #92400e; margin-bottom: 15px; font-size: 1.1rem; }
        .control-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .control-item { background: white; padding: 15px; border-radius: 8px; border-left: 3px solid #f59e0b; }
        .control-label { font-size: 0.8rem; color: #64748b; margin-bottom: 5px; }
        .control-value { font-size: 1.2rem; font-weight: 700; color: #1e3a5f; font-family: monospace; }
        .bank-details { background: #f8fafc; padding: 25px; border-radius: 10px; margin-top: 30px; border-left: 4px solid #dc2626; }
        .bank-title { font-weight: 700; color: #1e3a5f; margin-bottom: 15px; font-size: 1.1rem; }
        .bank-info p { margin: 5px 0; color: #64748b; }
        .bank-account { font-size: 1.3rem; font-weight: 700; color: #1e3a5f; }
        .paid-stamp { background: #059669; color: white; border: 3px solid white; padding: 15px 30px; border-radius: 8px; font-size: 1.5rem; font-weight: 700; transform: rotate(-15deg); position: absolute; right: 50px; top: 100px; }
        .print-btn { position: fixed; bottom: 30px; right: 30px; background: #2563eb; color: white; border: none; padding: 15px 30px; border-radius: 50px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4); display: flex; align-items: center; gap: 10px; }
        .print-btn:hover { background: #1d4ed8; }
        @media print {
            .print-btn { display: none; }
            body { padding: 0; }
            .invoice-container { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-container" style="position: relative;">
        <div class="invoice-header">
            <div>
                <div class="invoice-title">@if($invoice->status == 'paid') RECEIPT @else INVOICE @endif</div>
                <div style="opacity: 0.9; margin-top: 8px;">St. Daniel Vocational Training Centre</div>
            </div>
            <div class="invoice-number">{{ $invoice->invoice_number }}</div>
            @if($invoice->status == 'paid')
            <div class="paid-stamp">PAID</div>
            @endif
        </div>
        
        <div class="invoice-body">
            <div class="college-info">
                <div class="college-name">ST. DANIEL VOCATIONAL TRAINING CENTRE</div>
                <div class="college-address">
                    NHC, Sokoni Singida | P.O. Box 236, Singida | Tel: 0659 658 676<br>
                    Email: stdanielvtc@gmail.com | Reg. No: 612697
                </div>
            </div>
            
            <div class="info-grid">
                <div class="info-box">
                    <div class="info-label">Bill To</div>
                    <div class="info-value">{{ $registration->first_name }} {{ $registration->last_name }}</div>
                    <div style="color: #64748b; margin-top: 5px;">{{ $registration->email }}</div>
                    <div style="color: #64748b;">{{ $registration->phone ?? 'N/A' }}</div>
                    @if($registration->student_id)
                    <div style="color: #64748b; margin-top: 5px;">Student ID: <strong>{{ $registration->student_id }}</strong></div>
                    @endif
                </div>
                <div class="info-box" style="text-align: right;">
                    <div class="info-label">Invoice Date</div>
                    <div class="info-value">{{ $invoice->processed_at->format('d M Y') }}</div>
                    <div class="info-label" style="margin-top: 15px;">Due Date</div>
                    <div class="info-value">{{ $invoice->processed_at->addDays(7)->format('d M Y') }}</div>
                    @if($registration->course)
                    <div class="info-label" style="margin-top: 15px;">Program</div>
                    <div class="info-value">{{ $registration->course->name }}</div>
                    @endif
                </div>
            </div>
            
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="amount-column">Amount (TZS)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>@if(in_array($invoice->payment_type, ['fee', 'full_payment', 'first_installment', 'second_installment'])) Tuition Fee @else Other Payment @endif</strong>
                            @if($invoice->notes)
                            <div style="color: #64748b; font-size: 0.9rem; margin-top: 5px;">{{ $invoice->notes }}</div>
                            @endif
                            @if($invoice->course)
                            <div style="color: #64748b; font-size: 0.9rem; margin-top: 5px;">
                                Program: {{ $invoice->course->name }}
                            </div>
                            @endif
                        </td>
                        <td class="amount-column" style="font-size: 1.2rem; font-weight: 600;">
                            {{ number_format($invoice->amount, 0) }}
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td style="padding: 20px 15px;">TOTAL</td>
                        <td class="amount-column" style="padding: 20px 15px;">TZS {{ number_format($invoice->amount, 0) }}</td>
                    </tr>
                </tfoot>
            </table>
            
            @if($invoice->status != 'paid')
            <!-- Control Numbers Section -->
            <div class="control-section">
                <div class="control-title"><i class="fas fa-barcode"></i> Control Numbers for Payment</div>
                <div class="control-grid">
                    <div class="control-item">
                        <div class="control-label">School Fee Control Number</div>
                        <div class="control-value">{{ $invoice->control_number_fee ?? 'Will be assigned after approval' }}</div>
                    </div>
                    <div class="control-item">
                        <div class="control-label">Other Payments Control Number</div>
                        <div class="control-value">{{ $invoice->control_number_other ?? 'Will be assigned after approval' }}</div>
                    </div>
                </div>
            </div>
            
            <div class="bank-details">
                <div class="bank-title"><i class="fas fa-university"></i> Bank Details</div>
                <div class="bank-info">
                    <p>Account Name: <strong>S.T DANIEL VOCATIONAL TRAINING CENTRE</strong></p>
                    <p class="bank-account">Account No: <strong>0340204001</strong></p>
                    <p>Bank: <strong>DTB - Diamond Trust Bank</strong></p>
                </div>
            </div>
            
            <div style="background: #fef3c7; padding: 15px; border-radius: 8px; margin-top: 20px; color: #92400e; font-size: 0.9rem;">
                <i class="fas fa-info-circle"></i> 
                <strong>Payment Instructions:</strong> Use the control numbers above to make payments. You can pay the full amount or a less amount (partial payment) through mobile money or a Wakala.
                
                <h4 style="margin-top: 15px; margin-bottom: 10px; font-weight: bold; color: #1e3a5f;">How to pay via Mobile Money (USSD):</h4>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <!-- M-PESA -->
                    <div style="background: white; padding: 10px; border-radius: 5px; border-left: 3px solid #00a859;">
                        <strong style="color: #00a859;">M-PESA</strong>
                        <ol style="margin-left: 15px; margin-top: 5px; font-size: 0.85rem; color: #64748b;">
                            <li>Dial *150*00#</li>
                            <li>Select 4 (Pay by M-PESA)</li>
                            <li>Select 4 (Enter Business Number)</li>
                            <li>Enter Business No: <strong>888999</strong></li>
                            <li>Enter Control Number as Reference</li>
                            <li>Enter Amount (Full or Partial)</li>
                            <li>Enter PIN to confirm</li>
                        </ol>
                    </div>

                    <!-- TIGO PESA / MIXX BY YASS -->
                    <div style="background: white; padding: 10px; border-radius: 5px; border-left: 3px solid #00529b;">
                        <strong style="color: #00529b;">TIGO PESA (MIXX BY YASS)</strong>
                        <ol style="margin-left: 15px; margin-top: 5px; font-size: 0.85rem; color: #64748b;">
                            <li>Dial *150*01#</li>
                            <li>Select 4 (Pay Bill)</li>
                            <li>Select 3 (Enter Business Number)</li>
                            <li>Enter Business No: <strong>888999</strong></li>
                            <li>Enter Control Number as Reference</li>
                            <li>Enter Amount (Full or Partial)</li>
                            <li>Enter PIN to confirm</li>
                        </ol>
                    </div>

                    <!-- AIRTEL MONEY -->
                    <div style="background: white; padding: 10px; border-radius: 5px; border-left: 3px solid #e31837;">
                        <strong style="color: #e31837;">AIRTEL MONEY</strong>
                        <ol style="margin-left: 15px; margin-top: 5px; font-size: 0.85rem; color: #64748b;">
                            <li>Dial *150*60#</li>
                            <li>Select 5 (Make Payments)</li>
                            <li>Select 4 (Enter Business Number)</li>
                            <li>Enter Business No: <strong>888999</strong></li>
                            <li>Enter Control Number as Reference</li>
                            <li>Enter Amount (Full or Partial)</li>
                            <li>Enter PIN to confirm</li>
                        </ol>
                    </div>

                    <!-- HALO PESA -->
                    <div style="background: white; padding: 10px; border-radius: 5px; border-left: 3px solid #f26522;">
                        <strong style="color: #f26522;">HALO PESA</strong>
                        <ol style="margin-left: 15px; margin-top: 5px; font-size: 0.85rem; color: #64748b;">
                            <li>Dial *150*88#</li>
                            <li>Select 4 (Pay Bills)</li>
                            <li>Select 3 (Enter Business Number)</li>
                            <li>Enter Business No: <strong>888999</strong></li>
                            <li>Enter Control Number as Reference</li>
                            <li>Enter Amount (Full or Partial)</li>
                            <li>Enter PIN to confirm</li>
                        </ol>
                    </div>
                </div>
            </div>
            @else
            <div class="bank-details" style="background: #d1fae5; border-left-color: #059669;">
                <div class="bank-title"><i class="fas fa-check-circle"></i> Payment Confirmed</div>
                <div class="bank-info">
                    <p>Paid on: <strong>{{ $invoice->paid_at->format('d M Y') }}</strong></p>
                    <p>Payment Method: <strong>{{ $invoice->payment_method ?? 'Bank Transfer' }}</strong></p>
                    @if($invoice->control_number_fee)
                    <p>Fee Control Number Used: <strong>{{ $invoice->control_number_fee }}</strong></p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> Print
    </button>
</body>
</html>