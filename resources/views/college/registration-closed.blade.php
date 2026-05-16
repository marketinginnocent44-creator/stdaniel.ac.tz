@extends('college.layouts.app')

@section('title', 'Admission Window Closed - St. Daniel Vocational Training Center')

@section('content')
<div style="min-height: 60vh; display: flex; align-items: center; justify-content: center; padding: 80px 16px;">
    <div style="max-width: 650px; width: 100%; text-align: center;">
        <div style="width: 96px; height: 96px; background: #fffbeb; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 32px; border: 1px solid #fef3c7; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <i class="fas fa-lock" style="font-size: 2.25rem; color: #fbbf24;"></i>
        </div>
        
        <h1 style="font-size: clamp(2rem, 5vw, 3rem); font-weight: 900; color: #0f172a; margin-bottom: 24px; letter-spacing: -0.025em;">Registration Window Closed</h1>
        
        <p style="font-size: 1.125rem; color: #475569; margin-bottom: 40px; line-height: 1.625; font-weight: 500;">
            Thank you for your interest in St. Daniel Vocational Training Center. 
            The online application window for the current intake is currently closed. 
            
            @if(!empty($settings['next_registration_open_date']))
                <div style="display: inline-block; background: rgba(220, 38, 38, 0.1); color: #dc2626; padding: 12px 24px; border-radius: 16px; font-weight: 800; margin-bottom: 24px;">
                    <i class="fas fa-calendar-alt" style="margin-right: 8px;"></i> The window will open again on: {{ \Carbon\Carbon::parse($settings['next_registration_open_date'])->format('F d, Y') }}
                </div>
            @endif

            <br>
            Please check back later or contact our Admissions Office for more information on the next intake period.
        </p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 48px;">
            <div style="padding: 24px; background: #f8fafc; border-radius: 24px; border: 1px solid #f1f5f9; text-align: left;">
                <h3 style="font-weight: 900; color: #1e293b; text-transform: uppercase; font-size: 0.75rem; tracking: 0.1em; margin-bottom: 12px;">Contact Support</h3>
                <p style="font-size: 0.875rem; color: #64748b; font-weight: 700; margin-bottom: 4px;"><i class="fas fa-phone-alt" style="margin-right: 8px; color: #dc2626;"></i> {{ $settings['contact_phone'] ?? '+255 000 000 000' }}</p>
                <p style="font-size: 0.875rem; color: #64748b; font-weight: 700;"><i class="fas fa-envelope" style="margin-right: 8px; color: #dc2626;"></i> {{ $settings['contact_email'] ?? 'info@stdaniel.ac.tz' }}</p>
            </div>
            <div style="padding: 24px; background: #f8fafc; border-radius: 24px; border: 1px solid #f1f5f9; text-align: left;">
                <h3 style="font-weight: 900; color: #1e293b; text-transform: uppercase; font-size: 0.75rem; tracking: 0.1em; margin-bottom: 12px;">Visit Campus</h3>
                <p style="font-size: 0.875rem; color: #64748b; font-weight: 700; line-height: 1.4;">
                    {{ $settings['contact_address'] ?? 'P.O. Box 236, NHC Singida, Tanzania' }}
                </p>
            </div>
        </div>
        
        <a href="{{ route('home') }}" style="display: inline-flex; align-items: center; gap: 12px; background: #0f172a; color: white; padding: 16px 40px; border-radius: 16px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.875rem; text-decoration: none; transition: all 0.3s; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
            <i class="fas fa-arrow-left"></i> Return Home
        </a>
    </div>
</div>
@endsection
