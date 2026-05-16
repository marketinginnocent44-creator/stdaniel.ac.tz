@extends('college.layouts.app')

@section('content')
    <!-- About Section -->
    <section id="about" class="about-section" style="padding-top: 40px;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">{{ $settings['about_title'] ?? 'About ST. DANIEL VOCATIONAL TRAINING CENTER' }}</h2>
                <div class="title-underline"></div>
            </div>
            <div class="about-grid">
                <div class="about-image">
                    <!-- Image Dimension: 800x600px (About section - 4:3 ratio) -->
                    @if(!empty($settings['about_image']))
                        <img src="{{ asset('storage/' . $settings['about_image']) }}" alt="{{ $settings['site_name'] ?? 'College' }} Campus" class="img-fluid">
                    @else
                        <img src="{{ asset('images/about-college.jpg') }}" alt="College Campus" class="img-fluid" onerror="this.src='https://placehold.co/800x600/3b82f6/ffffff?text=About+College'">
                    @endif
                    <div class="about-badge">
                        <span class="badge-text">Est. {{ $settings['about_established_year'] ?? '1995' }}</span>
                    </div>
                </div>
                <div class="about-content">
                    <h3>{{ $settings['about_heading'] ?? 'Building Tomorrow\'s Leaders' }}</h3>
                    <p>{{ $settings['about_description'] ?? 'ST. DANIEL VOCATIONAL TRAINING CENTER has been at the forefront of quality education. We provide world-class education with state-of-the-art facilities and experienced faculty.' }}</p>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <i class="fas fa-users"></i>
                            <h4>{{ number_format($settings['stat_students'] ?? 10000) }}+</h4>
                            <p>Students</p>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <h4>{{ number_format($settings['stat_faculty'] ?? 500) }}+</h4>
                            <p>Faculty Members</p>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-trophy"></i>
                            <h4>{{ $settings['stat_placement'] ?? 95 }}%</h4>
                            <p>Placement Rate</p>
                        </div>
                        <div class="stat-item">
                            <i class="fas fa-globe"></i>
                            <h4>{{ $settings['stat_countries'] ?? 50 }}+</h4>
                            <p>Countries</p>
                        </div>
                    </div>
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
                <p class="section-subtitle">Official registration and contact details</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px;">
                
                <!-- Registration Card -->
                <div style="background: rgba(255,255,255,0.92); backdrop-filter: blur(12px); border-radius: 16px; padding: 32px; box-shadow: 0 8px 32px rgba(37, 99, 235, 0.12); border: 1px solid rgba(37, 99, 235, 0.15); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 16px 48px rgba(37,99,235,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(37,99,235,0.12)';">
                    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 24px;">
                        <div style="width: 52px; height: 52px; background: linear-gradient(135deg, #dc2626, #b91c1c); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-id-card" style="color: white; font-size: 22px;"></i>
                        </div>
                        <div>
                            <h3 style="font-family: 'Montserrat', sans-serif; font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Registration Details</h3>
                            <p style="color: #64748b; font-size: 0.85rem; margin: 0;">Official government record</p>
                        </div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        <div style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; background: #f8fafc; border-radius: 10px; border-left: 4px solid #dc2626;">
                            <i class="fas fa-certificate" style="color: #dc2626; width: 20px;"></i>
                            <div>
                                <span style="font-size: 0.78rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Registration Number</span>
                                <p style="font-weight: 700; color: #1e293b; margin: 2px 0 0; font-size: 1rem;">612697</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location Card -->
                <div style="background: rgba(255,255,255,0.92); backdrop-filter: blur(12px); border-radius: 16px; padding: 32px; box-shadow: 0 8px 32px rgba(37, 99, 235, 0.12); border: 1px solid rgba(37, 99, 235, 0.15); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 16px 48px rgba(37,99,235,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(37,99,235,0.12)';">
                    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 24px;">
                        <div style="width: 52px; height: 52px; background: linear-gradient(135deg, #2563eb, #1e40af); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-map-marked-alt" style="color: white; font-size: 22px;"></i>
                        </div>
                        <div>
                            <h3 style="font-family: 'Montserrat', sans-serif; font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Physical Location</h3>
                            <p style="color: #64748b; font-size: 0.85rem; margin: 0;">Where to find us</p>
                        </div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @php
                            $locationDetails = [
                                ['fas fa-map-marker-alt', 'Location', 'NHC, SOKONI SINGIDA'],
                            ];
                        @endphp
                        @foreach($locationDetails as $detail)
                        <div style="display: flex; align-items: flex-start; gap: 12px; padding: 10px 14px; background: #f8fafc; border-radius: 8px;">
                            <i class="{{ $detail[0] }}" style="color: #2563eb; width: 18px; margin-top: 3px; flex-shrink: 0;"></i>
                            <div>
                                <span style="font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">{{ $detail[1] }}</span>
                                <p style="font-weight: 600; color: #334155; margin: 1px 0 0; font-size: 0.9rem;">{{ $detail[2] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Contact Card -->
                <div style="background: rgba(255,255,255,0.92); backdrop-filter: blur(12px); border-radius: 16px; padding: 32px; box-shadow: 0 8px 32px rgba(37, 99, 235, 0.12); border: 1px solid rgba(37, 99, 235, 0.15); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 16px 48px rgba(37,99,235,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 32px rgba(37,99,235,0.12)';">
                    <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 24px;">
                        <div style="width: 52px; height: 52px; background: linear-gradient(135deg, #059669, #047857); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-address-book" style="color: white; font-size: 22px;"></i>
                        </div>
                        <div>
                            <h3 style="font-family: 'Montserrat', sans-serif; font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Contact Information</h3>
                            <p style="color: #64748b; font-size: 0.85rem; margin: 0;">Get in touch with us</p>
                        </div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        <a href="mailto:inkmediavtc@gmail.com" style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: #f0fdf4; border-radius: 10px; border-left: 4px solid #059669; text-decoration: none; transition: background 0.2s;" onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                            <i class="fas fa-envelope" style="color: #059669; font-size: 18px; width: 22px;"></i>
                            <div>
                                <span style="font-size: 0.78rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Email</span>
                                <p style="font-weight: 700; color: #059669; margin: 2px 0 0; font-size: 0.9rem;">inkmediavtc@gmail.com</p>
                            </div>
                        </a>
                        <a href="tel:+255659658676" style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: #eff6ff; border-radius: 10px; border-left: 4px solid #2563eb; text-decoration: none; transition: background 0.2s;" onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">
                            <i class="fas fa-phone-alt" style="color: #2563eb; font-size: 18px; width: 22px;"></i>
                            <div>
                                <span style="font-size: 0.78rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Phone</span>
                                <p style="font-weight: 700; color: #2563eb; margin: 2px 0 0; font-size: 0.9rem;">0659 658 676</p>
                            </div>
                        </a>
                        <div style="display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: #fff7ed; border-radius: 10px; border-left: 4px solid #ea580c;">
                            <i class="fas fa-mail-bulk" style="color: #ea580c; font-size: 18px; width: 22px;"></i>
                            <div>
                                <span style="font-size: 0.78rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">PO Box</span>
                                <p style="font-weight: 700; color: #ea580c; margin: 2px 0 0; font-size: 0.9rem;">P.O. Box 236, Singida</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Location Map Section -->
    <section style="padding: 0 0 80px;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Find Us</h2>
                <div class="title-underline"></div>
                <p class="section-subtitle">ST. DANIEL VOCATIONAL TRAINING CENTER — Singida CBD, Tanzania</p>
            </div>

            <div style="margin-top: 40px; border-radius: 20px; overflow: hidden; box-shadow: 0 12px 48px rgba(37, 99, 235, 0.18); border: 4px solid #dc2626; position: relative;">
                <!-- Map Header Bar -->
                <div style="background: linear-gradient(135deg, #dc2626, #b91c1c); padding: 14px 24px; display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-map-marker-alt" style="color: white; font-size: 20px;"></i>
                    <div>
                        <span style="color: white; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 1rem;">ST. DANIEL VOCATIONAL TRAINING CENTER</span>
                        <span style="color: rgba(255,255,255,0.8); font-size: 0.85rem; margin-left: 12px;">Sokoni St, Ipembe Road, Singida CBD — Plot 5,6,8&10 Block G</span>
                    </div>
                </div>

                <!-- Google Maps Embed -->
                <iframe
                    src="https://maps.google.com/maps?q=-4.817606,34.749126&t=&z=17&ie=UTF8&iwloc=&output=embed"
                    width="100%"
                    height="480"
                    style="border: 0; display: block;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="ST. DANIEL VOCATIONAL TRAINING CENTER Location">
                </iframe>

                <!-- Map Footer Bar -->
                <div style="background: #1e293b; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                        <span style="color: #94a3b8; font-size: 0.85rem;">
                            <i class="fas fa-compass" style="color: #dc2626; margin-right: 6px;"></i>
                            Singida Region, Tanzania | Postal Code: 43108
                        </span>
                    </div>
                    <a href="https://maps.google.com/maps?q=-4.817606,34.749126" target="_blank"
                       style="display: inline-flex; align-items: center; gap: 8px; background: #dc2626; color: white; padding: 9px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.85rem; transition: background 0.2s;"
                       onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                        <i class="fas fa-external-link-alt"></i> Open in Google Maps
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
