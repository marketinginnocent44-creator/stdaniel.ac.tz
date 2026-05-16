@extends('college.layouts.app')

@section('content')
    <section style="padding: 100px 0; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto; text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; font-size: clamp(2.5rem, 5vw, 3.5rem); margin-bottom: 25px;">Examination Department</h1>
                <div style="width: 80px; height: 5px; background: #dc2626; margin: 0 auto 25px; border-radius: 5px;"></div>
                <p style="font-size: 1.25rem; opacity: 0.9; line-height: 1.6;">Upholding academic integrity and ensuring fair assessment standards.</p>
            </div>
        </div>
    </section>
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div>
                    <h2 style="font-size: 2rem; font-weight: 900; color: #1e293b; margin-bottom: 25px;">Assessment & Evaluation</h2>
                    <p style="color: #64748b; line-height: 1.8; margin-bottom: 25px;">The Examination Department administers all aspects of student assessment, from continuous evaluation to final examinations, ensuring fair and transparent grading processes across all programs.</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;">
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 10px;">500+</div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 0.9rem;">Exams Annually</div>
                        </div>
                        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                            <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 10px;">98%</div>
                            <div style="font-weight: 700; color: #1e293b; font-size: 0.9rem;">On-Time Results</div>
                        </div>
                    </div>
                </div>
                <div>
                    <div style="background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">
                        <div style="width: 100%; height: 300px; background: linear-gradient(135deg, #3b82f6, #1e40af); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                            <i class="fas fa-clipboard-check" style="font-size: 80px; color: rgba(255,255,255,0.2);"></i>
                        </div>
                        <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 15px;">Exam Integrity</h3>
                        <p style="color: #64748b; line-height: 1.7;">Rigorous security protocols and multiple exam formats ensure authentic assessment of student capabilities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section style="padding: 80px 0; background: white;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin-bottom: 10px;">Examination Services</h2>
                <p style="color: #64748b; font-size: 1.05rem;">Comprehensive assessment solutions</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #1e3a5f, #2563eb); display: flex; align-items: center; justify-content: center;"><i class="fas fa-file-signature" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;">
                        <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Continuous Assessment</h3>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px;">Quizzes, assignments, and projects throughout the semester.</p>
                        <div style="background: white; padding: 15px; border-radius: 10px; border-left: 4px solid #2563eb;">
                            <strong style="color: #1e293b; font-size: 0.85rem; text-transform: uppercase;">Requirements:</strong>
                            <ul style="margin: 5px 0 0; padding-left: 20px; color: #64748b; font-size: 0.85rem; line-height: 1.5;">
                                <li>Active student registration</li>
                                <li>Minimum 75% class attendance</li>
                                <li>Timely project submissions</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #0f172a, #1e40af); display: flex; align-items: center; justify-content: center;"><i class="fas fa-pen-fancy" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;">
                        <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Final Examinations</h3>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px;">Comprehensive semester-end written and practical exams.</p>
                        <div style="background: white; padding: 15px; border-radius: 10px; border-left: 4px solid #dc2626;">
                            <strong style="color: #1e293b; font-size: 0.85rem; text-transform: uppercase;">Requirements:</strong>
                            <ul style="margin: 5px 0 0; padding-left: 20px; color: #64748b; font-size: 0.85rem; line-height: 1.5;">
                                <li>Cleared tuition fee balance</li>
                                <li>Valid Examination Card</li>
                                <li>Completed continuous assessments</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #1e3a5f, #2563eb); display: flex; align-items: center; justify-content: center;"><i class="fas fa-clipboard-list" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;">
                        <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Supplementary Exams</h3>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px;">Second chance assessments for students who need additional attempts.</p>
                        <div style="background: white; padding: 15px; border-radius: 10px; border-left: 4px solid #f59e0b;">
                            <strong style="color: #1e293b; font-size: 0.85rem; text-transform: uppercase;">Requirements:</strong>
                            <ul style="margin: 5px 0 0; padding-left: 20px; color: #64748b; font-size: 0.85rem; line-height: 1.5;">
                                <li>Previous semester grade report</li>
                                <li>Supplementary fee receipt</li>
                                <li>Completed registration form</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0;">
                    <div style="height: 200px; background: linear-gradient(135deg, #0f172a, #1e40af); display: flex; align-items: center; justify-content: center;"><i class="fas fa-graduation-cap" style="font-size: 60px; color: rgba(255,255,255,0.3);"></i></div>
                    <div style="padding: 30px;">
                        <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Transcript Services</h3>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px;">Official academic records and grade reports for graduates.</p>
                        <div style="background: white; padding: 15px; border-radius: 10px; border-left: 4px solid #10b981;">
                            <strong style="color: #1e293b; font-size: 0.85rem; text-transform: uppercase;">Requirements:</strong>
                            <ul style="margin: 5px 0 0; padding-left: 20px; color: #64748b; font-size: 0.85rem; line-height: 1.5;">
                                <li>Signed institutional clearance</li>
                                <li>Graduation certificate copy</li>
                                <li>Transcript processing fee</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin-bottom: 10px;">Exam Regulations</h2>
                <p style="color: #64748b; font-size: 1.05rem;">Rules and guidelines for all assessments</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 15px;">75%</div>
                    <div style="font-weight: 700; color: #1e293b;">Minimum Attendance</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 15px;">40%</div>
                    <div style="font-weight: 700; color: #1e293b;">Pass Mark</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 15px;">30</div>
                    <div style="font-weight: 700; color: #1e293b;">Days Result Processing</div>
                </div>
                <div style="background: white; padding: 30px; border-radius: 16px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.04);">
                    <div style="font-size: 2.5rem; color: #2563eb; margin-bottom: 15px;">2</div>
                    <div style="font-weight: 700; color: #1e293b;">Retake Opportunities</div>
                </div>
            </div>
        </div>
    </section>
    <!-- Timetable Section -->
    <section id="timetable" style="padding: 80px 0; background: white;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px; border-bottom: 3px solid #f1f5f9; padding-bottom: 20px;">
                <div>
                    <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin: 0;">Examination Timetable</h2>
                    <p style="color: #64748b; font-size: 1.05rem; margin-top: 5px;">Current and upcoming assessment schedules</p>
                </div>
            </div>

            @if(isset($currentSchedules) && $currentSchedules->count() > 0)
                <div style="background: white; border-radius: 24px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px;">
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left;">
                            <!-- Table Content... -->
                            <thead>
                                <tr style="background: #f8fafc;">
                                    <th style="padding: 20px 30px; font-weight: 800; color: #1e293b; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0;">Exam Session</th>
                                    <th style="padding: 20px 30px; font-weight: 800; color: #1e293b; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0;">Date & Time</th>
                                    <th style="padding: 20px 30px; font-weight: 800; color: #1e293b; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0;">Course / Program</th>
                                    <th style="padding: 20px 30px; font-weight: 800; color: #1e293b; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0;">Venue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($currentSchedules as $schedule)
                                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 25px 30px;">
                                        <div style="font-weight: 800; color: #1e293b; font-size: 1rem;">{{ $schedule->exam->name }}</div>
                                        <div style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 700; margin-top: 4px;">{{ $schedule->exam->academic_year }}</div>
                                    </td>
                                    <td style="padding: 25px 30px;">
                                        <div style="font-weight: 700; color: #dc2626;">{{ $schedule->exam_date->format('l, M d, Y') }}</div>
                                        <div style="font-size: 0.85rem; color: #1e293b; font-weight: 800; margin-top: 4px;">{{ $schedule->start_time }} - {{ $schedule->end_time }}</div>
                                    </td>
                                    <td style="padding: 25px 30px;">
                                        <div style="font-weight: 700; color: #1e293b;">{{ $schedule->course->name }}</div>
                                        <div style="font-size: 0.8rem; color: #64748b;">{{ $schedule->course->category->name ?? 'Program' }}</div>
                                    </td>
                                    <td style="padding: 25px 30px;">
                                        <div style="background: #f1f5f9; display: inline-block; padding: 6px 14px; border-radius: 8px; font-weight: 800; color: #1e293b; font-size: 0.85rem;">
                                            <i class="fas fa-map-marker-alt mr-2" style="color: #dc2626;"></i> {{ $schedule->venue->name }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div style="display: flex; justify-content: center; margin-top: 40px;">
                    <button onclick="window.print()" style="background: #dc2626; color: white; padding: 18px 45px; border-radius: 15px; font-weight: 800; border: none; cursor: pointer; display: flex; align-items: center; gap: 15px; transition: all 0.3s; box-shadow: 0 10px 25px rgba(220,38,38,0.3); text-transform: uppercase; letter-spacing: 1px;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 35px rgba(220,38,38,0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px rgba(220,38,38,0.3)'">
                        <i class="fas fa-file-pdf" style="font-size: 1.2rem;"></i> Download / Print Examination Timetable
                    </button>
                </div>
            @else
                <div style="text-align: center; padding: 100px 40px; background: #f8fafc; border-radius: 30px; border: 2px dashed #e2e8f0;">
                    <div style="width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                        <i class="fas fa-calendar-times" style="font-size: 2rem; color: #94a3b8;"></i>
                    </div>
                    <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">No Timetable Published</h3>
                    <p style="color: #64748b; max-width: 400px; margin: 0 auto; line-height: 1.6;">The examination schedules for the current semester have not been released yet. Please check back later.</p>
                </div>
            @endif
        </div>
    <!-- Teaching Timetable Section -->
    <section id="teaching-timetable" style="padding: 80px 0; background: #f8fafc;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px; border-bottom: 3px solid #e2e8f0; padding-bottom: 20px;">
                <div>
                    <h2 style="font-size: 2.2rem; font-weight: 900; color: #1e293b; margin: 0;">Weekly Teaching Timetable</h2>
                    <p style="color: #64748b; font-size: 1.05rem; margin-top: 5px;">Regular study sessions and practical schedules</p>
                </div>
            </div>

            @if(isset($teachingSchedules) && $teachingSchedules->count() > 0)
                <div style="display: grid; grid-template-columns: 1fr; gap: 40px;">
                    @foreach($teachingSchedules as $courseName => $schedules)
                    <div style="background: white; border-radius: 24px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                        <div style="padding: 20px 30px; background: #1e293b; color: white;">
                            <h3 style="margin: 0; font-size: 1.25rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">{{ $courseName }}</h3>
                        </div>
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                                <thead>
                                    <tr style="background: #f8fafc;">
                                        <th style="padding: 15px 30px; font-weight: 800; color: #1e293b; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0;">Day</th>
                                        <th style="padding: 15px 30px; font-weight: 800; color: #1e293b; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0;">Time</th>
                                        <th style="padding: 15px 30px; font-weight: 800; color: #1e293b; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0;">Session Type / Subject</th>
                                        <th style="padding: 15px 30px; font-weight: 800; color: #1e293b; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0;">Venue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($schedules as $schedule)
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td style="padding: 20px 30px;">
                                            <span style="background: #2563eb; color: white; padding: 4px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 900; text-transform: uppercase;">{{ $schedule->day_of_week }}</span>
                                        </td>
                                        <td style="padding: 20px 30px; font-weight: 700; color: #1e293b;">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                                        <td style="padding: 20px 30px;">
                                            <div style="font-weight: 800; color: #1e293b;">
                                                @if($schedule->subject)
                                                    {{ $schedule->subject->name }}
                                                @else
                                                    @if(str_contains(strtolower($schedule->venue), 'library')) Library Session @elseif(str_contains(strtolower($schedule->venue), 'computer')) Computer Practical @elseif(str_contains(strtolower($schedule->venue), 'workshop')) Workshop Practice @else Program Core Session @endif
                                                @endif
                                            </div>
                                            <div style="font-size: 0.8rem; color: #64748b; margin-top: 4px;">{{ $schedule->teacher->name ?? 'Staff' }}</div>
                                        </td>
                                        <td style="padding: 20px 30px;">
                                            <div style="font-weight: 700; color: #1e293b;"><i class="fas fa-location-dot" style="color: #2563eb; margin-right: 8px;"></i>{{ $schedule->venue }}</div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 60px; background: white; border-radius: 30px; border: 2px dashed #e2e8f0;">
                    <p style="color: #64748b; font-weight: 700;">No teaching schedules have been published for this intake.</p>
                </div>
            @endif
        </div>
    </section>

    <style>
        @media print {
            header, footer, .nav-bar, button, section:not(#timetable):not(#teaching-timetable) { display: none !important; }
            #timetable, #teaching-timetable { padding: 0 !important; }
            .container { width: 100% !important; max-width: 100% !important; padding: 0 !important; }
            table { border: 1px solid #000 !important; }
            th, td { border: 1px solid #eee !important; }
        }
    </style>
@endsection
