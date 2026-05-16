@extends('college.layouts.app')

@section('content')
    <!-- Campus Hero Section -->
    <section class="page-hero" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/campus-hero.jpg') }}'); background-size: cover; background-position: center; padding: 100px 0; color: white; text-align: center;">
        <div class="container">
            <h1 style="font-size: 3.5rem; font-family: 'Montserrat', sans-serif;">Our Campus</h1>
            <p style="font-size: 1.2rem; max-width: 700px; margin: 20px auto;">Discover a vibrant environment designed for learning, innovation, and personal growth.</p>
        </div>
    </section>

    <!-- Campus Life Section -->
    <section style="padding: 80px 0;">
        <div class="container">
            <div class="about-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center;">
                <div>
                    <h2 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-bottom: 25px;">A Place to Thrive</h2>
                    <p style="line-height: 1.8; color: #475569; margin-bottom: 20px;">
                        The St. Daniel VTC campus is strategically located in Singida, providing a safe and conducive atmosphere for technical training. Our facilities are designed to mimic real-world work environments, giving students a head start in their careers.
                    </p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div style="padding: 20px; background: #eff6ff; border-radius: 12px;">
                            <i class="fas fa-wifi" style="color: #2563eb; font-size: 24px; margin-bottom: 10px;"></i>
                            <h4 style="margin: 0; color: #1e293b;">High-Speed Wi-Fi</h4>
                            <p style="font-size: 0.9rem; margin: 5px 0 0;">Campus-wide connectivity for research.</p>
                        </div>
                        <div style="padding: 20px; background: #fdf2f2; border-radius: 12px;">
                            <i class="fas fa-flask" style="color: #dc2626; font-size: 24px; margin-bottom: 10px;"></i>
                            <h4 style="margin: 0; color: #1e293b;">Modern Labs</h4>
                            <p style="font-size: 0.9rem; margin: 5px 0 0;">Fully equipped practical workshops.</p>
                        </div>
                    </div>
                </div>
                <div style="position: relative;">
                    <img src="{{ asset('storage/campus_library_modern_1776081418208.png') }}" alt="Campus Library" style="width: 100%; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                    <div style="position: absolute; bottom: -20px; right: -20px; background: #dc2626; color: white; padding: 20px; border-radius: 15px; box-shadow: 0 10px 30px rgba(220,38,38,0.3);">
                        <h3 style="margin: 0;">24/7</h3>
                        <p style="margin: 0; font-size: 0.8rem;">Safety & Security</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Facilities Overview -->
    <section style="padding: 80px 0; background-color: #f1f5f9;">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 50px;">
                <h2 class="section-title">Key Facilities</h2>
                <div class="title-underline" style="margin: 15px auto;"></div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div class="facility-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s;">
                    <div style="height: 200px; background: #e2e8f0; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-book-reader" style="font-size: 60px; color: #94a3b8;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <h4 style="color: #1e293b;">Resource Center</h4>
                        <p style="color: #64748b; font-size: 0.95rem;">Our library houses thousands of technical manuals, textbooks, and digital resources.</p>
                    </div>
                </div>
                <div class="facility-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s;">
                    <div style="height: 200px; background: #e2e8f0; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-desktop" style="font-size: 60px; color: #94a3b8;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <h4 style="color: #1e293b;">IT Laboratories</h4>
                        <p style="color: #64748b; font-size: 0.95rem;">State-of-the-art computer labs with the latest software for ICT and Engineering students.</p>
                    </div>
                </div>
                <div class="facility-card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s;">
                    <div style="height: 200px; background: #e2e8f0; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-tools" style="font-size: 60px; color: #94a3b8;"></i>
                    </div>
                    <div style="padding: 25px;">
                        <h4 style="color: #1e293b;">Technical Workshops</h4>
                        <p style="color: #64748b; font-size: 0.95rem;">Hands-on training facilities for mechanical, electrical, and civil engineering courses.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
