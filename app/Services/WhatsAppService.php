<?php

namespace App\Services;

use App\Models\NotificationLog;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public static function send(string $targetPhone, string $message, ?int $guestId = null): NotificationLog
    {
        $token = env('FONNTE_TOKEN');
        $status = 'SIMULATED_SENT';

        if (!empty($token)) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->timeout(5)->post('https://api.fonnte.com/send', [
                    'target' => $targetPhone,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

                $status = $response->successful() ? 'DELIVERED_API' : 'FAILED_API';
            } catch (\Exception $e) {
                $status = 'ERROR_TIMEOUT';
            }
        }

        return NotificationLog::create([
            'guest_id' => $guestId,
            'recipient_phone' => $targetPhone,
            'message_payload' => $message,
            'dispatch_status' => $status,
            'sent_at' => now(),
        ]);
    }
}