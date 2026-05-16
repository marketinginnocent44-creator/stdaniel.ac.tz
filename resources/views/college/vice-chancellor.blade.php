@extends('college.layouts.app')

@section('content')
    <!-- Vice Chancellor Hero Section -->
    <section style="padding: 100px 0; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; font-size: clamp(2.5rem, 5vw, 3.5rem); margin-bottom: 25px;">The Office of the Vice Chancellor</h1>
                <div style="width: 80px; height: 5px; background: #dc2626; margin: 0 auto 25px; border-radius: 5px;"></div>
                <p style="font-size: 1.25rem; opacity: 0.9; line-height: 1.6;">The operational leader driving academic excellence and institutional effectiveness at ST. DANIEL VOCATIONAL TRAINING CENTER.</p>
            </div>
        </div>
    </section>

    <!-- Operational Leadership Section -->
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 40px;">
                <!-- Role 1: Academic Oversight -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #2563eb;">
                    <div style="width: 60px; height: 60px; background: #eff6ff; color: #2563eb; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Academic Leadership</h3>
                    <p style="color: #64748b; line-height: 1.7;">The Vice Chancellor provides direct oversight of academic programs, curriculum development, and instructional quality, ensuring our vocational training meets the highest standards of excellence.</p>
                </div>

                <!-- Role 2: Institutional Management -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #2563eb;">
                    <div style="width: 60px; height: 60px; background: #eff6ff; color: #2563eb; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Operational Excellence</h3>
                    <p style="color: #64748b; line-height: 1.7;">Manages day-to-day operations, resource allocation, faculty appointments, and administrative functions to ensure smooth institutional performance and continuous improvement.</p>
                </div>

                <!-- Role 3: Faculty Development -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #2563eb;">
                    <div style="width: 60px; height: 60px; background: #eff6ff; color: #2563eb; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Faculty Empowerment</h3>
                    <p style="color: #64748b; line-height: 1.7;">Champions professional development for faculty and staff, fostering a culture of innovation, research, and continuous learning across all departments and programs.</p>
                </div>

                <!-- Role 4: Strategic Implementation -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #2563eb;">
                    <div style="width: 60px; height: 60px; background: #eff6ff; color: #2563eb; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Strategic Execution</h3>
                    <p style="color: #64748b; line-height: 1.7;">Translates the Chancellor's vision into actionable strategies, working closely with the College Board to implement long-term plans for growth and institutional sustainability.</p>
                </div>

                <!-- Role 5: Student Success -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #2563eb;">
                    <div style="width: 60px; height: 60px; background: #eff6ff; color: #2563eb; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Student Achievement</h3>
                    <p style="color: #64748b; line-height: 1.7;">Drives initiatives that enhance student learning outcomes, career readiness, and graduate success, ensuring our students achieve their full potential.</p>
                </div>

                <!-- Role 6: Quality Assurance -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #2563eb;">
                    <div style="width: 60px; height: 60px; background: #eff6ff; color: #2563eb; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Quality Standards</h3>
                    <p style="color: #64748b; line-height: 1.7;">Ensures compliance with NACTVET standards, oversees accreditation processes, and maintains rigorous quality assurance across all programs and services.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Message from the Office -->
    <section style="padding: 100px 0; background: white;">
        <div class="container" style="max-width: 900px;">
            <div style="background: linear-gradient(135deg, #1e3a5f, #1e40af); color: white; border-radius: 30px; padding: 60px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: #3b82f6; border-radius: 50%; filter: blur(100px); opacity: 0.4;"></div>
                <h2 style="font-size: 2.2rem; font-weight: 900; margin-bottom: 25px;">A Word from the Vice Chancellor</h2>
                <p style="font-size: 1.2rem; line-height: 1.8; opacity: 0.95; margin-bottom: 30px; font-style: italic;">
                    "At ST. DANIEL VOCATIONAL TRAINING CENTER, we are committed to operational excellence and academic innovation. Our mission is to translate vision into reality — ensuring every student receives the practical skills, theoretical knowledge, and industry connections needed for success in today's rapidly evolving technical landscape."
                </p>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 50px; height: 2px; background: #3b82f6;"></div>
                    <span style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Office of the Vice Chancellor</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Initiatives -->
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin-bottom: 10px;">Strategic Priorities</h2>
                <p style="color: #64748b; font-size: 1.05rem;">Our focus areas for institutional excellence</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div style="background: white; padding: 35px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); border-left: 4px solid #3b82f6;">
                    <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 12px;">Innovation & Technology</h4>
                    <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">Integrating cutting-edge technology into vocational training to prepare students for Industry 4.0 challenges.</p>
                </div>
                <div style="background: white; padding: 35px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); border-left: 4px solid #3b82f6;">
                    <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 12px;">Industry Partnerships</h4>
                    <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">Building stronger connections with employers to create clear pathways from training to meaningful employment.</p>
                </div>
                <div style="background: white; padding: 35px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); border-left: 4px solid #3b82f6;">
                    <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 12px;">Teaching Excellence</h4>
                    <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">Investing in our educators through ongoing training and resources to deliver world-class instruction.</p>
                </div>
            </div>
        </div>
    </section>
@endsection