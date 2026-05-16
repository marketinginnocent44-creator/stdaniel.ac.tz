@extends('college.layouts.app')

@section('content')
    <!-- About Overview Section -->
    <section id="about-overview" class="about-section" style="padding-top: 40px;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Overview: ST. DANIEL VOCATIONAL TRAINING CENTER</h2>
                <div class="title-underline"></div>
            </div>
            <div class="about-grid">
                <div class="about-image">
                    @if(!empty($settings['about_image']))
                        <img src="{{ asset('storage/' . $settings['about_image']) }}" alt="{{ $settings['site_name'] ?? 'College' }} Campus" class="img-fluid">
                    @else
                        <img src="{{ asset('images/about-college.jpg') }}" alt="College Campus" class="img-fluid" onerror="this.src='https://placehold.co/800x600/3b82f6/ffffff?text=About+Overview'">
                    @endif
                    <div class="about-badge">
                        <span class="badge-text">Est. 2025</span>
                    </div>
                </div>
                <div class="about-content">
                    <h3>Empowering Through Skills and Innovation</h3>
                    <p>{{ $settings['about_description'] ?? 'ST. DANIEL VOCATIONAL TRAINING CENTER is dedicated to providing high-quality technical and vocational education. We bridge the gap between theoretical knowledge and practical application, ensuring our graduates are ready for the workforce.' }}</p>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <i class="fas fa-users"></i>
                            <h4>1,000+</h4>
                            <p>Students Impacted</p>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <h4>{{ number_format($settings['stat_faculty'] ?? 50) }}+</h4>
                            <p>Expert Instructors</p>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-certificate"></i>
                            <h4>100%</h4>
                            <p>Certified Programs</p>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-briefcase"></i>
                            <h4>{{ $settings['stat_placement'] ?? 95 }}%</h4>
                            <p>Job Readiness</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Welcome Section -->
    <section style="padding: 60px 0; background-color: #f8fafc;">
        <div class="container">
            <div style="text-align: center; max-width: 800px; margin: 0 auto;">
                <h2 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-bottom: 20px;">Welcome to St. Daniel VTC</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #475569;">
                    Located in the heart of Singida, St. Daniel Vocational Training Center is more than just a school. It's a community of learners, creators, and innovators. We offer a wide range of vocational courses designed to meet the demands of the modern economy.
                </p>
                <div style="margin-top: 30px;">
                    <a href="{{ route('about.campus') }}" class="btn-primary" style="padding: 12px 30px; border-radius: 30px; text-decoration: none; font-weight: 600; display: inline-block;">Explore Our Campus <i class="fas fa-arrow-right" style="margin-left: 8px;"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Institutional Details Section -->
    <section style="padding: 60px 0 80px;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Institutional Information</h2>
                <div class="title-underline"></div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px;">
                <!-- Registration Card -->
                <div class="info-card" style="background: white; border-radius: 16px; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 24px;">
                        <div style="width: 52px; height: 52px; background: #dc2626; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-id-card" style="color: white; font-size: 22px;"></i>
                        </div>
                        <h3 style="font-family: 'Montserrat', sans-serif; font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Registration</h3>
                    </div>
                    <div style="background: #f8fafc; padding: 15px; border-radius: 10px; border-left: 4px solid #dc2626;">
                        <span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">REGISTRATION NUMBER</span>
                        <p style="font-weight: 700; color: #1e293b; margin: 5px 0 0;">612697</p>
                    </div>
                </div>

                <!-- Location Card -->
                <div class="info-card" style="background: white; border-radius: 16px; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 24px;">
                        <div style="width: 52px; height: 52px; background: #2563eb; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-map-marker-alt" style="color: white; font-size: 22px;"></i>
                        </div>
                        <h3 style="font-family: 'Montserrat', sans-serif; font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Location</h3>
                    </div>
                    <div style="background: #f8fafc; padding: 15px; border-radius: 10px; border-left: 4px solid #2563eb;">
                        <span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">ADDRESS</span>
                        <p style="font-weight: 700; color: #1e293b; margin: 5px 0 0;">NHC, SOKONI SINGIDA</p>
                    </div>
                </div>

                <!-- Contact Card -->
                <div class="info-card" style="background: white; border-radius: 16px; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 24px;">
                        <div style="width: 52px; height: 52px; background: #059669; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-phone-alt" style="color: white; font-size: 22px;"></i>
                        </div>
                        <h3 style="font-family: 'Montserrat', sans-serif; font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Contact</h3>
                    </div>
                    <div style="background: #f8fafc; padding: 15px; border-radius: 10px; border-left: 4px solid #059669;">
                        <span style="font-size: 0.8rem; color: #64748b; font-weight: 600;">PHONE & EMAIL</span>
                        <p style="font-weight: 700; color: #1e293b; margin: 5px 0 0;">0659 658 676</p>
                        <p style="font-size: 0.9rem; color: #059669; margin-top: 2px;">stdanielvtc@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
