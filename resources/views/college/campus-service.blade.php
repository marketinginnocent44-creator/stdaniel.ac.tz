@extends('college.layouts.app')

@section('content')
<style>
    .cs-hero {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 60%, #dc2626 100%);
        padding: 80px 0 60px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .cs-hero::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .cs-hero h1 {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 900;
        margin-bottom: 15px;
        text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    .cs-hero p {
        font-size: 1.2rem;
        max-width: 600px;
        margin: 0 auto;
        opacity: 0.9;
    }

    .services-section {
        padding: 80px 0;
        background: #f8fafc;
    }
    .section-title {
        text-align: center;
        margin-bottom: 50px;
    }
    .section-title h2 {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1e3a5f;
        margin-bottom: 10px;
    }
    .section-title p {
        color: #64748b;
        font-size: 1.05rem;
        max-width: 550px;
        margin: 0 auto;
    }
    .section-title .title-line {
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #2563eb, #dc2626);
        border-radius: 2px;
        margin: 15px auto 0;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .service-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        border: 1px solid rgba(37, 99, 235, 0.08);
    }
    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(37, 99, 235, 0.18);
        border-color: rgba(37, 99, 235, 0.2);
    }
    .service-card-header {
        padding: 30px 30px 20px;
        display: flex;
        align-items: center;
        gap: 18px;
    }
    .service-icon {
        width: 64px; height: 64px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        font-size: 28px;
        color: #fff;
    }
    .icon-blue  { background: linear-gradient(135deg, #2563eb, #1d4ed8); }
    .icon-red   { background: linear-gradient(135deg, #dc2626, #b91c1c); }
    .icon-green { background: linear-gradient(135deg, #16a34a, #15803d); }
    .icon-amber { background: linear-gradient(135deg, #d97706, #b45309); }
    .icon-violet{ background: linear-gradient(135deg, #7c3aed, #6d28d9); }
    .icon-teal  { background: linear-gradient(135deg, #0d9488, #0f766e); }

    .service-card-header h3 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e3a5f;
        margin: 0;
    }
    .service-card-body {
        padding: 0 30px 30px;
    }
    .service-card-body p {
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 16px;
        font-size: 0.97rem;
    }
    .service-features {
        list-style: none;
        padding: 0; margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .service-features li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.93rem;
        color: #334155;
    }
    .service-features li i {
        color: #16a34a;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    /* Quick Info Bar */
    .info-bar {
        background: linear-gradient(135deg, #1e3a5f, #1e40af);
        color: #fff;
        padding: 50px 0;
    }
    .info-bar-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
        text-align: center;
    }
    .info-stat {
        padding: 20px;
    }
    .info-stat .stat-num {
        font-size: 2.8rem;
        font-weight: 900;
        color: #fbbf24;
        line-height: 1;
        margin-bottom: 8px;
    }
    .info-stat .stat-label {
        font-size: 0.97rem;
        opacity: 0.85;
    }

    /* Contact Section */
    .contact-section {
        background: #fff;
        padding: 60px 0;
    }
    .contact-card {
        background: linear-gradient(135deg, #f0f7ff, #eff6ff);
        border: 2px solid #bfdbfe;
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        max-width: 700px;
        margin: 0 auto;
    }
    .contact-card h3 {
        font-size: 1.6rem;
        font-weight: 800;
        color: #1e3a5f;
        margin-bottom: 12px;
    }
    .contact-card p { color: #64748b; margin-bottom: 24px; }
    .contact-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        padding: 14px 32px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(37,99,235,0.35);
    }
    .contact-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(37,99,235,0.45);
        color: #fff;
        text-decoration: none;
    }
</style>

<!-- Hero -->
<div class="cs-hero">
    <div class="container">
        <h1><i class="fas fa-university" style="margin-right:14px;"></i>Campus Services</h1>
        <p>Everything you need for a comfortable, productive, and enriching student life at St. Daniel VTC.</p>
    </div>
</div>

<!-- Stats Bar -->
<div class="info-bar">
    <div class="info-bar-grid">
        <div class="info-stat">
            <div class="stat-num">6+</div>
            <div class="stat-label">Core Service Units</div>
        </div>
        <div class="info-stat">
            <div class="stat-num">24/7</div>
            <div class="stat-label">Security & Support</div>
        </div>
        <div class="info-stat">
            <div class="stat-num">100%</div>
            <div class="stat-label">Wi-Fi Campus Coverage</div>
        </div>
        <div class="info-stat">
            <div class="stat-num">3</div>
            <div class="stat-label">Transport Routes</div>
        </div>
    </div>
</div>

<!-- Services Grid -->
<div class="services-section">
    <div class="section-title">
        <h2>Our Campus Services</h2>
        <p>Supporting students at every step of their academic journey</p>
        <div class="title-line"></div>
    </div>
    <div class="services-grid">

        <!-- Library -->
        <div class="service-card">
            <div class="service-card-header">
                <div class="service-icon icon-blue"><i class="fas fa-book-open"></i></div>
                <h3>Library & Resource Center</h3>
            </div>
            <div class="service-card-body">
                <p>A fully-equipped library with an extensive collection of books, journals, and digital resources to support your academic and research needs.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check-circle"></i> Physical &amp; e-book collections</li>
                    <li><i class="fas fa-check-circle"></i> Quiet study rooms</li>
                    <li><i class="fas fa-check-circle"></i> Online journal access</li>
                    <li><i class="fas fa-check-circle"></i> Open Mon–Sat: 7am–9pm</li>
                </ul>
            </div>
        </div>

        <!-- ICT -->
        <div class="service-card">
            <div class="service-card-header">
                <div class="service-icon icon-violet"><i class="fas fa-laptop"></i></div>
                <h3>ICT & Computer Labs</h3>
            </div>
            <div class="service-card-body">
                <p>Modern computer labs with high-speed internet, licensed software, and technical support staff to enhance your digital skills and coursework.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check-circle"></i> High-speed fibre internet</li>
                    <li><i class="fas fa-check-circle"></i> Modern workstations</li>
                    <li><i class="fas fa-check-circle"></i> Campus-wide Wi-Fi</li>
                    <li><i class="fas fa-check-circle"></i> Technical support team</li>
                </ul>
            </div>
        </div>

        <!-- Health -->
        <div class="service-card">
            <div class="service-card-header">
                <div class="service-icon icon-red"><i class="fas fa-heartbeat"></i></div>
                <h3>Health &amp; Wellness Clinic</h3>
            </div>
            <div class="service-card-body">
                <p>Our on-campus clinic provides primary healthcare, counselling services, and wellness programs to keep students healthy and performing their best.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check-circle"></i> Registered nurse on duty</li>
                    <li><i class="fas fa-check-circle"></i> First aid &amp; emergency care</li>
                    <li><i class="fas fa-check-circle"></i> Mental health counselling</li>
                    <li><i class="fas fa-check-circle"></i> Referral services</li>
                </ul>
            </div>
        </div>

        <!-- Transport -->
        <div class="service-card">
            <div class="service-card-header">
                <div class="service-icon icon-amber"><i class="fas fa-bus"></i></div>
                <h3>Transport Services</h3>
            </div>
            <div class="service-card-body">
                <p>Reliable and safe transportation linking the college to main town areas, ensuring students can commute easily and on schedule.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check-circle"></i> Morning &amp; evening routes</li>
                    <li><i class="fas fa-check-circle"></i> Town centre connections</li>
                    <li><i class="fas fa-check-circle"></i> Affordable student fares</li>
                    <li><i class="fas fa-check-circle"></i> Field trip coordination</li>
                </ul>
            </div>
        </div>

        <!-- Accommodation -->
        <div class="service-card">
            <div class="service-card-header">
                <div class="service-icon icon-teal"><i class="fas fa-bed"></i></div>
                <h3>Student Accommodation</h3>
            </div>
            <div class="service-card-body">
                <p>Safe, comfortable, and affordable on-campus hostels providing a supportive residential environment for students from outside Singida.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check-circle"></i> Male &amp; female hostels</li>
                    <li><i class="fas fa-check-circle"></i> 24/7 security</li>
                    <li><i class="fas fa-check-circle"></i> Common areas &amp; recreation</li>
                    <li><i class="fas fa-check-circle"></i> Clean water &amp; sanitation</li>
                </ul>
            </div>
        </div>

        <!-- Cafeteria -->
        <div class="service-card">
            <div class="service-card-header">
                <div class="service-icon icon-green"><i class="fas fa-utensils"></i></div>
                <h3>Cafeteria &amp; Dining</h3>
            </div>
            <div class="service-card-body">
                <p>Our cafeteria serves nutritious, affordable meals throughout the day, catering to diverse dietary needs and providing a welcoming social space.</p>
                <ul class="service-features">
                    <li><i class="fas fa-check-circle"></i> Breakfast, lunch &amp; dinner</li>
                    <li><i class="fas fa-check-circle"></i> Vegetarian options available</li>
                    <li><i class="fas fa-check-circle"></i> Hygienic food preparation</li>
                    <li><i class="fas fa-check-circle"></i> Affordable meal plans</li>
                </ul>
            </div>
        </div>

    </div>
</div>

<!-- Contact CTA -->
<div class="contact-section">
    <div class="container">
        <div class="contact-card">
            <h3><i class="fas fa-headset" style="color:#2563eb; margin-right:10px;"></i>Need Help with a Service?</h3>
            <p>Our student affairs office is ready to assist you with any campus service queries or concerns.</p>
            <a href="{{ route('about') }}#contact" class="contact-btn">
                <i class="fas fa-envelope"></i> Contact Student Affairs
            </a>
        </div>
    </div>
</div>
@endsection
