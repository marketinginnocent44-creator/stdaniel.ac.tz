<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Receipt - St. Daniel Vocational Training Center</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 40px;
            background-color: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0c4a6e;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .institution-name {
            font-size: 24px;
            font-weight: bold;
            color: #0c4a6e;
            text-transform: uppercase;
            margin: 0 0 5px 0;
        }
        .institution-tagline {
            font-size: 10px;
            letter-spacing: 2px;
            color: #64748b;
            text-transform: uppercase;
            margin: 0;
        }
        .receipt-title {
            background-color: #0c4a6e;
            color: white;
            padding: 10px 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 3px;
            display: inline-block;
            margin-top: 20px;
        }
        .info-grid {
            width: 100%;
            margin-bottom: 40px;
        }
        .info-cell {
            vertical-align: top;
            width: 50%;
        }
        .label {
            font-size: 9px;
            font-weight: bold;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        .ledger-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }
        .ledger-table th {
            background-color: #f8fafc;
            text-align: left;
            padding: 12px 15px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
        }
        .ledger-table td {
            padding: 15px;
            font-size: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .amount-highlight {
            background-color: #f0fdf4;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 40px;
        }
        .total-label {
            font-size: 10px;
            font-weight: bold;
            color: #15803d;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .total-value {
            font-size: 32px;
            font-weight: 900;
            color: #166534;
        }
        .total-currency {
            font-size: 14px;
            font-weight: bold;
        }
        .footer {
            margin-top: 60px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
        .signature-area {
            margin-top: 50px;
            width: 100%;
        }
        .signature-line {
            border-bottom: 1px solid #94a3b8;
            width: 200px;
            margin-top: 30px;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px;
            color: rgba(0, 0, 0, 0.03);
            font-weight: bold;
            z-index: -1;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="watermark">OFFICIAL RECEIPT</div>

    <div class="header">
        <h1 class="institution-name">St. Daniel Vocational Training Center</h1>
        <p class="institution-tagline">Excellence in Vocational Education & Skill Development</p>
        <div class="receipt-title">Payment Receipt</div>
    </div>

    <table class="info-grid">
        <tr>
            <td class="info-cell">
                <div class="label">Receipt Number</div>
                <div class="value">#{{ $invoice->invoice_number }}</div>
                <br>
                <div class="label">Payment Date</div>
                <div class="value">{{ $invoice->paid_at->format('F d, Y') }}</div>
                <br>
                <div class="label">Payment Method</div>
                <div class="value" style="text-transform: uppercase;">{{ $invoice->payment_method ?? 'BANK DEPOSIT' }}</div>
            </td>
            <td class="info-cell" style="text-align: right;">
                <div class="label">Student Name</div>
                <div class="value">{{ $invoice->registration->first_name }} {{ $invoice->registration->last_name }}</div>
                <br>
                <div class="label">Registry ID</div>
                <div class="value">ST-{{ str_pad($invoice->registration_id, 5, '0', STR_PAD_LEFT) }}</div>
                <br>
                <div class="label">Course Category</div>
                <div class="value">{{ $invoice->course->name ?? 'General Enrollment' }}</div>
            </td>
        </tr>
    </table>

    <table class="ledger-table">
        <thead>
            <tr>
                <th width="70%">Description of Service / Fee Item</th>
                <th width="30%" style="text-align: right;">Amount Charged</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div style="font-weight: bold;">{{ $invoice->payment_type }}</div>
                    <div style="font-size: 10px; color: #64748b; margin-top: 5px;">{{ $invoice->course->name ?? '' }} Vocational Program Intake</div>
                </td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($invoice->amount) }} TZS</td>
            </tr>
            <tr>
                <td style="text-align: right; font-weight: bold; color: #64748b;">Subtotal</td>
                <td style="text-align: right; font-weight: bold;">{{ number_format($invoice->amount) }} TZS</td>
            </tr>
        </tbody>
    </table>

    <div class="amount-highlight">
        <div class="total-label">Total Amount Received</div>
        <div class="total-value">{{ number_format($invoice->amount) }} <span class="total-currency">TZS</span></div>
    </div>

    <table style="width: 100%;">
        <tr>
            <td width="50%">
                <div class="label">System Verification ID</div>
                <div style="font-family: monospace; font-size: 10px; color: #64748b;">SHA-{{ hash('sha1', $invoice->id . $invoice->paid_at) }}</div>
            </td>
            <td width="50%" style="text-align: right;">
                <div class="signature-line" style="margin-left: auto;"></div>
                <div class="label" style="margin-top: 5px;">College Bursar Signature</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        This is an electronically generated official receipt. No physical signature required for verification.<br>
        St. Daniel Vocational Training Center • P.O. Box • Tanzania<br>
        Contact: Finance Department
    </div>
</body>
</html>
