@extends('college.layouts.app')

@section('content')
    <!-- Fees Hero -->
    <section style="padding: 100px 0; background-color: #1e293b; color: white; text-align: center;">
        <div class="container">
            <h1 style="font-family: 'Montserrat', sans-serif; font-size: 3.5rem; margin-bottom: 20px;">Tuition & Fees</h1>
            <p style="font-size: 1.25rem; max-width: 800px; margin: 0 auto; opacity: 0.9;">Transparent and affordable investment in your future.</p>
        </div>
    </section>

    <!-- General Fee Info -->
    <section style="padding: 60px 0;">
        <div class="container">
            <div style="background: white; border-radius: 20px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 60px;">
                <div style="display: flex; gap: 40px; align-items: center; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 300px;">
                        <h2 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-bottom: 20px;">Financial Commitment</h2>
                        <p style="color: #475569; line-height: 1.8; margin-bottom: 20px;">
                            At ST. DANIEL VOCATIONAL TRAINING CENTER, we believe quality education should be accessible. Our fee structure is designed to be affordable while ensuring we provide state-of-the-art training facilities and expert instruction.
                        </p>
                        <div style="display: flex; gap: 20px;">
                            <div style="text-align: center; padding: 15px; background: #f0fdf4; border-radius: 12px; flex: 1;">
                                <h3 style="color: #059669; margin: 0;">Scholarships</h3>
                                <p style="font-size: 0.85rem; color: #1e40af; margin: 5px 0 0;">Merit-based available</p>
                            </div>
                            <div style="text-align: center; padding: 15px; background: #eff6ff; border-radius: 12px; flex: 1;">
                                <h3 style="color: #2563eb; margin: 0;">Installments</h3>
                                <p style="font-size: 0.85rem; color: #1e40af; margin: 5px 0 0;">Flexible payment plans</p>
                            </div>
                        </div>
                    </div>
                    <div style="flex: 1; min-width: 300px;">
                        <div style="background: #f8fafc; padding: 30px; border-radius: 15px; border-left: 5px solid #dc2626;">
                            <h4 style="margin-top: 0; color: #1e293b;"><i class="fas fa-exclamation-circle" style="color: #dc2626; margin-right: 10px;"></i> Important Note</h4>
                            <p style="font-size: 0.95rem; color: #64748b; line-height: 1.6;">Fees are subject to change based on course duration and materials required. Always confirm the current fee structure with the finance office before making payments.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fee Tables -->
            <div class="section-header" style="text-align: center; margin-bottom: 40px;">
                <h2 style="font-family: 'Montserrat', sans-serif; color: #1e293b;">Fee Structure (Vocational Courses)</h2>
                <div class="title-underline" style="margin: 15px auto;"></div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 30px; margin-bottom: 60px;">
                <!-- Hairdressing & Beauty -->
                <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                    <div style="background: #dc2626; color: white; padding: 20px; text-align: center;">
                        <h3 style="margin: 0; font-family: 'Montserrat', sans-serif;">Ususi na Urembo</h3>
                        <p style="margin: 5px 0 0; opacity: 0.9;">Muda wa Masomo: Miezi 4</p>
                    </div>
                    <div style="padding: 25px;">
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #e2e8f0;">
                            <span>Jumla ya Ada (Total)</span>
                            <span style="font-weight: 700;">500,000/=</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #e2e8f0; color: #059669;">
                            <span>Awamu ya 1 (Initial Payment)</span>
                            <span style="font-weight: 700;">300,000/=</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; color: #2563eb;">
                            <span>Awamu ya 2 (Second Month)</span>
                            <span style="font-weight: 700;">200,000/=</span>
                        </div>
                        <div style="margin-top: 15px; padding: 12px; background: #f8fafc; border-radius: 8px; font-size: 0.85rem; color: #64748b; line-height: 1.5;">
                            <i class="fas fa-info-circle"></i> Awamu ya kwanza italipwa mara baada ya kupokelewa na kusajiliwa. Awamu ya pili italipwa mara baada ya mwezi mmoja kuisha.
                        </div>
                    </div>
                </div>

                <!-- Computer Course -->
                <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                    <div style="background: #1e293b; color: white; padding: 20px; text-align: center;">
                        <h3 style="margin: 0; font-family: 'Montserrat', sans-serif;">Computer Course</h3>
                        <p style="margin: 5px 0 0; opacity: 0.9;">Muda wa Masomo: Miezi 3</p>
                    </div>
                    <div style="padding: 25px;">
                        <div style="display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px dashed #e2e8f0;">
                            <span>Jumla ya Ada (Total)</span>
                            <span style="font-weight: 700;">150,000/=</span>
                        </div>
                        <div style="margin-top: 15px; padding: 12px; background: #fef2f2; border-radius: 8px; font-size: 0.85rem; color: #dc2626; font-weight: 600;">
                            <i class="fas fa-exclamation-triangle"></i> Ilipwe mara moja (Paid once in full).
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Mandatory Costs -->
            <div style="background: #f8fafc; border-radius: 15px; padding: 30px; margin-bottom: 60px; border: 1px solid #e2e8f0;">
                <h3 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-top: 0; margin-bottom: 20px;">Mahitaji Mengine (Other Requirements)</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div style="background: white; padding: 20px; border-radius: 12px; text-align: center; border-bottom: 3px solid #dc2626;">
                        <i class="fas fa-tshirt" style="font-size: 24px; color: #dc2626; margin-bottom: 10px;"></i>
                        <h4 style="margin: 0;">Sare ya Chuo</h4>
                        <p style="font-weight: 700; color: #1e293b; margin: 5px 0 0;">30,000/=</p>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 12px; text-align: center; border-bottom: 3px solid #2563eb;">
                        <i class="fas fa-pen-nib" style="font-size: 24px; color: #2563eb; margin-bottom: 10px;"></i>
                        <h4 style="margin: 0;">Stationary</h4>
                        <p style="font-weight: 700; color: #1e293b; margin: 5px 0 0;">20,000/=</p>
                    </div>
                    <div style="background: white; padding: 20px; border-radius: 12px; text-align: center; border-bottom: 3px solid #059669;">
                        <i class="fas fa-file-invoice" style="font-size: 24px; color: #059669; margin-bottom: 10px;"></i>
                        <h4 style="margin: 0;">Bei ya Fomu</h4>
                        <p style="font-weight: 700; color: #1e293b; margin: 5px 0 0;">10,000/=</p>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div style="margin-top: 60px;">
                <h3 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-bottom: 25px;">Payment Guidelines & Bank Details</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
                    <div style="padding: 30px; background: white; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px;">
                            <div style="width: 50px; height: 50px; background: #dc2626; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-university" style="color: white; font-size: 24px;"></i>
                            </div>
                            <div>
                                <h4 style="margin: 0;">DTB Bank Account</h4>
                                <p style="font-size: 0.85rem; color: #64748b; margin: 2px 0 0;">Official Payment Channel</p>
                            </div>
                        </div>
                        <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border-left: 4px solid #dc2626;">
                            <div style="margin-bottom: 15px;">
                                <span style="font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Account Name</span>
                                <p style="font-weight: 700; color: #1e293b; margin: 5px 0 0;">S.T DANIEL VOCATIONAL TRAINING CENTRE</p>
                            </div>
                            <div>
                                <span style="font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Account Number</span>
                                <p style="font-size: 1.5rem; font-weight: 800; color: #1e293b; margin: 5px 0 0;">0340204001</p>
                            </div>
                        </div>
                        <p style="font-size: 0.9rem; color: #ef4444; font-weight: 600; margin-top: 20px;">
                            <i class="fas fa-exclamation-circle"></i> EPUKA MATAPELI: Hatupokei pesa yoyote mkononi. Lipa benki, njo na stakabadhi ya malipo.
                        </p>
                    </div>

                    <div style="padding: 30px; display: flex; flex-direction: column; gap: 20px;">
                        <div style="display: flex; gap: 20px;">
                            <div style="width: 40px; height: 40px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-receipt" style="color: #64748b;"></i>
                            </div>
                            <p style="font-size: 0.95rem; color: #475569; margin: 0; line-height: 1.6;">Malipo yote yalipwe kupitia DTB Bank na stakabadhi iwasilishwe chuoni kwa ajili ya kupatiwa risiti rasmi.</p>
                        </div>
                        <div style="display: flex; gap: 20px;">
                            <div style="width: 40px; height: 40px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-tools" style="color: #64748b;"></i>
                            </div>
                            <p style="font-size: 0.95rem; color: #475569; margin: 0; line-height: 1.6;">Vifaa kwa ajili ya mazoezi binafsi vinapaswa kuandaliwa na mwanafunzi kulingana na mahitaji ya kozi.</p>
                        </div>
                        <div style="margin-top: 10px;">
                            <a href="{{ route('registration.print') }}" target="_blank" style="display: inline-flex; align-items: center; gap: 10px; background: #1e293b; color: white; padding: 12px 25px; border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: all 0.3s;" onmouseover="this.style.background='#334155'" onmouseout="this.style.background='#1e293b'">
                                <i class="fas fa-download"></i> Download Admission Form
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
