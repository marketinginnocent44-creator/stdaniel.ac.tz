<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form - St. Daniel VTC</title>
    <style>
        @media print {
            .no-print { display: none; }
            body { padding: 0; margin: 0; font-size: 11pt; }
            .page-break { page-break-before: always; }
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.5;
            color: #000;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .header h1 { margin: 0; font-size: 18pt; text-transform: uppercase; }
        .header p { margin: 5px 0; font-size: 10pt; }
        
        .section-title {
            background: #eee;
            padding: 5px 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 20px;
            border: 1px solid #000;
        }
        
        .form-group {
            margin: 10px 0;
            display: flex;
            align-items: flex-end;
        }
        .form-label { min-width: 200px; }
        .form-dots {
            flex-grow: 1;
            border-bottom: 1px dotted #000;
            min-height: 1.2em;
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        
        .footer-note {
            margin-top: 30px;
            font-size: 9pt;
            font-style: italic;
            text-align: center;
        }

        .checkbox-group {
            display: flex;
            gap: 20px;
            margin-left: 20px;
        }

        .bank-box {
            border: 2px solid #000;
            padding: 15px;
            margin: 20px 0;
            background: #f9f9f9;
        }

        .modules-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            font-size: 9pt;
        }
    </style>
</head>
<body id="printableArea">
    <div class="no-print" style="position: fixed; top: 0; left: 0; width: 100%; background: #fff3cd; padding: 15px; text-align: center; border: 1px solid #ffeeba; box-shadow: 0 2px 10px rgba(0,0,0,0.1); z-index: 1000; display: flex; justify-content: center; align-items: center; gap: 20px;">
        <span style="font-weight: 600;">@if($registration) COMPLETED FORM PREVIEW @else BLANK FORM PREVIEW @endif</span>
        <button onclick="downloadAsPDF()" style="background: #dc2626; color: white; border: none; padding: 8px 20px; border-radius: 5px; cursor: pointer; font-weight: 700;">DOWNLOAD PDF</button>
        <button onclick="window.print()" style="background: #1e293b; color: white; border: none; padding: 8px 20px; border-radius: 5px; cursor: pointer; font-weight: 700;">PRINT MANUALLY</button>
    </div>

    <div style="height: 60px;" class="no-print"></div>

    <div class="header" style="display: flex; justify-content: space-between; align-items: center; text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; padding-bottom: 10px;">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 80px;">
        <div style="flex: 1;">
            <h1 style="margin: 0; font-size: 16pt;">ST. DANIEL VOCATIONAL TRAINING CENTER</h1>
            <p style="margin: 5px 0; font-size: 9pt;">NHC, SOKONI SINGIDA | Tel: 0659 658 676 | Email: inkmediavtc@gmail.com</p>
            <p style="margin: 5px 0; font-size: 9pt;"><strong>REGISTRATION NUMBER: 612697</strong></p>
        </div>
        <img src="{{ asset('images/nactvet_logo.png') }}" alt="NACTVET Logo" style="height: 80px;">
    </div>
    <h2 style="text-align: center; margin-top: 15px; text-transform: uppercase;">Taarifa Muhimu za Mwanachuo</h2>

    <!-- Section I -->
    <div class="section-title">I. Taarifa za mwanachuo (Student’s personal details)</div>
    
    <div class="form-group">
        <span class="form-label">Jina kamili (Fullname)</span>
        <span class="form-dots"><strong>{{ $registration ? ($registration->first_name . ' ' . $registration->last_name) : '' }}</strong></span>
    </div>

    <div class="grid-2">
        <div class="form-group">
            <span class="form-label">Jinsia (Gender)</span>
            <div class="checkbox-group">
                <span>[{{ ($registration && $registration->gender == 'male') ? 'X' : ' ' }}] Male</span>
                <span>[{{ ($registration && $registration->gender == 'female') ? 'X' : ' ' }}] Female</span>
            </div>
        </div>
        <div class="form-group">
            <span class="form-label">Dini (Religion)</span>
            <span class="form-dots"><strong>{{ $registration ? $registration->religion : '' }}</strong></span>
        </div>
    </div>

    <div class="form-group">
        <span class="form-label">Mwaka wa kuzaliwa (DOB)</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->date_of_birth : '' }}</strong></span>
    </div>

    <div class="form-group">
        <span class="form-label">Mahali alipozaliwa (Birthplace)</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->place_of_birth : '' }}</strong></span>
    </div>

    <div class="grid-2">
        <div class="form-group">
            <span class="form-label">Simu (Phone)</span>
            <span class="form-dots"><strong>{{ $registration ? $registration->phone : '' }}</strong></span>
        </div>
        <div class="form-group">
            <span class="form-label">Makazi (Residential Area)</span>
            <span class="form-dots"><strong>{{ $registration ? $registration->residential_area : '' }}</strong></span>
        </div>
    </div>

    <div class="form-group">
        <span class="form-label">Kiwango cha elimu kwa sasa</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->previous_education : '' }}</strong></span>
    </div>

    <div class="form-group">
        <span class="form-label">Anayekulipia Ada (Sponsor)</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->sponsor : '' }}</strong></span>
    </div>

    <div class="form-group">
        <span class="form-label">Tarehe ya kujiunga (Date)</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->joining_date : '' }}</strong></span>
    </div>

    <!-- Section II -->
    <div class="section-title">II. Taarifa za Mzazi/Mlezi (Parent’s/guardian’s details)</div>
    
    <div class="form-group">
        <span class="form-label">Jina kamili (Full name)</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->parent_name : '' }}</strong></span>
    </div>

    <div class="form-group">
        <span class="form-label">Mahali anapoishi</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->parent_residential_area : '' }}</strong></span>
    </div>

    <div class="form-group">
        <span class="form-label">Namba za simu</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->parent_phone : '' }}</strong></span>
    </div>

    <!-- Section III -->
    <div class="section-title">III. Taarifa za kiafya (States of applicant’s health)</div>
    <p>Je? Unatatizo lolote la kiafya la kudumu (Is there any persistence health matter?)</p>
    <div class="checkbox-group" style="margin-bottom: 10px;">
        <span>[{{ ($registration && $registration->health_persistence_matter) ? 'X' : ' ' }}] Ndiyo / Yes</span>
        <span>[{{ ($registration && !$registration->health_persistence_matter) ? 'X' : ' ' }}] Hapana / No</span>
    </div>
    <div class="form-group">
        <span class="form-label">Kama ndiyo eleza (If yes)</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->health_explanation : '' }}</strong></span>
    </div>

    <!-- Disability Section -->
    <p>Je? Una ulemavu wowote (Do you have any disability?)</p>
    <div class="checkbox-group" style="margin-bottom: 10px;">
        <span>[{{ ($registration && $registration->has_disability) ? 'X' : ' ' }}] Ndiyo / Yes</span>
        <span>[{{ ($registration && !$registration->has_disability) ? 'X' : ' ' }}] Hapana / No</span>
    </div>
    <div class="form-group">
        <span class="form-label">Kama ndiyo, ni upi? (If yes, specify)</span>
        <span class="form-dots"><strong>{{ $registration ? $registration->disability_type : '' }}</strong></span>
    </div>

    <!-- Section IV -->
    <div class="section-title">IV. Kwa matumizi ya ofisi tu (for official use only)</div>
    <p>Mwanafunzi aliyeandikishwa hapo juu amepokelewa rasmi na chuo tarehe: ...... / ...... / 20 ......</p>
    
    <div class="grid-2">
        <div class="form-group">
            <span class="form-label">Jina la mkuu wa chuo</span>
            <span class="form-dots"></span>
        </div>
        <div class="form-group">
            <span class="form-label">Saini (Signature)</span>
            <span class="form-dots"></span>
        </div>
    </div>
    <p>Mhuri wa chuo (Stamp): ________________________ Tarehe: ...... / ...... / 20 ......</p>

    <div class="page-break"></div>

    <div class="header">
        <h2>MCHANGANUO WA ADA NA MICHANGO</h2>
        <p>S.T DANIEL VOCATIONAL TRAINING CENTER</p>
    </div>

    <h3>1. USUSI NA UREMBO (Miezi 4)</h3>
    <table>
        <thead>
            <tr>
                <th>Maelezo</th>
                <th>Awamu ya 1</th>
                <th>Awamu ya 2</th>
                <th>JUMLA</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Ada ya Mafunzo</td>
                <td>300,000/=</td>
                <td>200,000/=</td>
                <td><strong>500,000/=</strong></td>
            </tr>
        </tbody>
    </table>
    <p><small>* Awamu ya kwanza italipwa mara baada ya kusajiliwa. Awamu ya pili baada ya mwezi mmoja kuisha.</small></p>

    <h3>2. COMPUTER COURSE (Miezi 3)</h3>
    <p><strong>Ada: 150,000/=</strong> (Ilipwe mara moja / Paid once)</p>

    <h3>3. MAHITAJI MENGINE (Mandatory)</h3>
    <ul>
        <li>Sare ya chuo: 30,000/=</li>
        <li>Stationary: 20,000/=</li>
        <li>Bei ya fomu: 10,000/=</li>
        <li>Vifaa kwa ajili ya mazoezi binafsi (Mwanafunzi ajiandae)</li>
    </ul>

    <div class="bank-box">
        <strong>MALIPO YA BENKI:</strong><br>
        Benki: <strong>DTB</strong><br>
        Jina la Akaunti: <strong>S.T DANIEL VOCATIONAL TRAINING CENTRE</strong><br>
        Namba ya Akaunti: <strong>0340204001</strong><br>
        <p style="color: red; font-weight: bold;">NB: HATUPOKEI PESA MKONONI. LIPABENKI, NJOO NA STAKABADHI YA MALIPO. "EPUKA MATAPELI"</p>
    </div>

    <div class="section-title">Programu na Muda (Short Course Modules)</div>
    <div class="modules-list">
        <div>1. Hair Dressing</div>
        <div>2. Intro to Beauty therapy</div>
        <div>3. Salon Management</div>
        <div>4. Health and Safety</div>
        <div>5. Life skills</div>
        <div>6. Client Consultation</div>
        <div>7. Entrepreneurship</div>
        <div>8. Screen printing</div>
        <div>9. Basic Printing Techniques</div>
        <div>10. Offset Printing</div>
        <div>11. DTF Printing</div>
        <div>12. UV DTF Printing</div>
        <div>13. Digital Printing</div>
        <div>14. Graphics for printing</div>
    </div>
    <p><strong>Muda:</strong> 8:00 AM – 2:00 PM (Mchana) au 3:00 PM – 6:30 PM (Alasiri)</p>

    <div class="page-break"></div>

    <div class="section-title">Sheria na Taratibu za Chuo</div>
    <p>Kila mwanafunzi anawajibika kutii sheria na taratibu zote za chuo:</p>
    <ol>
        <li>Ni marufuku kutumia lugha zisizofaa, matusi au dharau.</li>
        <li>Kila mwanafunzi anawajibika kuonesha heshima kwa watu wote.</li>
        <li>Nidhamu katika kuvaa na mwenendo wa mzima chuoni.</li>
        <li>Kushiriki katika ulevi, wizi, au upigaji ndani ya chuo ni makosa ya kufukuzwa.</li>
        <li>Mahusiano ya kimapenzi eneo la chuo hayaruhusiwi.</li>
        <li>Mzazi/Mlezi asihidwe kulipa ada na michango kwa wakati.</li>
    </ol>

    <div class="section-title">HATI YA UTHIBITISHO</div>
    <p><strong>(i) Mwanafunzi:</strong> Mimi <strong>{{ $registration ? ($registration->first_name . ' ' . $registration->last_name) : '.............................................................' }}</strong> nadhibitisha kuwa nimezisoma na kuzielewa kanuni zote na naahidi kuzifuata.</p>
    <p>Saini: ............................................ Tarehe: ...... / ...... / 20 ......</p>
    
    <p><strong>(ii) Mzazi/Mlezi:</strong> Mimi <strong>{{ $registration ? $registration->parent_name : '.............................................................' }}</strong> Mzazi/Mlezi wa mwanafunzi tajwa juu, nathibitisha kuwa nimezisoma na kuzielewa kanuni.</p>
    <p>Saini: ............................................ Tarehe: ...... / ...... / 20 ......</p>

    <div class="footer-note">
        "Ujuzi kwa maendeleo binafsi"
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadAsPDF() {
            const element = document.getElementById('printableArea');
            const opt = {
                margin:       10,
                filename:     'St-Daniel-Registration-{{ $registration ? $registration->first_name : "Form" }}.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // Hide the no-print div during capture
            const noPrintDivs = document.querySelectorAll('.no-print');
            noPrintDivs.forEach(div => div.style.display = 'none');

            html2pdf().set(opt).from(element).save().then(() => {
                // Restore the no-print divs
                noPrintDivs.forEach(div => div.style.display = 'flex');
            });
        }
    </script>
</body>
</html>
