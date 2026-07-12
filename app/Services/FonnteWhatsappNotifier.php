<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Sends admin notifications over WhatsApp via the Fonnte gateway
 * (https://fonnte.com/). Failures are logged, never thrown, so a
 * WhatsApp outage can't block a customer's booking from succeeding.
 */
class FonnteWhatsappNotifier
{
    private const ENDPOINT = 'https://api.fonnte.com/send';

    public function notifyAdminOfNewBooking(Booking $booking): void
    {
        $token = config('services.fonnte.token');
        $adminNumber = config('services.fonnte.admin_number');

        if (! $token || ! $adminNumber) {
            Log::warning('Fonnte WhatsApp notification skipped: FONNTE_TOKEN or FONNTE_ADMIN_NUMBER not configured.');
            return;
        }

        $booking->loadMissing(['service', 'barber']);

        $message = $this->buildMessage($booking);

        try {
            $response = Http::timeout(5)
                ->withHeaders(['Authorization' => $token])
                ->asForm()
                ->post(self::ENDPOINT, [
                    'target' => $adminNumber,
                    'message' => $message,
                ]);

            if (! $response->successful()) {
                Log::error('Fonnte WhatsApp notification failed.', [
                    'booking_id' => $booking->id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Fonnte WhatsApp notification threw an exception.', [
                'booking_id' => $booking->id,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function buildMessage(Booking $booking): string
    {
        $serviceName = $booking->service->name ?? '-';
        $barberName = $booking->barber->name ?? 'Siapa saja';
        $date = $booking->appointment_date instanceof \DateTimeInterface
            ? $booking->appointment_date->format('d-m-Y')
            : $booking->appointment_date;

        return implode("\n", [
            'BOOKING BARU - STUDIO GROOMING',
            '',
            "Layanan: {$serviceName}",
            "Barber: {$barberName}",
            "Tanggal: {$date}",
            "Waktu: {$booking->start_time} - {$booking->end_time}",
            '',
            "Nama: {$booking->customer_name}",
            "Telepon: {$booking->customer_phone}",
        ]);
    }
}
