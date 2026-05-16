@extends('college.layouts.app')

@section('content')
    <!-- Chancellor Hero Section -->
    <section style="padding: 100px 0; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; font-size: clamp(2.5rem, 5vw, 3.5rem); margin-bottom: 25px;">The Office of the Chancellor</h1>
                <div style="width: 80px; height: 5px; background: #dc2626; margin: 0 auto 25px; border-radius: 5px;"></div>
                <p style="font-size: 1.25rem; opacity: 0.9; line-height: 1.6;">The highest official and symbolic head of ST. DANIEL VOCATIONAL TRAINING CENTER, providing visionary leadership and stewardship.</p>
            </div>
        </div>
    </section>

    <!-- Roles & Responsibilities Section -->
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 40px;">
                <!-- Role 1: Symbolic Leadership -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Symbolic Headship</h3>
                    <p style="color: #64748b; line-height: 1.7;">The Chancellor serves as the titular head of the college, representing the institution at the highest level and serving as a symbol of its continuity and academic excellence.</p>
                </div>

                <!-- Role 2: Conferring Awards -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Conferring Degrees & Diplomas</h3>
                    <p style="color: #64748b; line-height: 1.7;">The Chancellor presides over Convocation ceremonies, officially conferring certificates, diplomas, and awards to successful graduates of St. Daniel VTC.</p>
                </div>

                <!-- Role 3: Visionary Guidance -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-compass"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Strategic Guidance</h3>
                    <p style="color: #64748b; line-height: 1.7;">Provides high-level counsel and visionary advice to the College Board and Management, ensuring the institution remains true to its {{ $settings['mission'] ? 'mission (<em>' . Str::limit($settings['mission'], 50) . '</em>)' : 'mission' }} and {{ $settings['vision'] ? 'vision (<em>' . Str::limit($settings['vision'], 50) . '</em>)' : 'vision' }}.</p>
                </div>

                <!-- Role 4: Public Representation -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #1e293b;">
                    <div style="width: 60px; height: 60px; background: #f1f5f9; color: #1e293b; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Advocacy & Ambassadors</h3>
                    <p style="color: #64748b; line-height: 1.7;">Acts as a key ambassador for the college, building relationships with government bodies, industry leaders, and the international community to foster institutional growth.</p>
                </div>

                <!-- Role 5: Institutional Stewardship -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #1e293b;">
                    <div style="width: 60px; height: 60px; background: #f1f5f9; color: #1e293b; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Guardian of Values</h3>
                    <p style="color: #64748b; line-height: 1.7;">Upholds and protects the fundamental values, integrity, and academic standards of ST. DANIEL VTC, ensuring the college's reputation remains impeccable.</p>
                </div>

                <!-- Role 6: Community Engagement -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #1e293b;">
                    <div style="width: 60px; height: 60px; background: #f1f5f9; color: #1e293b; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Community Outreach</h3>
                    <p style="color: #64748b; line-height: 1.7;">Champions the college's engagement with the local Singida community, promoting vocational education as a tool for economic empowerment and social change.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Message from the Office -->
    <section style="padding: 100px 0; background: white;">
        <div class="container" style="max-width: 900px;">
            <div style="background: #0f172a; color: white; border-radius: 30px; padding: 60px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: #dc2626; border-radius: 50%; filter: blur(100px); opacity: 0.3;"></div>
                <h2 style="font-size: 2.2rem; font-weight: 900; margin-bottom: 25px;">A Message from the Chancellor's Office</h2>
                <p style="font-size: 1.2rem; line-height: 1.8; opacity: 0.9; margin-bottom: 30px; font-style: italic;">
                    "Our commitment is to ensure that ST. DANIEL VOCATIONAL TRAINING CENTER remains a pioneer in practical technology education. We are not just training workers; we are empowering entrepreneurs and leaders who will drive the industrial future of Tanzania."
                </p>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 50px; height: 2px; background: #dc2626;"></div>
                    <span style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">The Office of the Chancellor</span>
                </div>
            </div>
        </div>
    </section>
@endsection
