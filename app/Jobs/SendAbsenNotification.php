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
        public ?string $parentPhoneNumber,
        public string $status, // 'tepat waktu' | 'terlambat'
    ) {}

    public function handle(): void
    {
        $token = config('services.fonnte.token');

        if (!$token) {
            Log::warning('Fonnte token not configured, skipping WhatsApp notification.');
            return;
        }

        if (!$this->parentPhoneNumber) {
            Log::warning("No parent phone number on file for {$this->studentName}, skipping WhatsApp notification.");
            return;
        }

        $statusLabel = strtolower($this->status) === 'terlambat' ? 'Terlambat' : 'Tepat Waktu';

        $message = "Presensi masuk baru:\n"
            . "Nama: {$this->studentName}\n"
            . "Jam: {$this->time}\n"
            . "Status: {$statusLabel}";

        $response = Http::withHeaders([
            'Authorization' => $token,
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target'  => $this->parentPhoneNumber,
            'message' => $message,
        ]);

        if (!$response->successful()) {
            Log::error('Fonnte WhatsApp notification failed', [
                'student' => $this->studentName,
                'status'  => $response->status(),
                'body'    => $response->body(),
            ]);
        }
    }
}