@extends('college.layouts.app')

@section('content')
    <section style="padding: 100px 0; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; font-size: clamp(2.5rem, 5vw, 3.5rem); margin-bottom: 25px;">Practical Workshop Center</h1>
                <div style="width: 80px; height: 5px; background: #dc2626; margin: 0 auto 25px; border-radius: 5px;"></div>
                <p style="font-size: 1.25rem; opacity: 0.9; line-height: 1.6;">Hands-on technical training with industry-standard equipment.</p>
            </div>
        </div>
    </section>
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div>
                    <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                        <div style="width: 100%; height: 300px; background: linear-gradient(135deg, #3b82f6, #1e40af); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                            <i class="fas fa-tools" style="font-size: 80px; color: rgba(255,255,255,0.2);"></i>
                        </div>
                        <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px;">Industrial Training</h3>
                        <p style="color: #64748b; line-height: 1.7;">Realistic hands-on experience with professional-grade tools and machinery used in today's technical industries.</p>
                    </div>
                </div>
                <div>
                    <h2 style="font-size: 2rem; font-weight: 900; color: #1e293b; margin-bottom: 25px;">Hands-On Excellence</h2>
                    <p style="color: #64748b; line-height: 1.8; margin-bottom: 25px;">The Practical Workshop Center bridges theory and practice, giving students confidence to excel in real-world technical environments.</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;">
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size: 2rem; color: #2563eb; margin-bottom: 10px;">15</div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 0.9rem;">Workshop Labs</div>
                        </div>
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size: 2rem; color: #2563eb; margin-bottom: 10px;">200+</div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 0.9rem;">Tools</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section style="padding: 80px 0; background: white;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin-bottom: 10px;">Workshop Labs</h2>
                <p style="color: #64748b; font-size: 1.05rem;">Specialized training for every technical discipline</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #1e3a5f, #2563eb); display: flex; align-items: center; justify-content: center;"><i class="fas fa-wrench" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;"><h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Mechanical Workshop</h3><p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">Lathes, milling machines, welding stations, and precision tools.</p></div>
                </div>
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #0f172a, #1e40af); display: flex; align-items: center; justify-content: center;"><i class="fas fa-microchip" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;"><h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Electronics Lab</h3><p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">Soldering stations, oscilloscopes, and circuit design tools.</p></div>
                </div>
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #1e3a5f, #2563eb); display: flex; align-items: center; justify-content: center;"><i class="fas fa-cogs" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;"><h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Auto Mechanics</h3><p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">Vehicle diagnostics, engine repair, and automotive maintenance systems.</p></div>
                </div>
            </div>
        </div>
    </section>
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin-bottom: 10px;">Safety & Standards</h2>
                <p style="color: #64748b; font-size: 1.05rem;">Rigorous protocols ensure safe and productive training</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 15px;">24/7</div>
                    <div style="font-weight: 700; color: #1e293b;">Safety Monitoring</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 15px;">100%</div>
                    <div style="font-weight: 700; color: #1e293b;">Practical Hours</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 15px;">Certified</div>
                    <div style="font-weight: 700; color: #1e293b;">Instructors</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 15px;">200+</div>
                    <div style="font-weight: 700; color: #1e293b;">Equipment</div>
                </div>
            </div>
        </div>
    </section>
@endsection">Soldering stations, oscilloscopes, and circuit design tools.</p></div>
                </div>
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #1e3a5f, #2563eb); display: flex; align-items: center; justify-content: center;"><i class="fas fa-cogs" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;"><h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Auto Mechanics</h3><p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;



