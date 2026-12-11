<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\OperatingHour;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // 1. Validasi tanggal booking
        $request->validate([
            'date' => [
                'nullable',
                'date',
                'after_or_equal:today',
                'before_or_equal:' . today()->addDays(14)->toDateString(),
            ],
        ]);

        $selectedDate = Carbon::parse(
            $request->query('date', today()->toDateString())
        );

        // 2. Ambil seluruh lapangan
        $courts = Court::orderBy('id')->get();

        // 3. Ambil jam operasional berdasarkan hari
        $operatingHour = OperatingHour::where(
            'day_of_week',
            $selectedDate->dayOfWeek
        )->first();

        // 4. Ambil booking yang masih menghalangi slot
        $bookings = Booking::whereDate('booking_date', $selectedDate)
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
            ->get([
                'court_id',
                'start_time',
                'end_time',
                'status',
            ]);

        // 5. Hitung batas minimal jam mulai
        // Berlaku hanya untuk pemesanan hari ini
        if ($selectedDate->isToday()) {
            $earliestBookingTime = now()->addHour();

            // Bulatkan ke slot jam berikutnya
            $minimumStart = $earliestBookingTime->copy()
                ->startOfHour();

            if ($minimumStart->lt($earliestBookingTime)) {
                $minimumStart->addHour();
            }

            $minimumStartTime = $minimumStart->format('H:i');
        } else {
            $minimumStartTime = $operatingHour
                ? substr($operatingHour->open_time, 0, 5)
                : null;
        }

        // 6. Ambil tarif raket
        $racketPrice = Setting::where(
            'key',
            'racket_price'
        )->value('value') ?? 0;

        // 7. Kirim data ke Blade
        return view('schedule', compact(
            'courts',
            'bookings',
            'operatingHour',
            'selectedDate',
            'minimumStartTime',
            'racketPrice'
        ));
    }
}
