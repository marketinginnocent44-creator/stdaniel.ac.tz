<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GovernanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Policies
        \App\Models\Policy::create([
            'title' => 'Student Code of Conduct 2026',
            'category' => 'Academic',
            'status' => 'Active',
            'submitted_by' => 'Registrar Office',
            'description' => 'Comprehensive framework outlining behavioral expectations, academic integrity protocols, and disciplinary procedures for the 2026 academic year. Includes new sections on digital conduct and campus-wide ethics.',
            'last_updated_at' => now(),
        ]);
        \App\Models\Policy::create([
            'title' => 'Staff Recruitment Policy',
            'category' => 'Human Resources',
            'status' => 'Pending',
            'submitted_by' => 'HR Manager',
            'description' => 'Standardized procedures for institutional hiring, ensuring transparency, merit-based selection, and compliance with national labor laws. Focuses on technical expertise and vocational background requirements.',
            'last_updated_at' => now(),
        ]);

        // Governing Council Decisions
        \App\Models\GoverningCouncilDecision::create([
            'meeting_date' => '2026-03-15',
            'agenda_title' => 'Expansion of Workshop Facilities',
            'decision_summary' => 'The council approved the budget for the new mechanical workshop extension.',
            'status' => 'Approved',
        ]);
        \App\Models\GoverningCouncilDecision::create([
            'meeting_date' => '2026-04-10',
            'agenda_title' => 'New Vocational Courses Approval',
            'decision_summary' => 'Proposal for Solar Energy Installation course was reviewed.',
            'status' => 'Pending',
        ]);

        // Compliance Records
        \App\Models\ComplianceRecord::create([
            'title' => 'TCU Accreditation Renewal',
            'status' => 'Green',
            'deadline' => '2026-12-31',
            'category' => 'Accreditation',
        ]);
        \App\Models\ComplianceRecord::create([
            'title' => 'Annual Financial Audit',
            'status' => 'Yellow',
            'deadline' => '2026-06-30',
            'category' => 'Financial',
        ]);

        // Risks
        \App\Models\Risk::create([
            'title' => 'Cybersecurity Threat Level',
            'severity' => 'Medium',
            'impact_area' => 'IT Infrastructure',
            'status' => 'Active',
        ]);
        \App\Models\Risk::create([
            'title' => 'Delayed Government Funding',
            'severity' => 'High',
            'impact_area' => 'Operational Budget',
            'status' => 'Escalated',
        ]);

        // Performance Indicators
        \App\Models\PerformanceIndicator::create([
            'kpi_name' => 'Student Success Rate',
            'value' => '85%',
            'health_status' => 'Green',
            'category' => 'Academic',
        ]);
        \App\Models\PerformanceIndicator::create([
            'kpi_name' => 'Financial Health Indicator',
            'value' => 'Stable',
            'health_status' => 'Yellow',
            'category' => 'Finance',
        ]);

        // Executive Reports
        \App\Models\ExecutiveReport::create([
            'title' => 'Q1 Academic Performance Summary',
            'author' => 'Academic Dean',
            'summary' => 'This report summarizes the academic performance of students across all vocational courses for the first quarter of 2026.',
            'content' => 'Full report content goes here...',
        ]);
    }
}
