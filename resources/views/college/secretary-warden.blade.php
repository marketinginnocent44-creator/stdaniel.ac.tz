@extends('college.layouts.app')

@section('content')
    <!-- Secretary Warden Hero Section -->
    <section style="padding: 100px 0; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; font-size: clamp(2.5rem, 5vw, 3.5rem); margin-bottom: 25px;">Secretary & Warden Office</h1>
                <div style="width: 80px; height: 5px; background: #dc2626; margin: 0 auto 25px; border-radius: 5px;"></div>
                <p style="font-size: 1.25rem; opacity: 0.9; line-height: 1.6;">Managing admissions, student affairs, hostel administration, and institutional records with efficiency and care.</p>
            </div>
        </div>
    </section>

    <!-- Main Responsibilities -->
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 40px;">
                <!-- Role 1: Admissions Management -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Admissions Coordination</h3>
                    <p style="color: #64748b; line-height: 1.7;">Oversees the entire admission process from application review to enrollment, ensuring a smooth and transparent experience for prospective students and their families.</p>
                </div>

                <!-- Role 2: Student Records -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Records Management</h3>
                    <p style="color: #64748b; line-height: 1.7;">Maintains comprehensive and secure student records, transcripts, and official documentation, ensuring accuracy and confidentiality at all times.</p>
                </div>

                <!-- Role 3: Hostel & Accommodation -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Hostel Administration</h3>
                    <p style="color: #64748b; line-height: 1.7;">As Warden, oversees student accommodation, enforces hostel policies, ensures student safety, and fosters a supportive living environment.</p>
                </div>

                <!-- Role 4: Student Discipline & Welfare -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Student Welfare</h3>
                    <p style="color: #64748b; line-height: 1.7;">Addresses student concerns, coordinates grievance redressal, and ensures student wellbeing through fair and compassionate administration.</p>
                </div>

                <!-- Role 5: Council & Committee Work -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Governance</h3>
                    <p style="color: #64748b; line-height: 1.7;">Secretarial support to the College Board, preparing agendas, maintaining minutes, and ensuring effective governance processes.</p>
                </div>

                <!-- Role 6: Office Operations -->
                <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 5px solid #dc2626;">
                    <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 25px;">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px; font-size: 1.3rem;">Administrative Services</h3>
                    <p style="color: #64748b; line-height: 1.7;">Coordinates office operations, manages correspondence, schedules meetings, and serves as the key liaison between administration and stakeholders.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Message from Secretary -->
    <section style="padding: 100px 0; background: white;">
        <div class="container" style="max-width: 900px;">
            <div style="background: linear-gradient(135deg, #991b1b, #7f1d1d); color: white; border-radius: 30px; padding: 60px; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: #dc2626; border-radius: 50%; filter: blur(100px); opacity: 0.4;"></div>
                <h2 style="font-size: 2.2rem; font-weight: 900; margin-bottom: 25px;">From the Secretary's Desk</h2>
                <p style="font-size: 1.2rem; line-height: 1.8; opacity: 0.95; margin-bottom: 30px; font-style: italic;">
                    "Our role is to serve as the backbone of ST. DANIEL VTC — ensuring that every administrative process runs smoothly, every student feels supported, and our institution's governance remains strong and effective. We are here to serve you."
                </p>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 50px; height: 2px; background: #dc2626;"></div>
                    <span style="font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Secretary & Warden Office</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Services -->
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin-bottom: 10px;">Our Services</h2>
                <p style="color: #64748b; font-size: 1.05rem;">How we support our college community</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px;">
                <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); text-align: center;">
                    <div style="width: 50px; height: 50px; background: #fef2f2; color: #dc2626; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 1.2rem;">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 8px; font-size: 1rem;">Application Processing</h4>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); text-align: center;">
                    <div style="width: 50px; height: 50px; background: #fef2f2; color: #dc2626; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 1.2rem;">
                        <i class="fas fa-passport"></i>
                    </div>
                    <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 8px; font-size: 1rem;">Transcript Services</h4>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); text-align: center;">
                    <div style="width: 50px; height: 50px; background: #fef2f2; color: #dc2626; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 1.2rem;">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 8px; font-size: 1rem;">Accommodation Management</h4>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); text-align: center;">
                    <div style="width: 50px; height: 50px; background: #fef2f2; color: #dc2626; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 1.2rem;">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h4 style="font-weight: 700; color: #1e293b; margin-bottom: 8px; font-size: 1rem;">Discipline & Conduct</h4>
                </div>
            </div>
        </div>
    </section>
@endsection