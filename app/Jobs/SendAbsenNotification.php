<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendAbsenNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = 10;

    public function __construct(
        public string $studentName,
        public string $time,
    ) {}

    public function handle(): void
    {
        $token = config('services.fonnte.token');
        $adminNumber = config('services.fonnte.admin_number');

        if (!$token || !$adminNumber) {
            Log::warning('Fonnte token or admin number not configured, skipping WhatsApp notification.');
            return;
        }

        $message = "Presensi masuk baru:\n"
            . "Nama: {$this->studentName}\n"
            . "Jam: {$this->time}";

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target'  => $adminNumber,
            'message' => $message,
        ]);

        if (!$response->successful()) {
            Log::error('Fonnte WhatsApp notification failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
        }
    }
}