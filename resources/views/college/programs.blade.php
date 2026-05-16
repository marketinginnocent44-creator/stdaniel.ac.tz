@extends('college.layouts.app')

@section('content')
    <style>
        .category-section { margin-bottom: 60px; }
        .category-header { display: flex; align-items: center; gap: 20px; margin-bottom: 30px; padding: 20px; background: white; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .category-icon-wrapper { width: 70px; height: 70px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: white; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .category-title { font-size: 1.8rem; font-weight: 800; color: #1e293b; margin: 0; }
        .category-count { color: #64748b; font-weight: 600; margin: 5px 0 0; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }
        
        .courses-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px; }
        .course-card { background: white; border-radius: 24px; overflow: hidden; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); border: 1px solid #e2e8f0; position: relative; }
        .course-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        
        .course-image { height: 220px; width: 100%; position: relative; }
        .course-image img { width: 100%; height: 100%; object-fit: cover; }
        .course-badge { position: absolute; top: 20px; right: 20px; padding: 6px 14px; border-radius: 50px; color: white; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        
        .course-content { padding: 30px; }
        .course-code { font-weight: 800; font-size: 0.8rem; color: #dc2626; text-transform: uppercase; margin-bottom: 10px; display: block; }
        .course-card h4 { font-size: 1.4rem; font-weight: 800; color: #1e293b; margin-bottom: 15px; line-height: 1.3; }
        .course-description { color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 25px; min-height: 70px; }
        
        .course-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 20px; border-top: 1px solid #f1f5f9; }
        .course-duration { color: #334155; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; }
        .course-duration i { color: #dc2626; }
        .apply-btn { background: #1e293b; color: white; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 0.85rem; transition: all 0.3s; }
        .apply-btn:hover { background: #dc2626; transform: translateX(5px); }

        /* Colorful Category Definitions */
        .color-1 { background: linear-gradient(135deg, #ef4444, #991b1b); } /* Red */
        .color-2 { background: linear-gradient(135deg, #3b82f6, #1e3a8a); } /* Blue */
        .color-3 { background: linear-gradient(135deg, #10b981, #064e3b); } /* Green */
        .color-4 { background: linear-gradient(135deg, #f59e0b, #92400e); } /* Orange */
        .color-5 { background: linear-gradient(135deg, #8b5cf6, #4c1d95); } /* Purple */
        .color-6 { background: linear-gradient(135deg, #ec4899, #9d174d); } /* Pink */
        .color-7 { background: linear-gradient(135deg, #06b6d4, #164e63); } /* Cyan */
    </style>

    <!-- Programs Section -->
    <section id="programs" style="padding: 60px 0; background: #f8fafc;">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 60px;">
                <h2 style="font-size: 3rem; font-weight: 900; color: #1e293b; margin-bottom: 15px;">Discover Our Programs</h2>
                <div style="width: 80px; height: 5px; background: #dc2626; margin: 0 auto 20px; border-radius: 5px;"></div>
                <p style="font-size: 1.1rem; color: #64748b; max-width: 700px; margin: 0 auto;">Master the skills of tomorrow with our industry-aligned vocational training tracks.</p>
                
                <div style="max-width: 850px; margin: 40px auto 0; background: #fff; border-left: 6px solid #dc2626; padding: 25px 35px; border-radius: 16px; display: flex; align-items: center; gap: 25px; text-align: left; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                    <div style="background: #dc2626; color: white; width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; flex-shrink: 0;">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div>
                        <h4 style="color: #1e293b; margin: 0 0 5px; font-weight: 900; font-size: 1.2rem;">Mandatory Entrepreneurship Module</h4>
                        <p style="margin: 0; color: #475569; font-size: 0.95rem; line-height: 1.6;">Every program at St. Daniel VTC includes a specialized business training module to empower you to start and run your own successful technical business.</p>
                    </div>
                </div>
            </div>
            
            @if(isset($coursesByCategory) && count($coursesByCategory) > 0)
                @php $colorIndex = 1; @endphp
                @foreach($coursesByCategory as $categoryName => $categoryCourses)
                @php
                    $categoryModel = $categoryCourses->first()->category;
                    $currentColorClass = "color-" . $colorIndex;
                    $colorIndex = ($colorIndex % 7) + 1;
                @endphp
                <div class="category-section">
                    <div class="category-header">
                        <div class="category-icon-wrapper {{ $currentColorClass }}">
                            <i class="fas {{ $categoryModel->icon }}"></i>
                        </div>
                        <div class="category-info">
                            <h3 class="category-title">{{ $categoryModel->name }}</h3>
                            <p class="category-count">{{ $categoryCourses->count() }} specialized courses</p>
                        </div>
                    </div>
                    <div class="courses-grid">
                        @foreach($categoryCourses as $course)
                        <div class="course-card">
                            <div class="course-image">
                                @if($course->image)
                                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;" class="{{ $currentColorClass }}">
                                        <i class="fas {{ $categoryModel->icon }}" style="font-size: 5rem; color: rgba(255,255,255,0.3);"></i>
                                    </div>
                                @endif
                                <span class="course-badge {{ $currentColorClass }}">{{ $categoryModel->name }}</span>
                            </div>
                            <div class="course-content">
                                <span class="course-code">{{ $course->code }}</span>
                                <h4>{{ $course->name }}</h4>
                                <p class="course-description">{{ Str::limit($course->description, 140) }}</p>
                                <div class="course-footer">
                                    <span class="course-duration">
                                        <i class="fas fa-calendar-alt"></i> {{ $course->duration }}
                                    </span>
                                    <a href="{{ route('student.auth') }}" class="apply-btn">
                                        Apply Now <i class="fas fa-chevron-right ml-1" style="font-size: 0.7rem;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            @else
                <div style="text-align: center; padding: 80px 20px; background: white; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                    <i class="fas fa-folder-open" style="font-size: 4rem; color: #e2e8f0; margin-bottom: 20px;"></i>
                    <p style="font-size: 1.2rem; color: #64748b; font-weight: 600;">No programs are currently available to display.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
