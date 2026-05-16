<?php

namespace App\Services;

use App\Mail\AdmissionDecisionMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send admission decision notification via Email and SMS.
     * 
     * @param \App\Models\Registration $registration
     * @param string $status
     * @return void
     */
    public function sendAdmissionDecision($registration, $status)
    {
        // 1. Send Email
        if ($registration->email) {
            try {
                Mail::to($registration->email)->send(new AdmissionDecisionMail($registration, $status));
            } catch (\Exception $e) {
                Log::error("Failed to send admission email to {$registration->email}: " . $e->getMessage());
            }
        }

        // 2. Send SMS
        $this->sendSMS($registration->phone, $status, $registration);
    }

    /**
     * Mock SMS service that logs message content.
     */
    private function sendSMS($phone, $status, $registration)
    {
        $message = ($status === 'accepted') 
            ? "Hongera {$registration->first_name}! Ombi lako la kujiunga na St. Daniel limekubaliwa. Ankara ya ada ya maombi imetumwa kwenye portal yako. Tafadhali lipia ili kukamilisha usajili."
            : "Ndugu {$registration->first_name}, maombi yako ya kujiunga na St. Daniel yamefanyiwa kazi. Tafadhali ingia kwenye portal yako kwa taarifa zaidi.";

        // Log the SMS for verification
        Log::channel('sms')->info("To: {$phone} | Message: {$message}");
        
        // Also log to general log for visibility in dev
        Log::info("SMS SENT to {$phone}: {$message}");
    }
}
