@extends('college.layouts.app')

@section('content')
    <!-- Mission Section Header -->
    <section style="padding: 80px 0 40px; background: white;">
        <div class="container">
            <div class="section-header" style="text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; color: #1e293b; font-size: 3rem;">Mission & Values</h1>
                <div class="title-underline" style="margin: 20px auto;"></div>
                <p style="color: #64748b; font-size: 1.2rem; max-width: 800px; margin: 0 auto;">Our foundation is built on excellence, integrity, and a commitment to shaping the future of vocational education.</p>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Cards -->
    <section style="padding: 40px 0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                <div style="background: linear-gradient(135deg, #1e3a8a, #1e40af); color: white; padding: 50px; border-radius: 24px; box-shadow: 0 20px 40px rgba(30,58,138,0.2);">
                    <i class="fas fa-eye" style="font-size: 40px; margin-bottom: 25px; opacity: 0.8;"></i>
                    <h2 style="font-family: 'Montserrat', sans-serif; margin-bottom: 20px;">Our Vision</h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; opacity: 0.9;">{{ $settings['vision'] }}</p>
                </div>
                <div style="background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; padding: 50px; border-radius: 24px; box-shadow: 0 20px 40px rgba(220,38,38,0.2);">
                    <i class="fas fa-bullseye" style="font-size: 40px; margin-bottom: 25px; opacity: 0.8;"></i>
                    <h2 style="font-family: 'Montserrat', sans-serif; margin-bottom: 20px;">Our Mission</h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; opacity: 0.9;">{{ $settings['mission'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section style="padding: 80px 0; background-color: #f8fafc;">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 60px;">
                <h2 style="font-family: 'Montserrat', sans-serif; color: #1e293b;">Our Core Values</h2>
                <div class="title-underline" style="margin: 15px auto;"></div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
                <div style="background: white; padding: 40px; border-radius: 20px; text-align: center; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.borderColor='#dc2626'">
                    <div style="width: 70px; height: 70px; background: #fee2e2; color: #dc2626; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-award" style="font-size: 30px;"></i>
                    </div>
                    <h4 style="color: #1e293b; margin-bottom: 15px;">Excellence</h4>
                    <p style="color: #64748b; font-size: 0.95rem;">We strive for the highest standards in everything we do, from teaching to student support.</p>
                </div>

                <div style="background: white; padding: 40px; border-radius: 20px; text-align: center; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.borderColor='#2563eb'">
                    <div style="width: 70px; height: 70px; background: #dbeafe; color: #2563eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-handshake" style="font-size: 30px;"></i>
                    </div>
                    <h4 style="color: #1e293b; margin-bottom: 15px;">Integrity</h4>
                    <p style="color: #64748b; font-size: 0.95rem;">We uphold honesty, transparency, and ethical conduct in all our institutional interactions.</p>
                </div>

                <div style="background: white; padding: 40px; border-radius: 20px; text-align: center; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.borderColor='#059669'">
                    <div style="width: 70px; height: 70px; background: #d1fae5; color: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-lightbulb" style="font-size: 30px;"></i>
                    </div>
                    <h4 style="color: #1e293b; margin-bottom: 15px;">Innovation</h4>
                    <p style="color: #64748b; font-size: 0.95rem;">We embrace new ideas and technology to enhance the learning and training experience.</p>
                </div>

                <div style="background: white; padding: 40px; border-radius: 20px; text-align: center; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.borderColor='#8b5cf6'">
                    <div style="width: 70px; height: 70px; background: #ede9fe; color: #8b5cf6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-users" style="font-size: 30px;"></i>
                    </div>
                    <h4 style="color: #1e293b; margin-bottom: 15px;">Inclusivity</h4>
                    <p style="color: #64748b; font-size: 0.95rem;">We foster an environment that respects diversity and provides equal opportunities for all.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
