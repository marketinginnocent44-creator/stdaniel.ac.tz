<?php

namespace App\Http\Controllers;

use App\Models\ControlNumber;
use App\Models\InvoiceRequest;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BursarController extends Controller
{
    public function index()
    {
        $controlNumbers = ControlNumber::with(['staff', 'registration'])->latest()->paginate(20);
        return view('staff.bursar.payments', compact('controlNumbers'));
    }

    public function create()
    {
        return view('staff.bursar.create-control-number');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:tuition,activity,work,other',
            'amount' => 'required|numeric|min:0',
            'payee_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $controlNumber = ControlNumber::create([
            'number' => 'SDV-' . date('Y') . '-' . Str::upper(Str::random(6)),
            'type' => $request->type,
            'amount' => $request->amount,
            'payee_name' => $request->payee_name,
            'description' => $request->description,
            'status' => 'pending',
            'generated_by' => session('staff_id'),
            'academic_year' => date('Y'),
        ]);

        return redirect()->route('staff.bursar.index')->with('success', 'Control Number ' . $controlNumber->number . ' generated successfully');
    }

    public function invoiceRequests()
    {
        $pendingInvoices = InvoiceRequest::with(['registration.user', 'course'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);
            
        $approvedInvoices = InvoiceRequest::with(['registration.user', 'course'])
            ->where('status', 'approved')
            ->latest()
            ->paginate(20);
            
        $paidInvoices = InvoiceRequest::with(['registration.user', 'course'])
            ->where('status', 'paid')
            ->latest()
            ->paginate(20);
            
        return view('staff.bursar.invoice-requests', compact('pendingInvoices', 'approvedInvoices', 'paidInvoices'));
    }

    public function approveInvoice(Request $request, InvoiceRequest $invoice)
    {
        $academicYear = date('Y');
        
        // Ensure student has a well-organized student ID
        $registration = $invoice->registration;
        if (empty($registration->student_id)) {
            $studentId = 'STDVTC' . $academicYear . str_pad($registration->id, 4, '0', STR_PAD_LEFT);
            $registration->update(['student_id' => $studentId]);
        }
        
        // Generate two control numbers per student per year if not already assigned
        $feeControl = ControlNumber::firstOrCreate(
            [
                'academic_year' => $academicYear,
                'student_id' => $invoice->registration_id,
                'type' => 'tuition'
            ],
            [
                'number' => 'SDV-' . $academicYear . '-FEE-' . Str::upper(Str::random(5)),
                'amount' => $invoice->amount,
                'payee_name' => $invoice->registration->first_name . ' ' . $invoice->registration->last_name,
                'status' => 'pending',
                'generated_by' => session('staff_id') ?? 1,
            ]
        );
        
        $otherControl = ControlNumber::firstOrCreate(
            [
                'academic_year' => $academicYear,
                'student_id' => $invoice->registration_id,
                'type' => 'other'
            ],
            [
                'number' => 'SDV-' . $academicYear . '-OTH-' . Str::upper(Str::random(5)),
                'amount' => 0, // Default 0, updated when used
                'payee_name' => $invoice->registration->first_name . ' ' . $invoice->registration->last_name,
                'status' => 'pending',
                'generated_by' => session('staff_id') ?? 1,
            ]
        );
        
        $invoice->update([
            'status' => 'approved',
            'processed_at' => now(),
            'invoice_number' => 'INV-' . date('Ymd') . strtoupper(Str::random(4)),
            'control_number_fee' => $feeControl->number,
            'control_number_other' => $otherControl->number,
        ]);

        return redirect()->back()->with('success', 'Invoice approved. Student can now download and pay.');
    }

    public function rejectInvoice(Request $request, InvoiceRequest $invoice)
    {
        $invoice->update([
            'status' => 'rejected',
            'processed_at' => now(),
        ]);

        return redirect()->back()->with('error', 'Invoice rejected');
    }

    public function markAsPaid(Request $request, InvoiceRequest $invoice)
    {
        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $request->payment_method ?? 'bank',
        ]);
        
        // Update control number status to paid
        ControlNumber::where('number', $invoice->control_number_fee)
            ->orWhere('number', $invoice->control_number_other)
            ->update(['status' => 'paid']);

        return redirect()->back()->with('success', 'Payment marked as received');
    }
}
