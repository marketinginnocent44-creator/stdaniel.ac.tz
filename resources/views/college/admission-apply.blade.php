@extends('college.layouts.app')

@section('content')
    <!-- Apply Hero -->
    <section style="padding: 100px 0; background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ asset('images/apply-hero.jpg') }}'); background-size: cover; background-position: center; color: white; text-align: center;">
        <div class="container">
            <h1 style="font-family: 'Montserrat', sans-serif; font-size: 3.5rem; margin-bottom: 20px;">Start Your Application</h1>
            <p style="font-size: 1.25rem; max-width: 800px; margin: 0 auto; opacity: 0.9;">Take the first step towards a rewarding career. Join our diverse community of learners and innovators.</p>
        </div>
    </section>

    <!-- Application Options -->
    <section style="padding: 80px 0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 1000px; margin: 0 auto;">
                <!-- Online Application -->
                <div style="background: white; border-radius: 24px; padding: 50px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'">
                    <div style="width: 80px; height: 80px; background: #fee2e2; color: #dc2626; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                        <i class="fas fa-laptop-code" style="font-size: 36px;"></i>
                    </div>
                    <h2 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-bottom: 20px;">Online Application</h2>
                    <p style="color: #64748b; line-height: 1.7; margin-bottom: 30px;">The fastest way to apply. Use our student portal to create an account, fill out your details, and track your application status in real-time.</p>
                    <a href="{{ route('student.auth') }}" class="btn-primary" style="display: block; padding: 15px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 1.1rem;">Click Here to Apply Online <i class="fas fa-arrow-right" style="margin-left: 10px;"></i></a>
                </div>

                <!-- Manual Application -->
                <div style="background: white; border-radius: 24px; padding: 50px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'">
                    <div style="width: 80px; height: 80px; background: #dbeafe; color: #2563eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                        <i class="fas fa-file-download" style="font-size: 36px;"></i>
                    </div>
                    <h2 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-bottom: 20px;">Manual Application</h2>
                    <p style="color: #64748b; line-height: 1.7; margin-bottom: 30px;">Prefer paper? Download our official application form, fill it in, and submit it physically at our NHC, Sokoni Singida campus.</p>
                    <a href="{{ route('registration.print') }}" class="btn-primary" style="display: block; padding: 15px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 1.1rem; background: #1e293b;">Download Form <i class="fas fa-download" style="margin-left: 10px;"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Section -->
    <section style="padding: 60px 0; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
        <div class="container" style="text-align: center;">
            <h3 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-bottom: 30px;">Need Help with your Application?</h3>
            <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 10px; color: #475569;">
                    <i class="fas fa-phone-alt" style="color: #dc2626;"></i> <span>Call us: +255 659 658 676</span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; color: #475569;">
                    <i class="fas fa-envelope" style="color: #dc2626;"></i> <span>Email: inkmediavtc@gmail.com</span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; color: #475569;">
                    <i class="fas fa-comments" style="color: #dc2626;"></i> <a href="{{ route('admission.how-to-apply') }}" style="color: inherit; text-decoration: underline;">View Application Guide</a>
                </div>
            </div>
        </div>
    </section>
@endsection
