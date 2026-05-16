@extends('college.layouts.app')

@section('content')
    <!-- History Hero Section -->
    <section style="padding: 100px 0; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; font-size: clamp(2.5rem, 5vw, 3.5rem); margin-bottom: 25px;">Our Glorious History</h1>
                <div style="width: 80px; height: 5px; background: #dc2626; margin: 0 auto 25px; border-radius: 5px;"></div>
                <p style="font-size: 1.25rem; opacity: 0.9; line-height: 1.6;">A journey of innovation and excellence that began with a vision to transform technical education in Singida. {{ $settings['vision'] ?? '' }}</p>
            </div>
        </div>
    </section>

    <!-- History Timeline Section -->
    <section style="padding: 100px 0; background: #f8fafc;">
        <div class="container">
            <div style="position: relative; max-width: 1000px; margin: 0 auto;">
                <!-- Vertical Line -->
                <div style="position: absolute; left: 50%; top: 0; bottom: 0; width: 4px; background: #e2e8f0; transform: translateX(-50%);"></div>

                <!-- Timeline Item 1: Foundation -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 80px; position: relative;">
                    <div style="width: 45%; text-align: right; padding-right: 40px;">
                        <h3 style="font-family: 'Montserrat', sans-serif; color: #dc2626; font-size: 1.8rem; margin-bottom: 10px;">The Foundation</h3>
                        <div style="font-weight: 800; color: #1e293b; font-size: 1.1rem; margin-bottom: 10px;">10 February 2025</div>
                        <p style="color: #475569; line-height: 1.7;">ST. DANIEL VOCATIONAL TRAINING CENTER was officially established with a mission to {{ $settings['mission'] ?? 'answer the technological and skilled needs of the modern workforce through practical training' }}.</p>
                    </div>
                    <div style="position: absolute; left: 50%; top: 0; width: 32px; height: 32px; background: #dc2626; border: 5px solid white; border-radius: 50%; transform: translateX(-50%); z-index: 2; box-shadow: 0 0 15px rgba(220,38,38,0.3);"></div>
                    <div style="width: 45%; padding-left: 40px;">
                        <div style="background: white; padding: 25px; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: inline-block;">
                            <i class="fas fa-flag" style="font-size: 40px; color: #dc2626;"></i>
                        </div>
                    </div>
                </div>

                <!-- Timeline Item 2: Core Values -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 80px; position: relative; flex-direction: row-reverse;">
                    <div style="width: 45%; text-align: left; padding-left: 40px;">
                        <h3 style="font-family: 'Montserrat', sans-serif; color: #1e293b; font-size: 1.8rem; margin-bottom: 10px;">Our Visionary Start</h3>
                        <p style="color: #475569; line-height: 1.7;">From day one, the institute focused on "{{ $settings['vision'] ?? 'Training youths latest technology practically to fit self-employment agenda' }}", ensuring every student graduates with both technical mastery and business acumen.</p>
                    </div>
                    <div style="position: absolute; left: 50%; top: 0; width: 32px; height: 32px; background: #1e293b; border: 5px solid white; border-radius: 50%; transform: translateX(-50%); z-index: 2; box-shadow: 0 0 15px rgba(30,41,59,0.2);"></div>
                    <div style="width: 45%; padding-right: 40px; text-align: right;">
                        <div style="background: white; padding: 25px; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: inline-block;">
                            <i class="fas fa-lightbulb" style="font-size: 40px; color: #1e293b;"></i>
                        </div>
                    </div>
                </div>

                <!-- Timeline Item 3: Future Ready -->
                <div style="display: flex; justify-content: space-between; align-items: center; position: relative;">
                    <div style="width: 45%; text-align: right; padding-right: 40px;">
                        <h3 style="font-family: 'Montserrat', sans-serif; color: #dc2626; font-size: 1.8rem; margin-bottom: 10px;">Present & Future</h3>
                        <p style="color: #475569; line-height: 1.7;">Located at NHC SOKONI SINGIDA, we continue to grow as a hub for innovation, equipping the next generation of technicians and entrepreneurs with world-class vocational standards.</p>
                    </div>
                    <div style="position: absolute; left: 50%; top: 0; width: 32px; height: 32px; background: #dc2626; border: 5px solid white; border-radius: 50%; transform: translateX(-50%); z-index: 2; box-shadow: 0 0 15px rgba(220,38,38,0.3);"></div>
                    <div style="width: 45%; padding-left: 40px;">
                        <div style="background: white; padding: 25px; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: inline-block;">
                            <i class="fas fa-rocket" style="font-size: 40px; color: #dc2626;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section style="padding: 80px 0; background: white; text-align: center;">
        <div class="container">
            <h2 style="font-family: 'Montserrat', sans-serif; font-size: 2.2rem; color: #1e293b; margin-bottom: 20px;">Be Part of Our Story</h2>
            <p style="color: #64748b; font-size: 1.1rem; max-width: 600px; margin: 0 auto 35px;">Join a community dedicated to practical excellence and professional growth.</p>
            <a href="{{ route('admission.apply') }}" style="background: {{ $windowStatus == 'open' ? '#dc2626' : '#64748b' }}; color: white; padding: 16px 40px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 1.1rem; display: inline-block; transition: all 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                {{ $windowStatus == 'open' ? 'Apply Today' : 'View Admission Status' }}
            </a>
        </div>
    </section>
@endsection
