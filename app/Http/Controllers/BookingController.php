<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;
use App\Models\Barber;
use App\Models\Booking;
use App\Services\FonnteWhatsappNotifier;

class BookingController extends Controller
{
    // Business hours: open 09:00, close 22:00. Kept here alongside the
    // matching JS constants in resources/js/app.js (OPEN_MINUTES /
    // CLOSE_MINUTES) - both must stay in sync.
    private const OPEN_TIME = '09:00';
    private const CLOSE_TIME = '22:00';

    public function __construct(private FonnteWhatsappNotifier $whatsappNotifier)
    {
    }

    public function create()
    {
        $services = Service::all();
        $barbers = Barber::all();
        return view('frontend.book', compact('services', 'barbers'));
    }

    /** Existing bookings for a barber on a date, so the frontend can grey out taken time slots. */
    public function availability(Request $request)
    {
        $validated = $request->validate([
            'barber_id' => 'required|exists:barbers,id',
            'date' => 'required|date',
        ]);

        $bookings = Booking::where('barber_id', $validated['barber_id'])
            ->where('appointment_date', $validated['date'])
            ->get(['start_time', 'end_time']);

        return response()->json([
            'bookings' => $bookings->map(fn ($booking) => [
                'start' => substr($booking->start_time, 0, 5),
                'end' => substr($booking->end_time, 0, 5),
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'barber_id' => 'required|exists:barbers,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => ['required', 'date_format:H:i', 'after_or_equal:' . self::OPEN_TIME, 'before_or_equal:21:00'],
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
        ], [
            'service_id.required' => 'Pilihan layanan wajib diisi.',
            'service_id.exists' => 'Layanan yang dipilih tidak valid.',
            'barber_id.required' => 'Pilihan barber wajib diisi.',
            'barber_id.exists' => 'Barber yang dipilih tidak valid.',
            'appointment_date.required' => 'Tanggal sesi wajib diisi.',
            'appointment_date.after_or_equal' => 'Tanggal sesi tidak boleh di masa lalu.',
            'start_time.required' => 'Waktu sesi wajib diisi.',
            'start_time.after_or_equal' => 'Jam buka mulai pukul 09:00.',
            'start_time.before_or_equal' => 'Booking terakhir pukul 21:00.',
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'customer_phone.required' => 'Nomor telepon wajib diisi.',
        ]);

        $service = Service::find($validated['service_id']);
        $duration = $service->duration ?? 60;

        $startTime = \Carbon\Carbon::createFromFormat('H:i', $validated['start_time']);
        $endTime = $startTime->copy()->addMinutes($duration);

        if ($endTime->format('H:i') > self::CLOSE_TIME) {
            return back()
                ->withErrors(['start_time' => 'Durasi layanan ini tidak muat sebelum jam tutup (22:00). Silakan pilih jam yang lebih awal.'])
                ->withInput();
        }

        $validated['end_time'] = $endTime->format('H:i');

        // Re-check on the server too: the frontend already hides taken
        // slots, but this guards against a stale page or two people
        // booking the same barber/time at once.
        $hasConflict = Booking::where('barber_id', $validated['barber_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        if ($hasConflict) {
            return back()
                ->withErrors(['start_time' => 'Jam yang dipilih baru saja dibooking orang lain. Silakan pilih jam lain.'])
                ->withInput();
        }

        $booking = Booking::create($validated);

        $this->whatsappNotifier->notifyAdminOfNewBooking($booking);

        return redirect()->route('book.success');
    }

    public function success()
    {
        return view('frontend.success');
    }
}
