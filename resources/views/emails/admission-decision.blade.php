<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px; }
        .header { background-color: #1e3a5f; color: #ffffff; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 30px; }
        .status-accepted { color: #059669; font-weight: bold; font-size: 1.2rem; }
        .status-rejected { color: #dc2626; font-weight: bold; font-size: 1.2rem; }
        .footer { text-align: center; padding: 20px; font-size: 0.8rem; color: #666; border-top: 1px solid #eee; }
        .button { display: inline-block; padding: 12px 24px; background-color: #2563eb; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>St. Daniel Vocational Training Center</h1>
        </div>
        <div class="content">
            <p>Dear {{ $registration->first_name }} {{ $registration->last_name }},</p>
            
            <p>We have reviewed your application for the <strong>{{ $registration->program }}</strong> program at St. Daniel VTC.</p>

            @if($status === 'accepted')
                <p class="status-accepted">Congratulations! Your admission has been ACCEPTED.</p>
                <p>Welcome to our community! We believe you will be a great addition to our vocational center. Please log in to your student portal to download your official admission documents and see the next steps for enrollment.</p>
                <center>
                    <a href="{{ route('student.auth') }}" class="button" style="color: #ffffff;">Go to Student Portal</a>
                </center>
            @else
                <p class="status-rejected">Admission Status Update</p>
                <p>Thank you for your interest in St. Daniel VTC. After careful review of your application, we regret to inform you that we are unable to offer you admission at this time.</p>
                <p>We wish you the best in your academic and professional journey.</p>
            @endif

            <p>If you have any questions, please feel free to contact us through our official lines.</p>
            
            <p>Best Regards,<br>Admissions Office<br>St. Daniel VTC</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} St. Daniel Vocational Training Center. All rights reserved.</p>
            <p>Singida, Tanzania</p>
        </div>
    </div>
</body>
</html>
