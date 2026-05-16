<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings['site_name'] ?? 'ST. DANIEL VOCATIONAL TRAINING CENTER' }} - {{ $settings['site_tagline'] ?? 'Shaping Future Leaders' }}</title>
    @if(!empty($settings['site_logo']))
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $settings['site_logo']) }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('storage/' . $settings['site_logo']) }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/' . $settings['site_logo']) }}">
    @else
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/college.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .top-banner {
            background: linear-gradient(135deg, {{ $settings['banner_bg_color'] ?? '#3b82f6' }} 0%, {{ $settings['banner_bg_color'] ?? '#3b82f6' }}dd 100%);
            color: {{ $settings['banner_text_color'] ?? '#ffffff' }};
            padding: 16px 0;
            text-align: center;
            position: relative;
            z-index: 1001;
            overflow: hidden;
            animation: slideDown 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .top-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: shimmer 3s infinite;
        }

        .top-banner::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            animation: floatBubbles 20s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes shimmer {
            0% {
                left: -100%;
            }
            50%, 100% {
                left: 100%;
            }
        }

        @keyframes floatBubbles {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-20px) scale(1.1);
            }
        }

        .top-banner .container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        .banner-text {
            font-size: 15px;
            font-weight: 600;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.02);
            }
        }

        .banner-link {
            background: rgba(255, 255, 255, 0.25);
            color: {{ $settings['banner_text_color'] ?? '#ffffff' }};
            padding: 8px 24px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border: 2px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .banner-link::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .banner-link:hover::before {
            width: 300px;
            height: 300px;
        }

        .banner-link:hover {
            background: rgba(255, 255, 255, 0.35);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .banner-close {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: {{ $settings['banner_text_color'] ?? '#ffffff' }};
            cursor: pointer;
            font-size: 18px;
            padding: 8px 10px;
            border-radius: 50%;
            opacity: 0.9;
            transition: all 0.3s ease;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
        }

        .banner-close:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-50%) rotate(90deg) scale(1.1);
        }

        .banner-hidden {
            display: none;
        }

        @media (max-width: 768px) {
            .banner-text {
                font-size: 13px;
            }
            .banner-close {
                right: 10px;
                width: 32px;
                height: 32px;
                font-size: 16px;
            }
            .top-banner {
                padding: 12px 0;
            }
        }

        /* News animations */
        @keyframes pulseNew {
            0%, 100% {
                box-shadow: 0 4px 6px rgba(0,0,0,0.1), 0 0 0 0 rgba(59, 130, 246, 0.4);
            }
            50% {
                box-shadow: 0 8px 12px rgba(0,0,0,0.15), 0 0 0 10px rgba(59, 130, 246, 0);
            }
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        @media (max-width: 768px) {
            .news-grid {
                grid-template-columns: 1fr !important;
            }
            
            /* Mobile-optimized Registration Section */
            .registration-container {
                flex-direction: column !important;
                gap: 30px !important;
            }
            
            .form-info {
                width: 100% !important;
                padding: 20px !important;
                margin-bottom: 0 !important;
            }
            
            .form-info h3 {
                font-size: 1.5rem !important;
            }
            
            .info-list {
                gap: 15px !important;
            }
            
            .info-item {
                flex-direction: row !important;
                gap: 12px !important;
                padding: 12px !important;
            }
            
            .info-item i {
                font-size: 1.5rem !important;
                min-width: 40px !important;
            }
            
            .info-item h4 {
                font-size: 1rem !important;
                margin-bottom: 4px !important;
            }
            
            .info-item p {
                font-size: 0.85rem !important;
            }
            
            .registration-form-wrapper {
                width: 100% !important;
                padding: 20px !important;
            }
            
            .registration-form {
                padding: 0 !important;
            }
            
            .form-row {
                flex-direction: column !important;
                gap: 15px !important;
            }
            
            .form-group {
                width: 100% !important;
                margin-bottom: 15px !important;
            }
            
            .form-group label {
                font-size: 0.95rem !important;
                margin-bottom: 6px !important;
            }
            
            .form-group input,
            .form-group select,
            .form-group textarea {
                font-size: 16px !important; /* Prevents zoom on iOS */
                padding: 12px !important;
                width: 100% !important;
            }
            
            .btn-submit {
                width: 100% !important;
                padding: 14px 20px !important;
                font-size: 1rem !important;
            }
            
            .registration-section {
                padding: 40px 0 !important;
            }
            
            .registration-section .container {
                padding: 0 15px !important;
            }
        }

        /* Category Icon Colors */
        .category-icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .category-icon-wrapper i {
            font-size: 32px;
            color: white;
        }

        /* All Categories - Unified Blue Theme */
        .category-engineering,
        .category-management,
        .category-science,
        .category-arts,
        .category-medical,
        .category-it,
        .category-computer-science,
        .category-commerce,
        .category-law,
        .category-education,
        .category-other,
        .category-icon-wrapper.category-engineering,
        .category-icon-wrapper.category-management,
        .category-icon-wrapper.category-science,
        .category-icon-wrapper.category-arts,
        .category-icon-wrapper.category-medical,
        .category-icon-wrapper.category-it,
        .category-icon-wrapper.category-computer-science,
        .category-icon-wrapper.category-commerce,
        .category-icon-wrapper.category-law,
        .category-icon-wrapper.category-education,
        .category-icon-wrapper.category-other {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .category-icon-wrapper:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        /* Course badges - Unified Blue Theme */
        .badge-engineering,
        .badge-management,
        .badge-science,
        .badge-arts,
        .badge-medical,
        .badge-it,
        .badge-computer-science,
        .badge-commerce,
        .badge-law,
        .badge-education,
        .badge-other {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }

        /* Course placeholder with category colors */
        .course-placeholder.category-engineering,
        .course-placeholder.category-management,
        .course-placeholder.category-science,
        .course-placeholder.category-arts,
        .course-placeholder.category-medical,
        .course-placeholder.category-it,
        .course-placeholder.category-computer-science,
        .course-placeholder.category-commerce,
        .course-placeholder.category-law,
        .course-placeholder.category-education,
        .course-placeholder.category-other {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .course-placeholder .placeholder-icon i {
            font-size: 80px;
            color: white;
            opacity: 0.4;
        }
        
        .nav-link.active {
            color: #dc2626;
            font-weight: 700;
        }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #dc2626;
        }

        /* Staff login button styling */
        .nav-link-staff {
            background: linear-gradient(135deg, #dc2626, #991b1b) !important;
            color: #fff !important;
            border-radius: 20px !important;
            padding: 6px 14px !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 8px rgba(220,38,38,0.3);
            transition: all 0.3s ease !important;
            margin-left: 4px;
        }
        .nav-link-staff:hover {
            background: linear-gradient(135deg, #991b1b, #7f1d1d) !important;
            box-shadow: 0 4px 16px rgba(220,38,38,0.45) !important;
            transform: translateY(-2px);
            color: #fff !important;
        }
        .nav-link-staff.active, .nav-link-staff.active::after {
            color: #fff !important;
            background: linear-gradient(135deg, #991b1b, #7f1d1d) !important;
        }
        .nav-link-staff::after { display: none !important; }

        /* Nav wrap for many items */
        .navbar .nav-menu {
            flex-wrap: wrap;
        }

        /* Dropdown Menu Styling */
        .nav-item-dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            min-width: 220px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 10px 0;
            display: none;
            z-index: 1000;
            animation: fadeInDown 0.3s ease;
            border-top: 3px solid #dc2626;
        }

        .nav-item-dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-item {
            display: block;
            padding: 12px 20px;
            color: #334155 !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .dropdown-item:hover {
            background-color: #f8fafc;
            color: #dc2626 !important;
            padding-left: 25px;
        }

        .dropdown-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            opacity: 0.7;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Dropdown for Mobile */
        @media (max-width: 991px) {
            .dropdown-menu {
                position: static;
                width: 100%;
                box-shadow: none;
                border: none;
                padding-left: 20px;
                display: none; /* Controlled by mobile menu logic */
                background: transparent;
            }
            .nav-item-dropdown.active .dropdown-menu {
                display: block;
            }
            .dropdown-item {
                color: #fff !important;
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Banner -->
    @if(($settings['banner_enabled'] ?? '1') == '1')
    <div class="top-banner" id="topBanner">
        <div class="container">
            <p class="banner-text">
                <i class="fas fa-bullhorn" style="margin-right: 8px;"></i>
                @if(($windowStatus ?? 'closed') == 'open')
                    {{ $settings['banner_text'] ?? 'Admissions Open! Apply Now' }}
                @else
                    Registration Window is Currently Closed
                @endif
            </p>
            @if(!empty($settings['banner_link']))
            <a href="{{ $settings['banner_link'] ?? route('student.auth') }}" class="banner-link">
                {{ $settings['banner_link_text'] ?? 'Learn More' }} <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
            </a>
            @endif
        </div>
        <button class="banner-close" onclick="closeBanner()" title="Close">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    <!-- Mega Header (Double Logos and Centered Title) -->
    <div style="width: 100%; position: relative; display: flex; justify-content: space-between; align-items: center; padding: 20px 3%; background-image: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.9)), url('{{ asset(!empty($settings['hero_image']) ? 'storage/' . $settings['hero_image'] : 'images/hero-background.jpg') }}'); background-size: cover; background-position: center; border-bottom: 4px solid #dc2626;">


        <div>
            @if(!empty($settings['site_logo']))
                <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo" style="height: 180px; width: auto; max-width: 350px; object-fit: contain;">
            @else
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 180px; width: auto; max-width: 350px; object-fit: contain;">
            @endif
        </div>
        <div style="flex: 1; display: flex; justify-content: center; padding: 0 20px;">
            <div style="display: inline-flex; flex-direction: column; align-items: stretch; font-family: 'Montserrat', sans-serif; color: #dc2626; text-transform: uppercase;">
                <div style="font-weight: 900; font-size: clamp(40px, 7vw, 100px); line-height: 1; text-align: center; margin: 0; letter-spacing: -1px;">
                    ST. DANIEL
                </div>
                <div style="font-weight: 700; font-size: clamp(10px, 1.8vw, 22px); line-height: 1; margin-top: 8px; display: flex; justify-content: space-between; width: 100%;">
                    @foreach(str_split('VOCATIONAL TRAINING CENTER') as $char)
                        <span>{!! $char === ' ' ? '&nbsp;&nbsp;' : $char !!}</span>
                    @endforeach
                </div>
                <div style="font-family: 'Poppins', sans-serif; font-weight: 600; font-size: clamp(14px, 1.5vw, 20px); line-height: 1; text-align: center; letter-spacing: 1px; margin-top: 12px; text-transform: none; font-style: italic; color: #334155; text-shadow: 0 1px 2px rgba(255,255,255,0.8);">
                    "Where Dreams Meet Excellence"
                </div>
            </div>
        </div>
        <div>
            <img src="{{ asset('images/nactvet_logo.png') }}" alt="NACTVET Logo" style="height: 180px; width: auto; max-width: 350px; object-fit: contain;">
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" style="position: sticky; top: 0; z-index: 1000;">
        <div class="container" style="position: relative; justify-content: flex-end;">
            <ul class="nav-menu">
                <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" style="position:relative;">Home</a></li>
                <li class="nav-item-dropdown">
                    <a href="#" class="nav-link {{ request()->is('about*') || request()->routeIs('facilities') ? 'active' : '' }}" style="position:relative;">
                        About <i class="fas fa-chevron-down" style="font-size: 10px; margin-left: 5px;"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('about.overview') }}" class="dropdown-item">
                            <i class="fas fa-info-circle"></i> Overview
                        </a>
                        <a href="{{ route('about.campus') }}" class="dropdown-item">
                            <i class="fas fa-university"></i> About Campus
                        </a>
                        <a href="{{ route('about.mission') }}" class="dropdown-item">
                            <i class="fas fa-bullseye"></i> Mission & Values
                        </a>
                        <a href="{{ route('about.history') }}" class="dropdown-item">
                            <i class="fas fa-history"></i> Institute History
                        </a>
                        <a href="{{ route('about.chancellor') }}" class="dropdown-item">
                            <i class="fas fa-user-tie"></i> The Chancellor
                        </a>
                        <a href="{{ route('facilities') }}" class="dropdown-item">
                            <i class="fas fa-building"></i> Facilities
                        </a>
                        <a href="{{ route('about.courses') }}" class="dropdown-item">
                            <i class="fas fa-graduation-cap"></i> Courses
                        </a>
                    </div>
                </li>
                <li class="nav-item-dropdown">
                    <a href="#" class="nav-link {{ request()->is('admission*') ? 'active' : '' }}" style="position:relative;">
                        Admission <i class="fas fa-chevron-down" style="font-size: 10px; margin-left: 5px;"></i>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('admission.apply') }}" class="dropdown-item">
                            <i class="fas {{ ($windowStatus ?? 'closed') == 'open' ? 'fa-paper-plane' : 'fa-lock' }}"></i> {{ ($windowStatus ?? 'closed') == 'open' ? 'Apply Now' : 'Intake Status' }}
                        </a>
                        <a href="{{ route('registration.print') }}" target="_blank" class="dropdown-item">
                            <i class="fas fa-download"></i> Download Form
                        </a>
                        <a href="{{ route('admission.how-to-apply') }}" class="dropdown-item">
                            <i class="fas fa-list-ol"></i> How to Apply
                        </a>
                        <a href="{{ route('admission.fees') }}" class="dropdown-item">
                            <i class="fas fa-hand-holding-usd"></i> Student Fees
                        </a>
                    </div>
                </li>
                <li><a href="{{ route('campus-service') }}" class="nav-link {{ request()->routeIs('campus-service') ? 'active' : '' }}" style="position:relative;">Campus Service</a></li>
                <li><a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" style="position:relative;">Student Dashboard</a></li>
                <li><a href="{{ route('staff.login') }}" class="nav-link-staff {{ request()->routeIs('staff.login') ? 'active' : '' }}">Staff Login</a></li>
            </ul>
            <div class="hamburger" style="position: absolute; right: 20px;">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <main class="page-content" style="position: relative; min-height: 80vh;">
        @if(!request()->routeIs('home'))
            <!-- Dynamic Logo Watermark Background -->
            <div style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 0; pointer-events: none; display: flex; justify-content: center; align-items: center; opacity: 0.15;">
                <img src="{{ asset(!empty($settings['site_logo']) ? 'storage/' . $settings['site_logo'] : 'images/logo.png') }}" alt="Background Watermark" style="width: 85%; max-width: 900px; height: auto; object-fit: contain;">
            </div>
        @endif
        <div style="position: relative; z-index: 1;">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>{{ $settings['site_name'] ?? 'ST. DANIEL VOCATIONAL TRAINING CENTER' }}</h3>
                    <p>{{ $settings['site_tagline'] ?? 'Committed to excellence in education, research, and community service.' }}</p>
                    <div class="social-links">
                        @if(!empty($settings['social_facebook']) && $settings['social_facebook'] != '#')
                            <a href="{{ $settings['social_facebook'] }}" target="_blank"><i class="fab fa-facebook"></i></a>
                        @endif
                        @if(!empty($settings['social_twitter']) && $settings['social_twitter'] != '#')
                            <a href="{{ $settings['social_twitter'] }}" target="_blank"><i class="fab fa-twitter"></i></a>
                        @endif
                        @if(!empty($settings['social_instagram']) && $settings['social_instagram'] != '#')
                            <a href="{{ $settings['social_instagram'] }}" target="_blank"><i class="fab fa-instagram"></i></a>
                        @endif
                        @if(!empty($settings['social_linkedin']) && $settings['social_linkedin'] != '#')
                            <a href="{{ $settings['social_linkedin'] }}" target="_blank"><i class="fab fa-linkedin"></i></a>
                        @endif
                        @if(!empty($settings['social_youtube']) && $settings['social_youtube'] != '#')
                            <a href="{{ $settings['social_youtube'] }}" target="_blank"><i class="fab fa-youtube"></i></a>
                        @endif
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('programs') }}">Academic Programs</a></li>
                        <li><a href="{{ route('facilities') }}">Facilities</a></li>
                        <li><a href="{{ route('student.dashboard') }}">Admissions</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Programs</h4>
                    <ul>
                        @foreach($coursesByCategory as $categoryName => $categoryCourses)
                            <li><a href="{{ route('programs') }}">{{ $categoryName }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Contact Info</h4>
                    <ul class="contact-info">
                        <li>
                            <i class="fas fa-id-badge"></i>
                            Reg. No: <strong>612697</strong>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            NHC, SOKONI SINGIDA
                        </li>
                        <li>
                            <i class="fas fa-mail-bulk"></i>
                            P.O. Box 236, Singida
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <a href="tel:+255659658676" style="color: inherit; text-decoration: none;">0659 658 676</a>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:stdanielvtc@gmail.com" style="color: inherit; text-decoration: none;">stdanielvtc@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'ST. DANIEL VOCATIONAL TRAINING CENTER' }}. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button id="scrollTop" class="scroll-top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="{{ asset('js/college.js') }}"></script>
    <script>
        // Course selection handler
        document.addEventListener('DOMContentLoaded', function() {
            const programSelect = document.querySelector('[data-course-select]');
            const courseIdInput = document.getElementById('course_id');
            const courseInfo = document.querySelector('.course-info');
            const courseDetails = document.getElementById('course-details');

            if (programSelect) {
                programSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const courseId = selectedOption.getAttribute('data-course-id');
                    const courseCode = selectedOption.getAttribute('data-course-code');
                    const duration = selectedOption.getAttribute('data-duration');

                    if (courseId) {
                        courseIdInput.value = courseId;
                        courseDetails.textContent = `Course Code: ${courseCode} | Duration: ${duration}`;
                        courseInfo.style.display = 'block';
                    } else {
                        courseIdInput.value = '';
                        courseInfo.style.display = 'none';
                    }
                });
            }
        });

        // Banner close functionality
        function closeBanner() {
            const banner = document.getElementById('topBanner');
            banner.style.animation = 'slideUp 0.3s ease';
            setTimeout(() => {
                banner.classList.add('banner-hidden');
                // Store in session/local storage to keep it closed
                localStorage.setItem('bannerClosed', 'true');
            }, 300);
        }

        // Check if banner was closed
        window.addEventListener('DOMContentLoaded', function() {
            if (localStorage.getItem('bannerClosed') === 'true') {
                const banner = document.getElementById('topBanner');
                if (banner) {
                    banner.classList.add('banner-hidden');
                }
            }
        });

        // Add slide up animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideUp {
                from {
                    transform: translateY(0);
                    opacity: 1;
                }
                to {
                    transform: translateY(-100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Hero Section - Parallax Effect
        const heroSection = document.querySelector('.hero-section');
        const heroOverlay = document.querySelector('.hero-overlay');
        
        if (heroSection && heroOverlay) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const heroHeight = heroSection.offsetHeight;
                
                if (scrolled < heroHeight) {
                    heroOverlay.style.transform = `translateY(${scrolled * 0.5}px)`;
                }
            });

            // Create floating particles
            const particlesContainer = document.createElement('div');
            particlesContainer.style.cssText = `
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: 1;
            `;
            heroSection.insertBefore(particlesContainer, heroSection.firstChild);

            // Create 20 particles
            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                const size = Math.random() * 60 + 20;
                const duration = Math.random() * 20 + 15;
                const delay = Math.random() * 5;
                const xPos = Math.random() * 100;
                
                particle.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    background: radial-gradient(circle, rgba(255, 255, 255, ${Math.random() * 0.3 + 0.1}) 0%, transparent 70%);
                    border-radius: 50%;
                    left: ${xPos}%;
                    top: ${Math.random() * 100}%;
                    animation: floatUpParticle ${duration}s linear ${delay}s infinite;
                    opacity: ${Math.random() * 0.5 + 0.3};
                `;
                particlesContainer.appendChild(particle);
            }

            // Add particle animation
            const particleStyle = document.createElement('style');
            particleStyle.textContent = `
                @keyframes floatUpParticle {
                    0% {
                        transform: translateY(0) translateX(0) rotate(0deg);
                        opacity: 0;
                    }
                    10% {
                        opacity: 1;
                    }
                    90% {
                        opacity: 1;
                    }
                    100% {
                        transform: translateY(-100vh) translateX(${Math.random() * 100 - 50}px) rotate(360deg);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(particleStyle);
        }
    </script>
    @yield('scripts')
</body>
</html>
