@extends('college.layouts.app')

@section('content')
    <!-- Courses Hero -->
    <section style="padding: 60px 0; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
        <div class="container">
            <div class="section-header" style="text-align: center;">
                <h1 style="font-family: 'Montserrat', sans-serif; color: #1e293b; font-size: 3rem;">Our Programs & Courses</h1>
                <div class="title-underline" style="margin: 20px auto;"></div>
                <p style="color: #64748b; font-size: 1.1rem; max-width: 700px; margin: 0 auto;">Discover the wide range of technical and vocational courses we offer. All students at St. Daniel VTC complete a mandatory <strong>Entrepreneurship</strong> core module to prepare for the modern workforce.</p>
            </div>
        </div>
    </section>

    <!-- Detailed Courses List -->
    <section style="padding: 60px 0;">
        <div class="container">
            <!-- Search/Filter Bar -->
            <div style="background: white; padding: 15px 20px; border-radius: 16px; box-shadow: 0 5px 20px rgba(0,0,0,0.04); display: flex; gap: 15px; border: 1px solid #e2e8f0; margin-bottom: 40px; align-items: center;">
                <i class="fas fa-filter" style="color: #dc2626; font-size: 1rem; flex-shrink: 0;"></i>
                <input type="text" id="courseFilterInput" placeholder="Filter courses by name..." style="flex: 1; border: none; padding: 10px 5px; font-size: 1rem; outline: none; color: #1e293b; font-weight: 600;">
                <span id="courseFilterCount" style="font-size: 0.85rem; color: #64748b; font-weight: 700; white-space: nowrap;">{{ $allCourses->count() }} programs</span>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const filterInput = document.getElementById('courseFilterInput');
                    const countSpan = document.getElementById('courseFilterCount');
                    const allCards = document.querySelectorAll('.course-card-detailed');
                    const allSections = document.querySelectorAll('.course-category-section');

                    filterInput.addEventListener('input', function() {
                        const query = this.value.toLowerCase().trim();
                        let visible = 0;

                        allCards.forEach(card => {
                            const name = card.querySelector('h3').textContent.toLowerCase();
                            if (!query || name.includes(query)) {
                                card.style.display = '';
                                visible++;
                            } else {
                                card.style.display = 'none';
                            }
                        });

                        // Hide empty category sections
                        allSections.forEach(section => {
                            const visibleCards = section.querySelectorAll('.course-card-detailed:not([style*="display: none"])');
                            section.style.display = visibleCards.length > 0 ? '' : 'none';
                        });

                        countSpan.textContent = query ? `${visible} result${visible !== 1 ? 's' : ''}` : `{{ $allCourses->count() }} programs`;
                    });

                    // Auto-highlight card if arriving from homepage search with anchor
                    if (window.location.hash) {
                        const target = document.querySelector(window.location.hash);
                        if (target) {
                            target.style.borderColor = '#dc2626';
                            target.style.boxShadow = '0 0 0 3px rgba(220,38,38,0.15), 0 10px 30px rgba(0,0,0,0.08)';
                            setTimeout(() => {
                                target.style.borderColor = '#e2e8f0';
                                target.style.boxShadow = '0 4px 15px rgba(0,0,0,0.03)';
                            }, 3000);
                        }
                    }
                });
            </script>
            @if(count($coursesByCategory) > 0)
                @foreach($coursesByCategory as $categoryName => $categoryCourses)
                    <div class="course-category-section" style="margin-bottom: 60px;">
                        <h2 style="font-family: 'Montserrat', sans-serif; color: #1e293b; margin-bottom: 30px; display: flex; align-items: center; gap: 15px;">
                            <span style="width: 10px; height: 35px; background: #dc2626; border-radius: 5px;"></span>
                            {{ $categoryName }}
                        </h2>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px;">
                            @foreach($categoryCourses as $course)
                                <div id="course-{{ $course->id }}" class="course-card-detailed" style="background: white; border-radius: 20px; padding: 30px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: all 0.3s; scroll-margin-top: 100px;" onmouseover="this.style.borderColor='#dc2626'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.03)';">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                                        <div style="background: #fee2e2; color: #dc2626; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase;">
                                            {{ $course->code }}
                                        </div>
                                        <div style="color: #64748b; font-size: 0.9rem;">
                                            <i class="fas fa-clock" style="margin-right: 5px;"></i> {{ $course->duration }}
                                        </div>
                                    </div>
                                    <h3 style="color: #1e293b; font-size: 1.3rem; margin-bottom: 15px;">{{ $course->name }}</h3>
                                    <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px;">
                                        {{ $course->description }}
                                    </p>
                                    <div style="display: flex; gap: 10px;">
                                        <a href="{{ route('student.auth') }}" class="btn-primary" style="flex: 1; padding: 10px; text-align: center; border-radius: 10px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">Apply Now</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 100px 0; color: #64748b;">
                    <i class="fas fa-book-open" style="font-size: 80px; margin-bottom: 20px; opacity: 0.3;"></i>
                    <h3>No courses found in the database.</h3>
                    <p>Please check back later or contact the administration.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Admission Call to Action -->
    <section style="padding: 80px 0; background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; text-align: center;">
        <div class="container">
            <h2 style="font-family: 'Montserrat', sans-serif; font-size: 2.5rem; margin-bottom: 20px;">Ready to Start Your Career?</h2>
            <p style="font-size: 1.2rem; opacity: 0.9; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto;">Join our next intake and transform your skills into a lifetime of success.</p>
            <a href="{{ route('student.auth') }}" style="background: white; color: #dc2626; padding: 15px 40px; border-radius: 30px; text-decoration: none; font-weight: 700; font-size: 1.1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">Start Application <i class="fas fa-paper-plane" style="margin-left: 10px;"></i></a>
        </div>
    </section>
@endsection
