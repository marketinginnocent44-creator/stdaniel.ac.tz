@php
    $vision = $vision ?? ($settings['vision'] ?? 'Training youths latest technology practically to fit self employment agenda.');
    $mission = $mission ?? ($settings['mission'] ?? 'To provide better vocational and training education that answers the technological and skilled needs.');
@endphp

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 50px;">
    <div style="background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.borderColor='#dc2626'">
        <i class="fas fa-eye" style="font-size: 2rem; color: #dc2626; margin-bottom: 15px;"></i>
        <h4 style="font-weight: 800; margin-bottom: 10px;">Our Vision</h4>
        <p style="color: #64748b; font-size: 0.95rem;">{{ $vision }}</p>
    </div>
    <div style="background: white; padding: 30px; border-radius: 20px; border: 1px solid #e2e8f0; transition: all 0.3s;" onmouseover="this.style.borderColor='#dc2626'">
        <i class="fas fa-bullseye" style="font-size: 2rem; color: #dc2626; margin-bottom: 15px;"></i>
        <h4 style="font-weight: 800; margin-bottom: 10px;">Our Mission</h4>
        <p style="color: #64748b; font-size: 0.95rem;">{{ $mission }}</p>
    </div>
</div>