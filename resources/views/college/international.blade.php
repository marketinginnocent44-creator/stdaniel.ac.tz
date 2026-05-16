@extends('college.layouts.app')

@section('content')
<style>
    .intl-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 40%, #065f46 100%);
        padding: 80px 0 60px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .intl-hero::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse at top left, rgba(16,185,129,0.2) 0%, transparent 60%),
                    radial-gradient(ellipse at bottom right, rgba(37,99,235,0.2) 0%, transparent 60%);
    }
    .intl-hero .container { position: relative; z-index: 2; }
    .intl-hero h1 {
        font-size: clamp(2rem, 5vw, 3.2rem);
        font-weight: 900;
        margin-bottom: 14px;
        text-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }
    .intl-hero p {
        font-size: 1.1rem;
        opacity: 0.88;
        max-width: 600px;
        margin: 0 auto 30px;
    }
    .hero-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        justify-content: center;
    }
    .hero-badge {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 600;
        backdrop-filter: blur(4px);
    }

    .section-title { text-align: center; margin-bottom: 45px; }
    .section-title h2 { font-size: 2rem; font-weight: 800; color: #1e3a5f; margin-bottom: 10px; }
    .section-title p { color: #64748b; max-width: 560px; margin: 0 auto; }
    .section-title .title-line { width: 60px; height: 4px; background: linear-gradient(90deg, #059669, #2563eb); border-radius: 2px; margin: 15px auto 0; }

    /* Stats */
    .stats-bar {
        background: linear-gradient(135deg, #065f46, #047857);
        color: #fff;
        padding: 50px 0;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 30px;
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
        text-align: center;
    }
    .stat-item .num { font-size: 2.8rem; font-weight: 900; color: #6ee7b7; line-height: 1; }
    .stat-item .lbl { font-size: 0.92rem; opacity: 0.85; margin-top: 6px; }

    /* Why Section */
    .why-section { padding: 75px 0; background: #f8fafc; }
    .why-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 28px;
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .why-card {
        background: #fff;
        border-radius: 20px;
        padding: 32px 28px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        transition: all 0.35s cubic-bezier(0.34,1.56,0.64,1);
    }
    .why-card:hover { transform: translateY(-6px); box-shadow: 0 12px 36px rgba(5,150,105,0.15); border-color: rgba(5,150,105,0.25); }
    .why-card .why-icon {
        width: 60px; height: 60px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 26px;
        color: #fff;
        margin-bottom: 18px;
        background: linear-gradient(135deg, #059669, #047857);
    }
    .why-card h3 { font-size: 1.1rem; font-weight: 700; color: #1e3a5f; margin-bottom: 10px; }
    .why-card p { font-size: 0.93rem; color: #64748b; line-height: 1.7; margin: 0; }

    /* Admission Requirements */
    .requirements-section { padding: 75px 0; background: #fff; }
    .req-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
        align-items: start;
    }
    @media (max-width: 768px) { .req-grid { grid-template-columns: 1fr; } }
    .req-block {
        background: #f1f5f9;
        border-radius: 20px;
        padding: 35px;
        border: 1px solid #e2e8f0;
    }
    .req-block h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1e3a5f;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .req-block h3 i { color: #059669; }
    .req-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 12px; }
    .req-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 0.95rem;
        color: #334155;
        line-height: 1.5;
    }
    .req-list li i { color: #059669; margin-top: 3px; flex-shrink: 0; }

    /* Process Steps */
    .process-section { padding: 75px 0; background: #f8fafc; }
    .steps-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        flex-direction: column;
        gap: 0;
    }
    .step-item {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        position: relative;
    }
    .step-item::after {
        content: '';
        position: absolute;
        left: 22px;
        top: 56px;
        width: 2px;
        height: calc(100% - 30px);
        background: linear-gradient(to bottom, #059669, #2563eb);
    }
    .step-item:last-child::after { display: none; }
    .step-num {
        width: 46px; height: 46px;
        border-radius: 50%;
        background: linear-gradient(135deg, #059669, #047857);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 1.1rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(5,150,105,0.3);
        z-index: 1;
    }
    .step-content {
        background: #fff;
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 20px;
        flex: 1;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .step-content h4 { font-size: 1.05rem; font-weight: 700; color: #1e3a5f; margin-bottom: 6px; }
    .step-content p { font-size: 0.9rem; color: #64748b; margin: 0; line-height: 1.6; }

    /* CTA -->
    .cta-section {
        background: linear-gradient(135deg, #1e3a5f, #065f46);
        padding: 70px 20px;
        text-align: center;
        color: #fff;
    }
    .cta-section h2 { font-size: 2rem; font-weight: 900; margin-bottom: 14px; }
    .cta-section p { opacity: 0.88; margin-bottom: 30px; font-size: 1.05rem; }
    .cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        color: #1e3a5f;
        padding: 15px 36px;
        border-radius: 32px;
        font-weight: 800;
        font-size: 1rem;
        text-decoration: none;
        box-shadow: 0 6px 24px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
        margin: 0 8px;
    }
    .cta-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 32px rgba(0,0,0,0.3); color: #1e3a5f; text-decoration: none; }
    .cta-btn-outline {
        background: transparent;
        color: #fff;
        border: 2px solid rgba(255,255,255,0.5);
    }
    .cta-btn-outline:hover { background: rgba(255,255,255,0.1); color: #fff; }
</style>

<!-- Hero -->
<div class="intl-hero">
    <div class="container">
        <h1><i class="fas fa-globe-africa" style="margin-right:14px;"></i>International Students</h1>
        <p>Welcome to St. Daniel Vocational Training Center — a gateway to quality vocational education in the heart of Tanzania.</p>
        <div class="hero-badges">
            <span class="hero-badge"><i class="fas fa-check-circle" style="margin-right:6px;"></i>NACTVET Accredited</span>
            <span class="hero-badge"><i class="fas fa-language" style="margin-right:6px;"></i>English Medium</span>
            <span class="hero-badge"><i class="fas fa-hand-holding-usd" style="margin-right:6px;"></i>Affordable Tuition</span>
            <span class="hero-badge"><i class="fas fa-home" style="margin-right:6px;"></i>On-Campus Accommodation</span>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="stats-bar">
    <div class="stats-grid">
        <div class="stat-item"><div class="num">10+</div><div class="lbl">Countries Represented</div></div>
        <div class="stat-item"><div class="num">15+</div><div class="lbl">Vocational Programs</div></div>
        <div class="stat-item"><div class="num">100%</div><div class="lbl">Practical-Based Training</div></div>
        <div class="stat-item"><div class="num">2</div><div class="lbl">Intakes per Year</div></div>
    </div>
</div>

<!-- Why Choose Us -->
<div class="why-section">
    <div class="section-title">
        <h2>Why Study at St. Daniel VTC?</h2>
        <p>We offer a world-class vocational education experience in a welcoming and diverse environment.</p>
        <div class="title-line"></div>
    </div>
    <div class="why-grid">
        <div class="why-card">
            <div class="why-icon"><i class="fas fa-award"></i></div>
            <h3>Recognised Qualifications</h3>
            <p>Our programs are accredited by NACTVET and recognised across East Africa, giving you credentials that open doors regionally.</p>
        </div>
        <div class="why-card">
            <div class="why-icon" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);"><i class="fas fa-tools"></i></div>
            <h3>Hands-On Learning</h3>
            <p>Our competency-based curriculum is built around real-world practice, equipping you with skills employers actually demand.</p>
        </div>
        <div class="why-card">
            <div class="why-icon" style="background:linear-gradient(135deg,#dc2626,#b91c1c);"><i class="fas fa-users"></i></div>
            <h3>Supportive Community</h3>
            <p>International students receive dedicated orientation, mentorship, and integration support throughout their studies.</p>
        </div>
        <div class="why-card">
            <div class="why-icon" style="background:linear-gradient(135deg,#7c3aed,#6d28d9);"><i class="fas fa-dollar-sign"></i></div>
            <h3>Affordable Cost of Living</h3>
            <p>Tanzania offers one of the most cost-effective study destinations in Africa — tuition and living costs are very accessible.</p>
        </div>
        <div class="why-card">
            <div class="why-icon" style="background:linear-gradient(135deg,#d97706,#b45309);"><i class="fas fa-sun"></i></div>
            <h3>Beautiful Location</h3>
            <p>Singida is a peaceful, safe, and culturally rich city in central Tanzania — an ideal environment to focus on your studies.</p>
        </div>
        <div class="why-card">
            <div class="why-icon" style="background:linear-gradient(135deg,#0d9488,#0f766e);"><i class="fas fa-plane"></i></div>
            <h3>Easy Visa Assistance</h3>
            <p>Our admissions team provides guidance and documentation support throughout the student visa application process.</p>
        </div>
    </div>
</div>

<!-- Requirements -->
<div class="requirements-section">
    <div class="section-title">
        <h2>Admission Requirements</h2>
        <p>What you need to apply as an international student</p>
        <div class="title-line"></div>
    </div>
    <div class="req-grid">
        <div class="req-block">
            <h3><i class="fas fa-file-alt"></i> Academic Requirements</h3>
            <ul class="req-list">
                <li><i class="fas fa-check-circle"></i> Ordinary Level (O-Level) Certificate or equivalent secondary school leaving qualification</li>
                <li><i class="fas fa-check-circle"></i> Certified translated copies of certificates (if not in English or Swahili)</li>
                <li><i class="fas fa-check-circle"></i> Official academic transcripts from your home institution</li>
                <li><i class="fas fa-check-circle"></i> Proof of English proficiency (if applicable)</li>
            </ul>
        </div>
        <div class="req-block">
            <h3><i class="fas fa-passport"></i> Documentation Required</h3>
            <ul class="req-list">
                <li><i class="fas fa-check-circle"></i> Valid international passport (at least 18 months validity)</li>
                <li><i class="fas fa-check-circle"></i> Completed international student application form</li>
                <li><i class="fas fa-check-circle"></i> Passport-sized photographs (4 copies)</li>
                <li><i class="fas fa-check-circle"></i> Medical fitness certificate</li>
                <li><i class="fas fa-check-circle"></i> Proof of financial ability / sponsorship letter</li>
            </ul>
        </div>
    </div>
</div>

<!-- Application Process -->
<div class="process-section">
    <div class="section-title">
        <h2>Application Process</h2>
        <p>Four simple steps to becoming a St. Daniel international student</p>
        <div class="title-line"></div>
    </div>
    <div class="steps-container">
        <div class="step-item">
            <div class="step-num">1</div>
            <div class="step-content">
                <h4>Submit Your Application</h4>
                <p>Complete the online application form with your personal details, program of choice, and attach all required documents.</p>
            </div>
        </div>
        <div class="step-item">
            <div class="step-num">2</div>
            <div class="step-content">
                <h4>Receive Offer Letter</h4>
                <p>Our admissions team will review your application and send you a conditional or unconditional offer letter within 2–4 weeks.</p>
            </div>
        </div>
        <div class="step-item">
            <div class="step-num">3</div>
            <div class="step-content">
                <h4>Obtain Student Visa</h4>
                <p>Use your offer letter to apply for a Student Visa at the Tanzania Embassy or High Commission in your home country. Our team will support you.</p>
            </div>
        </div>
        <div class="step-item">
            <div class="step-num">4</div>
            <div class="step-content">
                <h4>Arrive &amp; Enroll</h4>
                <p>Report to the college, complete your registration, and attend the international student orientation before your classes begin.</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA -->
<div class="cta-section">
    <h2><i class="fas fa-globe" style="margin-right:12px;"></i>Ready to Join Us?</h2>
    <p>Take the first step toward a rewarding vocational career with St. Daniel VTC.</p>
    <a href="{{ route('register') }}" class="cta-btn">
        <i class="fas fa-file-alt"></i> Apply Now
    </a>
    <a href="{{ route('about') }}#contact" class="cta-btn cta-btn-outline">
        <i class="fas fa-envelope"></i> Contact Admissions
    </a>
</div>
@endsection
