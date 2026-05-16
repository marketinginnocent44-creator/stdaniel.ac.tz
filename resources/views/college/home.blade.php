@extends('college.layouts.app')

@section('content')
    <!-- Secretary Announcements Ticker -->
    @if(isset($tickerAnnouncements) && $tickerAnnouncements->count() > 0)
    <div onclick="document.getElementById('announcementsModal').style.display='flex'" style="background: #0f172a; color: white; padding: 12px 0; border-top: 3px solid #dc2626; border-bottom: 1px solid #1e293b; display: flex; align-items: center; position: relative; z-index: 20; cursor: pointer; transition: background 0.3s;" onmouseover="this.style.background='#1e293b'" onmouseout="this.style.background='#0f172a'">
        <div style="background: #dc2626; color: white; font-weight: 900; font-size: 0.8rem; padding: 12px 24px; text-transform: uppercase; letter-spacing: 1px; display: flex; align-items: center; gap: 8px; position: absolute; left: 0; z-index: 21; box-shadow: 4px 0 10px rgba(0,0,0,0.5);">
            <i class="fas fa-bullhorn animate-pulse"></i> Announcements
        </div>
        <div style="overflow: hidden; width: 100%; padding-left: 200px;">
            <marquee behavior="scroll" direction="left" scrollamount="6" style="display: flex; align-items: center; gap: 50px;">
                @foreach($tickerAnnouncements as $announcement)
                    <span style="display: inline-flex; align-items: center; gap: 8px; font-weight: 500; font-size: 0.95rem;">
                        <span style="color: #dc2626;">•</span> 
                        {{ $announcement->message }} 
                        <span style="color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; margin-left: 8px; border: 1px solid #334155; padding: 2px 6px; border-radius: 4px;">{{ $announcement->sender_office }}</span>
                    </span>
                    <span style="display: inline-block; width: 50px;"></span>
                @endforeach
            </marquee>
        </div>
        <div style="position: absolute; right: 0; background: linear-gradient(to right, transparent, #0f172a 30%); padding: 12px 24px 12px 40px; color: #dc2626; font-size: 0.8rem; font-weight: 800; text-transform: uppercase; z-index: 21;">
            Click to View All <i class="fas fa-external-link-alt ml-1"></i>
        </div>
    </div>
    @endif

    <!-- Hero Section with Dynamic Slider -->
    <section id="home" class="hero-section" style="position: relative; overflow: hidden; min-height: 85vh; display: flex; align-items: center; justify-content: center;">
        <div class="hero-slider">
            @php
                $sliderPath = public_path('storage/images');
                $allFiles = File::exists($sliderPath) ? File::files($sliderPath) : [];
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $images = [];
                foreach ($allFiles as $file) {
                    if (in_array(strtolower($file->getExtension()), $imageExtensions)) {
                        $images[] = 'storage/images/' . $file->getFilename();
                    }
                }
                $slideCount = count($images);
                $totalDuration = $slideCount > 0 ? $slideCount * 6 : 6; 
            @endphp

            @if($slideCount > 0)
                @foreach($images as $index => $image)
                    <div class="slide" style="background-image: url('{{ asset($image) }}'); animation-delay: {{ $index * 6 }}s; animation-duration: {{ $totalDuration }}s;"></div>
                @endforeach
            @else
                <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop'); animation-duration: 6s;"></div>
            @endif
        </div>

        <style>
            .hero-slider { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; background-color: #0f172a; }
            .hero-slider .slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; animation-name: fadeSlider; animation-iteration-count: infinite; transform: scale(1.05); filter: brightness(0.8) contrast(1.1); }
            @keyframes fadeSlider { 0% { opacity: 0; transform: scale(1.05); } 5% { opacity: 1; transform: scale(1); } {{ $slideCount > 0 ? (100 / $slideCount) : 100 }}% { opacity: 1; transform: scale(1); } {{ $slideCount > 0 ? ((100 / $slideCount) + 5) : 100 }}% { opacity: 0; transform: scale(1.05); } 100% { opacity: 0; } }
            .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)); z-index: 2; }
            .hero-content { position: relative; z-index: 3; text-align: center; color: white; padding: 0 20px; }
            .hero-tagline { background: #dc2626; color: white; padding: 8px 20px; border-radius: 50px; font-weight: 700; font-size: 0.9rem; text-transform: uppercase; margin-bottom: 25px; display: inline-block; letter-spacing: 1px; }
            .hero-title { font-size: clamp(2.5rem, 6vw, 4.5rem); font-weight: 900; line-height: 1.1; margin-bottom: 20px; text-shadow: 0 2px 15px rgba(0,0,0,0.5); }
            .hero-btns { display: flex; gap: 15px; justify-content: center; margin-top: 35px; flex-wrap: wrap; }
            .btn-main { padding: 15px 35px; border-radius: 12px; font-weight: 700; text-decoration: none; transition: all 0.3s; }
            .btn-red { background: #dc2626; color: white; box-shadow: 0 10px 20px rgba(220,38,38,0.3); }
            .btn-red:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(220,38,38,0.4); }
            .btn-outline { border: 2px solid white; color: white; backdrop-filter: blur(5px); }
            .btn-outline:hover { background: white; color: #0f172a; }
        </style>

        <div class="hero-overlay"></div>
        <div class="hero-content">
            @if($windowStatus == 'open')
                <span class="hero-tagline">June Intake 2026/2027 Open</span>
            @else
                <span class="hero-tagline" style="background: #64748b;">Intake Currently Closed</span>
            @endif
            <h1 class="hero-title">SHAPE YOUR FUTURE<br>At ST. DANIEL VTC</h1>
            <p style="font-size: 1.25rem; max-width: 800px; margin: 0 auto; opacity: 0.9; font-weight: 500;">Join Singida's premier vocational training center. Where dreams meet excellence through hands-on technical education.</p>
             <div class="hero-btns">
                 <a href="{{ route('admission.apply') }}" class="btn-main {{ $windowStatus == 'open' ? 'btn-red' : 'bg-slate-700 text-white' }}">
                    {{ $windowStatus == 'open' ? 'Apply Now' : 'Intake Details' }} 
                    <i class="fas {{ $windowStatus == 'open' ? 'fa-paper-plane' : 'fa-info-circle' }} ml-2"></i>
                 </a>
                 <a href="{{ route('programs') }}" class="btn-main btn-outline">Explore Programs <i class="fas fa-graduation-cap ml-2"></i></a>
            </div>
        </div>
    </section>

    <!-- Quick Action Buttons Section -->
    <section style="padding: 40px 0; background: white;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 40px;">
                <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Quick Access</h3>
                <p style="color: #64748b; margin-top: 8px;">Find what you need fast</p>
            </div>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px;">
                <button onclick="openOfficeModal('chancellor')" style="background: #1e293b; color: white; padding: 10px 20px; border-radius: 25px; border: 2px solid #1e293b; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-user-tie" style="margin-right: 6px;"></i>Chancellor
                </button>
                <button onclick="openOfficeModal('vice-chancellor')" style="background: #1e293b; color: white; padding: 10px 20px; border-radius: 25px; border: 2px solid #1e293b; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-handshake" style="margin-right: 6px;"></i>Vice Chancellor
                </button>
                <button onclick="openOfficeModal('secretary-warden')" style="background: #dc2626; color: white; padding: 10px 20px; border-radius: 25px; border: 2px solid #dc2626; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-home" style="margin-right: 6px;"></i>Secretary Warden
                </button>
                <button onclick="openOfficeModal('library')" style="background: #2563eb; color: white; padding: 10px 20px; border-radius: 25px; border: 2px solid #2563eb; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-book-open" style="margin-right: 6px;"></i>Library
                </button>
                <button onclick="openOfficeModal('examination')" style="background: #059669; color: white; padding: 10px 20px; border-radius: 25px; border: 2px solid #059669; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-clipboard-check" style="margin-right: 6px;"></i>Examination
                </button>
                <button onclick="openOfficeModal('workshop')" style="background: #d97706; color: white; padding: 10px 20px; border-radius: 25px; border: 2px solid #d97706; font-weight: 600; font-size: 0.85rem; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-tools" style="margin-right: 6px;"></i>Workshop
                </button>
            </div>
        </div>
    </section>

    <!-- Office Modal -->
    <div id="officeModal" style="display: none; position: fixed; inset: 0; z-index: 10000; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px;">
        <div style="background: white; width: 100%; max-width: 650px; border-radius: 24px; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.3); animation: modalSlideIn 0.3s ease;">
            <div id="modalHeader" style="padding: 24px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div id="modalIcon" style="width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: white;"></div>
                    <h3 id="modalTitle" style="font-size: 1.3rem; font-weight: 800; color: #1e293b; margin: 0;"></h3>
                </div>
                <button onclick="closeOfficeModal()" style="background: #f1f5f9; border: none; color: #64748b; font-size: 1.5rem; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">&times;</button>
            </div>
            <div id="modalBody" style="padding: 30px; max-height: 65vh; overflow-y: auto; line-height: 1.8; color: #334155; font-size: 0.97rem;">
            </div>
            <div style="padding: 16px 30px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                <button onclick="closeOfficeModal()" style="background: #f1f5f9; color: #334155; padding: 10px 24px; border-radius: 10px; border: none; font-weight: 600; cursor: pointer; font-size: 0.9rem; transition: all 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">Close</button>
            </div>
        </div>
    </div>

    <script>
        const officeData = {
            'chancellor': {
                title: 'The Office of the Chancellor',
                icon: 'fa-user-tie',
                color: '#1e293b',
                message: 'The Chancellor is the highest official and symbolic head of ST. DANIEL VOCATIONAL TRAINING CENTER. The Chancellor provides visionary leadership, confers degrees and diplomas during Convocation, and serves as the key ambassador representing the institution. The Chancellor ensures the college remains true to its mission and vision, upholds academic standards, and champions community engagement for economic empowerment.'
            },
            'vice-chancellor': {
                title: 'The Office of the Vice Chancellor',
                icon: 'fa-handshake',
                color: '#2563eb',
                message: 'The Vice Chancellor is the operational leader driving academic excellence and institutional effectiveness at ST. DANIEL VTC. Responsible for academic oversight, curriculum development, faculty empowerment, and day-to-day operations. The VC translates the Chancellor\'s vision into actionable strategies and ensures compliance with NACTVET quality standards.'
            },
            'secretary-warden': {
                title: 'Secretary & Warden Office',
                icon: 'fa-home',
                color: '#dc2626',
                message: 'The Secretary manages admissions coordination, student records, hostel administration (as Warden), and institutional governance. Our services include application processing, transcript services, accommodation management, discipline and conduct oversight, and secretarial support to the College Board.'
            },
            'library': {
                title: 'Library & Resource Center',
                icon: 'fa-book-open',
                color: '#2563eb',
                message: 'Our library houses over 10,000 volumes of technical manuals, textbooks, and research materials. We offer a main reading room, e-library center with 20 computer stations, silent study zones, and access to 150+ journals. Open Monday–Saturday from 7am to 9pm. Students can borrow up to 10 items for 30 days with 24/7 online access.'
            },
            'examination': {
                title: 'Examination Department',
                icon: 'fa-clipboard-check',
                color: '#059669',
                message: 'The Examination Department administers all aspects of student assessment including continuous evaluation, final examinations, and supplementary exams. We process over 500 exams annually with 98% on-time results. Students must maintain 75% attendance and achieve a 40% pass mark. Results are processed within 30 days.'
            },
            'workshop': {
                title: 'Practical Workshop Center',
                icon: 'fa-tools',
                color: '#d97706',
                message: 'Our workshop center provides hands-on technical training with industry-standard equipment across 15 specialized labs including Mechanical Workshop, Electronics Lab, and Auto Mechanics. We offer 200+ tools and machines with 100% practical hours, guided by certified instructors under 24/7 safety monitoring.'
            }
        };

        function openOfficeModal(type) {
            const data = officeData[type];
            if (!data) return;

            document.getElementById('modalTitle').textContent = data.title;
            document.getElementById('modalIcon').className = 'fas ' + data.icon;
            document.getElementById('modalIcon').style.background = data.color;
            document.getElementById('modalHeader').style.background = data.color;
            document.getElementById('modalBody').innerHTML = '<p>' + data.message + '</p>';
            document.getElementById('officeModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeOfficeModal() {
            document.getElementById('officeModal').style.display = 'none';
            document.body.style.overflow = '';
        }

        // Close modal on outside click
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('officeModal').addEventListener('click', function(e) {
                if (e.target === this) closeOfficeModal();
            });
            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeOfficeModal();
            });
        });
    </script>

    <!-- Admission Quick Stats -->
    <section style="padding: 60px 0; background: #fff; border-bottom: 1px solid #eee;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; text-align: center;">
                <div>
                    <div style="font-size: 2.5rem; font-weight: 900; color: #dc2626;">1000</div>
                    <div style="font-weight: 700; color: #334155; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Recent Students</div>
                </div>
                <div>
                    <div style="font-size: 2.5rem; font-weight: 900; color: #dc2626;">10+</div>
                    <div style="font-weight: 700; color: #334155; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Programs Available</div>
                </div>
                <div>
                    <div style="font-size: 2.5rem; font-weight: 900; color: #dc2626;">1+</div>
                    <div style="font-weight: 700; color: #334155; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Years of Excellence</div>
                </div>
                <div>
                    <div style="font-size: 2.5rem; font-weight: 900; color: #dc2626;">NHC</div>
                    <div style="font-weight: 700; color: #334155; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Singida Campus</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section style="padding: 100px 0; background: #f8fafc;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 60px; align-items: start;">
                <!-- Left: Programs & About -->
                <div>
                    <div style="margin-bottom: 50px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                            <h2 style="font-size: 2.5rem; font-weight: 900; color: #1e293b; margin: 0;">Find Your Program</h2>
                            <span style="background: #dc2626; color: white; font-size: 0.75rem; font-weight: 800; padding: 6px 14px; border-radius: 50px; text-transform: uppercase; letter-spacing: 1px;">
                                <i class="fas fa-graduation-cap mr-1"></i> {{ $allCourses->count() }} Programs Available
                            </span>
                        </div>
                        <p style="color: #64748b; font-size: 1.1rem; line-height: 1.7; margin-bottom: 30px;">Search from our official list of vocational programs below. Type at least 2 letters to see matching results.</p>
                        
                        <!-- Dynamic Search Area -->
                        <div style="background: white; padding: 15px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; gap: 15px; border: 1px solid #e2e8f0; margin-bottom: 10px; align-items: center;">
                            <i class="fas fa-search" style="color: #94a3b8; padding-left: 10px; font-size: 1.1rem; flex-shrink: 0;"></i>
                            <input type="text" id="programSearchInput" placeholder='Type a program name e.g. "Computer", "Printing", "Hair"...' style="flex: 1; border: none; padding: 10px 5px; font-size: 1rem; outline: none; color: #1e293b;">
                            <button id="programClearBtn" onclick="clearSearch()" style="display: none; background: #f1f5f9; color: #64748b; border: none; padding: 10px 15px; border-radius: 10px; font-weight: 700; cursor: pointer; font-size: 0.85rem;">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                        <div id="searchResultsCount" style="display: none; font-size: 0.85rem; color: #64748b; font-weight: 600; padding: 5px 10px; margin-bottom: 10px;"></div>

                        <!-- Search Results Table -->
                        <div id="programSearchResults" style="display: none; background: white; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                                <thead style="background: #0f172a;">
                                    <tr>
                                        <th style="padding: 14px 20px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; color: #94a3b8; letter-spacing: 1px;">Program</th>
                                        <th style="padding: 14px 20px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; color: #94a3b8; letter-spacing: 1px;">Category</th>
                                        <th style="padding: 14px 20px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; color: #94a3b8; letter-spacing: 1px;">Duration</th>
                                        <th style="padding: 14px 20px; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; color: #94a3b8; letter-spacing: 1px; text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="programResultsBody">
                                    <!-- Results will be injected here -->
                                </tbody>
                            </table>
                            <div id="noResultsMsg" style="padding: 40px; text-align: center; color: #64748b; display: none;">
                                <i class="fas fa-search-minus" style="font-size: 2.5rem; opacity: 0.3; margin-bottom: 15px; display: block; color: #dc2626;"></i>
                                <p style="font-weight: 700; font-size: 1rem; color: #334155;">No programs found</p>
                                <p style="font-size: 0.9rem; margin-top: 5px;">We don't offer a program matching that keyword. Try a different term.</p>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const allCourses = @json($allCourses);
                                const windowStatus = '{{ $windowStatus }}';
                                const searchInput = document.getElementById('programSearchInput');
                                const clearBtn = document.getElementById('programClearBtn');
                                const resultsDiv = document.getElementById('programSearchResults');
                                const resultsBody = document.getElementById('programResultsBody');
                                const noResultsMsg = document.getElementById('noResultsMsg');
                                const countDiv = document.getElementById('searchResultsCount');

                                function formatFee(fee) {
                                    if (!fee) return '';
                                    return 'TZS ' + Number(fee).toLocaleString();
                                }

                                function highlightMatch(text, query) {
                                    if (!query) return text;
                                    const regex = new RegExp(`(${query})`, 'gi');
                                    return text.replace(regex, '<mark style="background:#fef08a; padding: 0 2px; border-radius: 3px;">$1</mark>');
                                }

                                function performSearch() {
                                    const query = searchInput.value.toLowerCase().trim();
                                    
                                    if (query.length < 2) {
                                        resultsDiv.style.display = 'none';
                                        countDiv.style.display = 'none';
                                        clearBtn.style.display = 'none';
                                        return;
                                    }

                                    clearBtn.style.display = 'inline-flex';

                                    const filtered = allCourses.filter(course => 
                                        course.name.toLowerCase().includes(query) || 
                                        (course.category && course.category.name.toLowerCase().includes(query))
                                    );

                                    resultsBody.innerHTML = '';

                                    if (filtered.length > 0) {
                                        resultsDiv.style.display = 'block';
                                        noResultsMsg.style.display = 'none';
                                        countDiv.style.display = 'block';
                                        countDiv.innerHTML = `<i class="fas fa-check-circle" style="color:#10b981;"></i> Found <strong>${filtered.length}</strong> official program${filtered.length > 1 ? 's' : ''} matching "<em>${searchInput.value}</em>"`;
                                        
                                        filtered.forEach(course => {
                                            const row = document.createElement('tr');
                                            row.style.borderBottom = '1px solid #f1f5f9';
                                            row.style.transition = 'background 0.2s';
                                            row.onmouseover = function() { this.style.background = '#f8fafc'; }
                                            row.onmouseout = function() { this.style.background = ''; }
                                            row.innerHTML = `
                                                <td style="padding: 14px 20px;">
                                                    <div style="font-weight: 700; color: #1e293b; font-size: 0.95rem;">${highlightMatch(course.name, searchInput.value.trim())}</div>
                                                    ${course.code ? `<div style="font-size: 0.72rem; color: #94a3b8; font-weight: 600; margin-top: 2px; text-transform: uppercase;">Code: ${course.code}</div>` : ''}
                                                </td>
                                                <td style="padding: 14px 20px;">
                                                    <span style="font-size: 0.78rem; background: #f1f5f9; padding: 4px 10px; border-radius: 6px; color: #475569; font-weight: 700;">${course.category ? course.category.name : 'General'}</span>
                                                </td>
                                                <td style="padding: 14px 20px;">
                                                    ${course.duration ? `<span style="font-size: 0.82rem; color: #334155; font-weight: 700;"><i class="fas fa-clock" style="color:#dc2626; margin-right:4px;"></i>${course.duration}</span>` : '<span style="color:#94a3b8;">—</span>'}
                                                </td>
                                                <td style="padding: 14px 20px; text-align: right; white-space: nowrap;">
                                                    <a href="{{ route('about.courses') }}#course-${course.id}" style="display: inline-block; color: #475569; padding: 9px 14px; border-radius: 10px; font-weight: 700; text-decoration: none; font-size: 0.82rem; border: 1px solid #e2e8f0; margin-right: 6px; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='#94a3b8';" onmouseout="this.style.background=''; this.style.borderColor='#e2e8f0';">
                                                        <i class="fas fa-eye" style="margin-right:4px;"></i>Details
                                                    </a>
                                                     <a href="{{ route('admission.apply') }}" style="display: inline-block; background: ${windowStatus === 'open' ? '#dc2626' : '#64748b'}; color: white; padding: 9px 18px; border-radius: 10px; font-weight: 800; text-decoration: none; font-size: 0.82rem; box-shadow: 0 4px 12px rgba(0,0,0,0.1); transition: all 0.2s;" onmouseover="this.style.background='${windowStatus === 'open' ? '#b91c1c' : '#475569'}'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='${windowStatus === 'open' ? '#dc2626' : '#64748b'}'; this.style.transform='';">
                                                         ${windowStatus === 'open' ? 'Apply Now <i class="fas fa-arrow-right ml-1"></i>' : 'View Status <i class="fas fa-lock ml-1"></i>'}
                                                     </a>
                                                </td>
                                            `;
                                            resultsBody.appendChild(row);
                                        });
                                    } else {
                                        resultsDiv.style.display = 'block';
                                        noResultsMsg.style.display = 'block';
                                        countDiv.style.display = 'block';
                                        countDiv.innerHTML = `<i class="fas fa-info-circle" style="color:#f59e0b;"></i> No results for "<em>${searchInput.value}</em>" in our official programs list.`;
                                        resultsBody.innerHTML = '';
                                    }
                                }

                                function clearSearch() {
                                    searchInput.value = '';
                                    resultsDiv.style.display = 'none';
                                    countDiv.style.display = 'none';
                                    clearBtn.style.display = 'none';
                                    searchInput.focus();
                                }
                                window.clearSearch = clearSearch;

                                searchInput.addEventListener('input', performSearch);
                                searchInput.addEventListener('keyup', function(e) {
                                    if (e.key === 'Escape') clearSearch();
                                });
                            });
                        </script>
                    </div>


<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 50px;">
                         <div style="background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.borderColor='#dc2626'">
                             <i class="fas fa-eye" style="font-size: 2rem; color: #dc2626; margin-bottom: 15px;"></i>
                             <h4 style="font-weight: 800; margin-bottom: 10px;">Our Vision</h4>
                             <p style="color: #64748b; font-size: 0.95rem;">{{ $settings['vision'] }}</p>
                         </div>
                         <div style="background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.borderColor='#dc2626'">
                             <i class="fas fa-bullseye" style="font-size: 2rem; color: #dc2626; margin-bottom: 15px;"></i>
                             <h4 style="font-weight: 800; margin-bottom: 10px;">Our Mission</h4>
                             <p style="color: #64748b; font-size: 0.95rem;">{{ $settings['mission'] }}</p>
                         </div>
                     </div>

                    <!-- About ST. DANIEL VTC -->
                    <div style="margin-top: 60px; background: #0f172a; border-radius: 30px; padding: 50px; color: white; position: relative; overflow: hidden;">
                        <div style="position: absolute; top: 0; right: 0; width: 200px; height: 200px; background: #dc2626; border-radius: 50%; filter: blur(100px); opacity: 0.3;"></div>
                        <h2 style="font-size: 2.2rem; font-weight: 900; margin-bottom: 25px;">About ST. DANIEL VTC</h2>
                        <p style="font-size: 1.1rem; line-height: 1.8; opacity: 0.8; margin-bottom: 30px;">As a member of the ST. DANIEL VTC community, students and staff join a dynamic network of technical professionals. We offer accredited vocational programs, professional development, and strong industry partnerships to shape the future of technical education in Singida.</p>
                        <a href="{{ route('about.overview') }}" style="display: inline-block; background: #dc2626; color: white; padding: 15px 35px; border-radius: 12px; font-weight: 700; text-decoration: none;">Read More History <i class="fas fa-arrow-right ml-2"></i></a>
                    </div>
                </div>

                <!-- Right: Important Dates & News -->
                <div>
                    <!-- Important Dates Sidebar -->
                    <div style="background: white; border-radius: 24px; padding: 35px; border: 1px solid #e2e8f0; box-shadow: 0 10px 40px rgba(0,0,0,0.05); margin-bottom: 40px;">
                        <h3 style="font-weight: 900; color: #1e293b; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center;">
                            Important Dates
                            <a href="#" style="font-size: 0.85rem; color: #dc2626; text-decoration: none;">View All</a>
                        </h3>
                        <div style="display: flex; flex-direction: column; gap: 20px;">
                            @forelse($eventAnnouncements ?? [] as $event)
                            <div style="display: flex; gap: 20px; align-items: center;">
                                <div style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: 800; line-height: 1;">
                                    <span style="font-size: 1.2rem;">{{ $event->event_date->format('d') }}</span>
                                    <span style="font-size: 0.7rem; text-transform: uppercase;">{{ $event->event_date->format('M') }}</span>
                                </div>
                                <div>
                                    <h5 style="font-weight: 700; margin-bottom: 4px;">{{ Str::limit($event->message, 40) }}</h5>
                                    <p style="font-size: 0.85rem; color: #64748b;">{{ $event->sender_office }}</p>
                                </div>
                            </div>
                            @empty
                            <div style="text-align: center; padding: 20px; border: 2px dashed #e2e8f0; border-radius: 15px;">
                                <p style="color: #94a3b8; font-size: 0.9rem; font-weight: 600;">No upcoming dates scheduled.</p>
                            </div>
                            @endforelse
                        </div>
                        <a href="{{ route('admission.apply') }}" style="display: block; width: 100%; text-align: center; background: #f1f5f9; color: #334155; padding: 15px; border-radius: 12px; margin-top: 30px; text-decoration: none; font-weight: 700; transition: all 0.3s;" onmouseover="this.style.background='#dc2626'; this.style.color='white'">Book Campus Tour <i class="fas fa-map-marked-alt ml-2"></i></a>
                    </div>

                    <!-- Campus Culture -->
                    <div style="position: relative; border-radius: 24px; overflow: hidden; height: 350px;">
                        <img src="{{ asset('storage/images/Eyr6wfyXYB6gHg9bRjaP8yUvt78ZdK9kr3kJ9pPB.png') }}" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent); color: white;">
                            <h4 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 10px;">Institute Culture</h4>
                            <p style="font-size: 0.9rem; opacity: 0.8; margin-bottom: 15px;">A rich tapestry of values, technical traditions, and shared skill-building experiences.</p>
                            <a href="{{ route('about.campus') }}" style="color: #dc2626; font-weight: 700; text-decoration: none; font-size: 0.9rem;">View Details <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News Feed -->
    @if(isset($news) && $news->count() > 0)
    <section style="padding: 100px 0; background: white;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px;">
                <div>
                    <h2 style="font-size: 2.5rem; font-weight: 900; color: #1e293b; margin-bottom: 10px;">Latest News</h2>
                    <p style="color: #64748b;">Stay updated with ST. DANIEL VTC events and news</p>
                </div>
                <a href="#" style="background: #f1f5f9; color: #334155; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: 700;">Explore All Updates</a>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px;">
                @foreach($news as $item)
                <div style="background: #f8fafc; border-radius: 20px; overflow: hidden; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.05)'">
                    @if($item->image)
                    <div style="height: 240px; overflow: hidden;">
                        <img src="{{ asset('storage/' . $item->image) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    @else
                    <div style="height: 240px; overflow: hidden;">
                        <img src="{{ asset('storage/images/EbhtTYZEXMiwO2anJE3O8LbpylVRwRK7CFgEdUlL.png') }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6; filter: grayscale(1);">
                    </div>
                    @endif
                    <div style="padding: 30px;">
                        <span style="color: #dc2626; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">{{ $item->published_at->format('M d, Y') }}</span>
                        <h3 style="font-size: 1.4rem; font-weight: 800; color: #1e293b; margin: 15px 0;">{{ $item->title }}</h3>
                        <p style="color: #64748b; line-height: 1.6; margin-bottom: 20px;">{{ Str::limit($item->content, 120) }}</p>
                        <a href="#" style="color: #1e293b; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center;">Read Article <i class="fas fa-chevron-right ml-2" style="font-size: 0.8rem;"></i></a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Announcements Modal -->
    @if(isset($tickerAnnouncements) && $tickerAnnouncements->count() > 0)
    <div id="announcementsModal" style="display: none; position: fixed; inset: 0; z-index: 1000; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(8px); align-items: center; justify-content: center; padding: 20px;">
        <div style="background: white; width: 100%; max-width: 800px; max-height: 85vh; border-radius: 20px; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
            <div style="background: #0f172a; padding: 24px 30px; display: flex; justify-content: space-between; align-items: center; color: white; border-bottom: 4px solid #dc2626;">
                <h3 style="margin: 0; font-size: 1.5rem; font-weight: 900; display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-bullhorn" style="color: #dc2626;"></i> Official Announcements
                </h3>
                <button onclick="document.getElementById('announcementsModal').style.display='none'" style="background: transparent; border: none; color: #94a3b8; font-size: 1.8rem; cursor: pointer;">&times;</button>
            </div>
            <div style="padding: 30px; overflow-y: auto; display: flex; flex-direction: column; gap: 20px; background: #f8fafc;">
                @foreach($tickerAnnouncements as $announcement)
                    <div style="padding: 20px; border: 1px solid #e2e8f0; border-radius: 16px; background: white;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                            <span style="background: #fef2f2; color: #dc2626; padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">{{ $announcement->sender_office }}</span>
                            <span style="color: #64748b; font-size: 0.85rem; font-weight: 700;">{{ $announcement->created_at->format('F d, Y') }}</span>
                        </div>
                        <p style="color: #1e293b; font-weight: 600; font-size: 1.1rem; margin: 0;">{{ $announcement->message }}</p>
                        @if($announcement->link)
                        <div style="margin-top: 15px;">
                            <a href="{{ $announcement->link }}" class="inline-flex items-center gap-2 text-dc2626 font-bold hover:underline" style="color: #dc2626; text-decoration: none; font-size: 0.9rem;">
                                <i class="fas fa-external-link-alt"></i> {{ $announcement->link_text ?? 'View Details' }}
                            </a>
                        </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
@endsection
