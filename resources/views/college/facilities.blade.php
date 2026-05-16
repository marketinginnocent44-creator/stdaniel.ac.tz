@extends('college.layouts.app')

@section('content')
    <!-- Facilities Section -->
    <section id="facilities" class="facilities-section" style="padding-top: 40px;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">World-Class Facilities</h2>
                <div class="title-underline"></div>
            </div>
            <div class="facilities-grid">
                @if(isset($facilities) && count($facilities) > 0)
                    @foreach($facilities as $facility)
                    <div class="facility-card">
                        <!-- Image Dimension: 600x400px (Facility card - 3:2 ratio) -->
                        @if(!empty($facility['image']))
                            <img src="{{ asset('storage/' . $facility['image']) }}" alt="{{ $facility['title'] }}" class="facility-image">
                        @else
                            <div class="facility-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                <i class="fas {{ $facility['icon'] }}" style="font-size: 80px; color: rgba(255, 255, 255, 0.3);"></i>
                            </div>
                        @endif
                        <div class="facility-overlay">
                            <i class="fas {{ $facility['icon'] }}"></i>
                            <h3>{{ $facility['title'] }}</h3>
                            <p>{{ $facility['description'] }}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div style="text-align: center; padding: 40px; color: #64748b; width: 100%;">
                        <p>Facilities information will be available soon.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
