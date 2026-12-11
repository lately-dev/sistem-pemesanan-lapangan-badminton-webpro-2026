<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

use App\Models\Booking;
use App\Models\Court;
use App\Models\OperatingHour;
use App\Models\Setting;

class BookingController extends Controller
{
        public function store(Request $request)
    {
        // Validasi input dasar
        $validated = $request->validate([
            'court_id' => ['required', 'exists:courts,id'],
            'booking_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . today()->addDays(14)->toDateString(),
            ],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'racket_quantity' => [
                'nullable',
                'integer',
                'min:0',
                'max:10',
            ],
        ]);

        // Proses booking dalam database transaction
        $booking = DB::transaction(function () use ($validated) {

            // Ambil dan kunci data lapangan
            $court = Court::whereKey($validated['court_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa status lapangan
            if (!$court->is_available) {
                throw ValidationException::withMessages([
                    'court_id' => 'Lapangan sedang tidak tersedia.',
                ]);
            }

            // Periksa jam operasional
            $date = Carbon::parse($validated['booking_date']);

            $operatingHour = OperatingHour::where(
                'day_of_week',
                $date->dayOfWeek
            )->first();

            if (!$operatingHour || !$operatingHour->is_open) {
                throw ValidationException::withMessages([
                    'booking_date' => 'Tempat tidak beroperasi pada tanggal tersebut.',
                ]);
            }

            // Konversi waktu booking
            $start = Carbon::parse(
                $date->toDateString() . ' ' . $validated['start_time']
            );

            $end = Carbon::parse(
                $date->toDateString() . ' ' . $validated['end_time']
            );

            $open = Carbon::parse(
                $date->toDateString() . ' ' . $operatingHour->open_time
            );

            $close = Carbon::parse(
                $date->toDateString() . ' ' . $operatingHour->close_time
            );

            // Periksa batas jam operasional
            if ($start->lt($open) || $end->gt($close)) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal berada di luar jam operasional.',
                ]);
            }

            // Periksa durasi booking
            $durationMinutes = ($end->getTimestamp() - $start->getTimestamp()) / 60;

            if (
                $durationMinutes < 60 ||
                $durationMinutes > 240 ||
                $durationMinutes % 60 !== 0
            ) {
                throw ValidationException::withMessages([
                    'end_time' => 'Durasi booking harus 1 sampai 4 jam.',
                ]);
            }

            // Pastikan waktu mengikuti interval jadwal
            $minutesFromOpening = (
                $start->getTimestamp() - $open->getTimestamp()
            ) / 60;

            if ($minutesFromOpening % 60 !== 0) {
                throw ValidationException::withMessages([
                    'start_time' => 'Waktu mulai tidak sesuai interval jadwal.',
                ]);
            }

            // Periksa minimal pemesanan 1 jam sebelumnya
            if ($date->isToday()) {
                $earliest = now()->addHour();

                $minimumStart = $earliest->copy()->startOfHour();

                if ($minimumStart->lt($earliest)) {
                    $minimumStart->addHour();
                }

                if ($start->lt($minimumStart)) {
                    throw ValidationException::withMessages([
                        'start_time' => 'Pemesanan harus dilakukan minimal 1 jam sebelum waktu bermain.',
                    ]);
                }
            }

            // Periksa bentrok dengan booking lain
            $conflictingBooking = Booking::where(
                'court_id',
                $court->id
            )
                ->whereDate('booking_date', $date->toDateString())
                ->where(function ($query) {
                    $query->whereIn('status', [
                        'pending_verification',
                        'confirmed',
                    ])
                    ->orWhere(function ($query) {
                        $query->where('status', 'pending_payment')
                            ->where('payment_deadline', '>', now());
                    });
                })
                ->whereTime('start_time', '<', $end->format('H:i:s'))
                ->whereTime('end_time', '>', $start->format('H:i:s'))
                ->exists();

            if ($conflictingBooking) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal tersebut sudah dipesan. Silakan pilih waktu lain.',
                ]);
            }

            // Hitung harga
            $totalHours = $durationMinutes / 60;

            $racketQuantity = $validated['racket_quantity'] ?? 0;

            $racketPricePerHour = (float) (
                Setting::where('key', 'racket_price')->value('value') ?? 0
            );

            $courtPrice = $court->price_per_hour * $totalHours;

            $racketTotal = $racketPricePerHour
                * $racketQuantity
                * $totalHours;

            $totalPrice = $courtPrice + $racketTotal;

            // Simpan booking
            return Booking::create([
                'customer_id' => auth('customer')->id(),
                'court_id' => $court->id,
                'booking_date' => $date->toDateString(),
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'racket_quantity' => $racketQuantity,
                'court_price' => $courtPrice,
                'racket_price' => $racketTotal,
                'total_price' => $totalPrice,
                'status' => 'pending_payment',

                // Batas pembayaran 15 menit
                'payment_deadline' => now()->addMinutes(15),
            ]);
        });

        return redirect()->route('booking.payment', $booking->id);
    }

    // Menampilkan halaman pembayaran
    public function payment(Booking $booking)
    {
        abort_if(
            $booking->customer_id != auth('customer')->id(),
            403
        );

        $booking->load('court');

        return view('payment', compact('booking'));
    }

}
