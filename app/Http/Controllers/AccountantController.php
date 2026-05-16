<?php

namespace App\Http\Controllers;

use App\Models\InvoiceRequest;
use App\Models\Registration;
use App\Models\Course;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AccountantController extends Controller
{
    /**
     * Financial Dashboard
     */
    public function dashboard()
    {
        // Revenue Stats
        $stats = [
            'total_collected' => InvoiceRequest::where('status', 'paid')->sum('amount'),
            'today_revenue' => InvoiceRequest::where('status', 'paid')
                ->whereDate('paid_at', Carbon::today())
                ->sum('amount'),
            'pending_requests' => InvoiceRequest::where('status', 'pending')->count(),
            'unpaid_invoices' => InvoiceRequest::where('status', 'approved')->count(),
            'total_students' => Registration::whereIn('status', ['accepted', 'enrolled'])->count(),
            'total_registered' => Registration::count(),
        ];

        // Chart Data (Last 7 days revenue)
        $revenueData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $revenueData[] = [
                'date' => $date->format('M d'),
                'total' => InvoiceRequest::where('status', 'paid')
                    ->whereDate('paid_at', $date)
                    ->sum('amount')
            ];
        }

        $recentPayments = InvoiceRequest::with(['registration', 'course'])
            ->where('status', 'paid')
            ->latest('paid_at')
            ->limit(5)
            ->get();

        return view('staff.accountant.dashboard', compact('stats', 'revenueData', 'recentPayments'));
    }

    /**
     * Financial Ledger (All Transactions)
     */
    public function ledger(Request $request)
    {
        $query = InvoiceRequest::with(['registration', 'course']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('registration', function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('id', 'like', "%$search%");
            });
        }

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest()->paginate(15);

        return view('staff.accountant.ledger', compact('invoices'));
    }

    /**
     * Fee Management
     */
    public function fees()
    {
        $courses = Course::where('is_active', true)->orderBy('category_id')->get();
        return view('staff.accountant.fees', compact('courses'));
    }

    /**
     * Update Course Fees
     */
    public function updateFees(Request $request, Course $course)
    {
        $request->validate([
            'fee' => 'required|numeric|min:0',
            'uniform_fee' => 'required|numeric|min:0',
            'stationery_fee' => 'required|numeric|min:0',
            'form_fee' => 'required|numeric|min:0',
        ]);

        $course->update($request->only(['fee', 'uniform_fee', 'stationery_fee', 'form_fee']));

        return redirect()->back()->with('success', 'Fee structure for ' . $course->name . ' updated successfully.');
    }

    /**
     * Student Balance Sheet
     */
    public function students(Request $request)
    {
        $query = Registration::with(['course', 'invoices'])
            ->withSum(['invoices as total_paid' => function($q) {
                $q->where('status', 'paid');
            }], 'amount')
            ->whereIn('status', ['accepted', 'enrolled']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('id', 'like', "%$search%")
                  ->orWhere('student_id', 'like', "%$search%");
            });
        }

        $students = $query->paginate(15);

        return view('staff.accountant.students', compact('students'));
    }

    /**
     * Process Payment
     */
    public function markAsPaid(Request $request, InvoiceRequest $invoice)
    {
        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $request->payment_method ?? 'bank',
        ]);

        return redirect()->back()->with('success', 'Payment of ' . number_format($invoice->amount) . ' TZS recorded successfully.');
    }

    /**
     * Collect Payment From Student - Create Invoice & Mark as Paid
     */
    public function collectPaymentFromStudent(Request $request, Registration $student)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,bank,m-pesa,tigo-pesa',
            'payment_type' => 'required|string|max:50',
        ]);

        $academicYear = date('Y');

        // Generate invoice number
        $invoiceNumber = 'INV-' . date('Ymd') . strtoupper(Str::random(4));

        // Generate control number
        $feeControl = \App\Models\ControlNumber::firstOrCreate(
            [
                'academic_year' => $academicYear,
                'student_id' => $student->id,
                'type' => $validated['payment_type']
            ],
            [
                'number' => 'SDV-' . $academicYear . '-' . strtoupper(substr($validated['payment_type'], 0, 4)) . '-' . Str::upper(Str::random(5)),
                'amount' => $validated['amount'],
                'payee_name' => $student->first_name . ' ' . $student->last_name,
                'status' => 'pending',
                'generated_by' => session('staff_id') ?? 1,
            ]
        );

        InvoiceRequest::create([
            'registration_id' => $student->id,
            'course_id' => $student->course_id,
            'payment_type' => $validated['payment_type'],
            'type' => $validated['payment_type'],
            'description' => ucfirst(str_replace('_', ' ', $validated['payment_type'])) . ' - Collected from student account',
            'amount' => $validated['amount'],
            'status' => 'paid',
            'processed_at' => now(),
            'paid_at' => now(),
            'invoice_number' => $invoiceNumber,
            'payment_method' => $validated['payment_method'],
            'control_number_fee' => $feeControl->number,
        ]);

        return redirect()->back()->with('success', 'Payment of TZS ' . number_format($validated['amount']) . ' recorded successfully for ' . $student->first_name . ' ' . $student->last_name);
    }

    /**
     * Generate Receipt PDF
     */
    public function generateReceipt(InvoiceRequest $invoice)
    {
        if ($invoice->status !== 'paid') {
            return redirect()->back()->with('error', 'Receipts can only be generated for paid invoices.');
        }

        $invoice->load(['registration', 'course']);

        $pdf = Pdf::loadView('staff.accountant.receipt-pdf', compact('invoice'));

        return $pdf->download('Receipt_' . $invoice->invoice_number . '.pdf');
    }

    /**
     * Approve Invoice Request
     */
    public function approveInvoice(InvoiceRequest $invoice)
    {
        $academicYear = date('Y');

        // Ensure student has a well-organized student ID
        $registration = $invoice->registration;
        if (empty($registration->student_id)) {
            $studentId = 'STDVTC' . $academicYear . str_pad($registration->id, 4, '0', STR_PAD_LEFT);
            $registration->update(['student_id' => $studentId]);
        }

        // Generate two control numbers per student per year if not already assigned
        $feeControl = \App\Models\ControlNumber::firstOrCreate(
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

        $otherControl = \App\Models\ControlNumber::firstOrCreate(
            [
                'academic_year' => $academicYear,
                'student_id' => $invoice->registration_id,
                'type' => 'other'
            ],
            [
                'number' => 'SDV-' . $academicYear . '-OTH-' . Str::upper(Str::random(5)),
                'amount' => 0,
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

        return redirect()->back()->with('success', 'Invoice request approved.');
    }
}