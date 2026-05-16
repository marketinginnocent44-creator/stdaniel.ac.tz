@extends('college.layouts.app')

@section('content')
    <section style="padding: 100px 0; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; font-size: clamp(2.5rem, 5vw, 3.5rem); margin-bottom: 25px;">Library Resource Center</h1>
                <div style="width: 80px; height: 5px; background: #dc2626; margin: 0 auto 25px; border-radius: 5px;"></div>
                <p style="font-size: 1.25rem; opacity: 0.9; line-height: 1.6;">Empowering minds through knowledge.</p>
            </div>
        </div>
    </section>
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div>
                    <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                        <div style="width: 100%; height: 300px; background: linear-gradient(135deg, #3b82f6, #1e40af); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                            <i class="fas fa-book-open" style="font-size: 80px; color: rgba(255,255,255,0.2);"></i>
                        </div>
                        <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px;">Our Collection</h3>
                        <p style="color: #64748b; line-height: 1.7;">10,000+ volumes of technical and academic resources.</p>
                    </div>
                </div>
                <div>
                    <h2 style="font-size: 2rem; font-weight: 900; color: #1e293b; margin-bottom: 25px;">Knowledge Hub</h2>
                    <p style="color: #64748b; line-height: 1.8; margin-bottom: 25px;">Comprehensive support for academic excellence and research.</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size: 2rem; color: #2563eb; margin-bottom: 10px;">10K+</div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 0.9rem;">Books</div>
                        </div>
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size: 2rem; color: #2563eb; margin-bottom: 10px;">150</div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 0.9rem;">Journals</div>
                        </div>
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size: 2rem; color: #2563eb; margin-bottom: 10px;">8h</div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 0.9rem;">Daily Access</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section style="padding: 80px 0; background: white;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin-bottom: 10px;">Library Facilities</h2>
                <p style="color: #64748b; font-size: 1.05rem;">Spaces for learning and research</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #1e3a5f, #2563eb); display: flex; align-items: center; justify-content: center;"><i class="fas fa-books" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;"><h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Main Reading Room</h3><p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">50+ seats with extensive collections.</p></div>
                </div>
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #0f172a, #1e40af); display: flex; align-items: center; justify-content: center;"><i class="fas fa-laptop" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;"><h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">E-Library Center</h3><p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">20 stations with online access.</p></div>
                </div>
            </div>
        </div>
    </section>
@endsection
