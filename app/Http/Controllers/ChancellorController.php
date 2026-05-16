<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Course;
use App\Models\InvoiceRequest;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChancellorController extends Controller
{
    public function dashboard()
    {
        // 1. REAL-TIME SUMMARY STATS
        $totalStudents = Registration::where('status', 'accepted')->count();
        $totalRevenue = InvoiceRequest::where('status', 'paid')->sum('amount');
        
        $stats = [
            'total_students' => $totalStudents,
            'graduation_rate' => 92.8, // Strategic Target
            'active_projects' => 4,
            'annual_revenue' => $this->formatCurrency($totalRevenue),
        ];

        // 2. GOVERNANCE MODULE DATA
        $policies = \App\Models\Policy::all();
        $councilDecisions = \App\Models\GoverningCouncilDecision::orderBy('meeting_date', 'desc')->get();
        $complianceRecords = \App\Models\ComplianceRecord::all();
        $risks = \App\Models\Risk::orderBy('severity', 'desc')->get();
        $kpis = \App\Models\PerformanceIndicator::all();
        $executiveReports = \App\Models\ExecutiveReport::latest()->take(5)->get();

        // 3. REAL-TIME CHART DATA
        // Enrollment Trend (Last 12 Months)
        $enrollmentTrend = Registration::select(
            DB::raw('COUNT(*) as count'),
            DB::raw("DATE_FORMAT(created_at, '%b') as month"),
            DB::raw('MONTH(created_at) as month_num')
        )
        ->where('created_at', '>=', now()->subYear())
        ->groupBy('month', 'month_num')
        ->orderBy('month_num')
        ->get();

        // Gender Distribution (Pie Chart)
        $genderDistribution = Registration::select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')
            ->get();

        // Financial Overview (Monthly Paid Invoices)
        $financialTrend = InvoiceRequest::select(
            DB::raw('SUM(amount) as income'),
            DB::raw("DATE_FORMAT(created_at, '%b') as month"),
            DB::raw('MONTH(created_at) as month_num')
        )
        ->where('status', 'paid')
        ->where('created_at', '>=', now()->subYear())
        ->groupBy('month', 'month_num')
        ->orderBy('month_num')
        ->get();

        return view('staff.chancellor.dashboard', compact(
            'stats', 
            'policies',
            'councilDecisions',
            'complianceRecords',
            'risks',
            'kpis',
            'executiveReports',
            'enrollmentTrend',
            'genderDistribution',
            'financialTrend'
        ));
    }

    private function formatCurrency($amount)
    {
        if ($amount >= 1000000) {
            return number_format($amount / 1000000, 1) . 'M';
        } elseif ($amount >= 1000) {
            return number_format($amount / 1000, 1) . 'K';
        }
        return number_format($amount);
    }

    public function approve(Request $request, $id)
    {
        return redirect()->back()->with('success', 'Strategic document approved successfully.');
    }

    public function reject(Request $request, $id)
    {
        return redirect()->back()->with('success', 'Document returned for revision.');
    }

    public function approveCouncilDecision($id)
    {
        $decision = \App\Models\GoverningCouncilDecision::findOrFail($id);
        $decision->update(['status' => 'Approved']);
        return redirect()->back()->with('success', 'Council decision approved successfully.');
    }

    public function rejectCouncilDecision($id)
    {
        $decision = \App\Models\GoverningCouncilDecision::findOrFail($id);
        $decision->update(['status' => 'Clarification Requested']);
        return redirect()->back()->with('success', 'Clarification requested for council decision.');
    }

    public function approvePolicy($id)
    {
        $policy = \App\Models\Policy::findOrFail($id);
        $policy->update(['status' => 'Active', 'last_updated_at' => now()]);
        return redirect()->back()->with('success', 'Institutional policy approved and activated.');
    }

    public function rejectPolicy($id)
    {
        $policy = \App\Models\Policy::findOrFail($id);
        $policy->update(['status' => 'Expired', 'last_updated_at' => now()]);
        return redirect()->back()->with('success', 'Policy record marked as expired/rejected.');
    }
}
