
@extends('layout.app')

@section('title', 'Jadwal - BookBadmin')

@push('styles')
    @vite('resources/css/schedule.css')
@endpush

@section('navbar')
    @include('layout.navbar')
@endsection

@section('content')
<main class="bg-body-tertiary px-3 px-md-5 py-4">
    <div class="container-fluid">
        <h1 class="mb-4">Jadwal</h1>
    </div>

    <section class="container-fluid d-flex flex-column flex-lg-row align-items-start mb-4 gap-3">

        <div class="modal fade" id="imagePopup" tabindex="-1"aria-labelledby="imagePopupLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="imagePopupLabel">Gambar Lapangan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body text-center">
                        <img src="" id="selectedCourtImage" class="img-fluid rounded" alt="Gambar lapangan">
                    </div>
                </div>
            </div>
        </div>

        <div class="w-100" style="min-width: 0;">
            <div class="card mb-3 shadow-sm">
                <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                    <div>
                        <h5 class="fw-bold" id="selectedCourtName">Pilih lapangan</h5>
                        <p class="text-secondary mb-0" id="selectedCourtDescription">
                            Pilih lapangan untuk melihat informasi.
                        </p>
                    </div>
                    <button class="btn btn-outline-success" id="btn_view_image" data-bs-toggle="modal" data-bs-target="#imagePopup"disabled>
                        <i class="bi bi-image me-2"></i> Lihat gambar
                    </button>
                </div>
            </div>

            <div class="card mb-3 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Jadwal Tersedia</h5>
                    
                    <form method="GET" action="{{ route('schedule') }}" class="mb-3">
                        <label for="scheduleDate" class="form-label">Tanggal Jadwal</label>

                        <input type="date"  class="form-control" id="scheduleDate" name="date"
                            value="{{ $selectedDate->toDateString() }}"
                            min="{{ today()->toDateString() }}"
                            max="{{ today()->addDays(14)->toDateString() }}"
                            onchange="this.form.submit()"
                        >
                    </form>
            
                    <div class="table-responsive">
                        <table class="table text-center align-middle"style="min-width: 50rem">
                            <thead>
                                <tr>
                                    <th>Jam</th>

                                    @foreach ($courts as $court)
                                        <th>{{ $court->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody id="scheduleBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm w-100" style="max-width: 24rem;">
            <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                @csrf
                
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Isi Data Pesanan</h5>


                    <div class="mb-3">
                        <label for="court_available" class="form-label">
                            Pilih Lapangan
                        </label>

                        <select class="form-select" id="court_available" name="court_id">
                            @foreach ($courts as $court)
                                <option
                                    value="{{ $court->id }}"
                                    data-price="{{ $court->price_per_hour }}"
                                    data-name="{{ $court->name }}"
                                    data-description="{{ $court->description }}"
                                    @disabled(!$court->is_available)
                                >
                                    {{ $court->name }}
                                    @if (!$court->is_available)
                                        (Tidak tersedia)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="date_book" class="form-label">
                            Tanggal Booking
                        </label>

                        <input type="date" class="form-control" id="date_book" name="booking_date"
                            value="{{ $selectedDate->toDateString() }}"
                            min="{{ today()->toDateString() }}"
                            max="{{ today()->addDays(14)->toDateString() }}"
                            readonly
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Rentang Waktu
                            <i class="bi bi-info-circle text-secondary ms-1" data-bs-toggle="tooltip" data-bs-placement="top"
                                data-bs-title="Pemesanan harus dilakukan minimal 1 jam sebelum waktu bermain, dengan durasi maksimal 4 jam.">
                            </i>
                        </label>

                        <div class="d-flex gap-2">
                            <select class="form-select" id="time_start" name="start_time">
                                <option value="">Jam mulai</option>
                            </select>

                            <select class="form-select" id="time_end" name="end_time">
                                <option value="">Jam selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="racket_quantity" class="form-label">
                            Jumlah Raket
                        </label>

                        <input type="number" class="form-control" id="racket_quantity" name="racket_quantity" value="0" min="0" max="10">
                    </div>
                </div>

                <hr class="m-0">

                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <p class="text-secondary">Total Jam</p>
                        <p id="total_hours">0 jam</p>
                    </div>

                    <div class="d-flex justify-content-between">
                        <p class="text-secondary">Sewa Lapangan</p>
                        <p id="court_total">Rp0</p>
                    </div>

                    <div class="d-flex justify-content-between">
                        <p class="text-secondary">Sewa Raket</p>
                        <p id="racket_total">Rp0</p>
                    </div>

                    <hr>

                    <p class="text-secondary mb-1">Total Bayar</p>
                    <h2 class="text-end mb-4" id="total_price">
                        Rp0
                    </h2>

                    @auth('customer')
                        <button type="submit" class="btn btn-success w-100" id="btn_booking">
                            Lanjut ke Pembayaran
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary w-100">
                            Login untuk Memesan
                        </a>
                    @endauth

                    <p id="bookingFeedback" class="small text-danger mt-2 mb-0">
                            @if ($errors->any())
                                {{ $errors->first() }}
                            @endif
                    </p>

                    
                </div>
            </form>
        </div>
    </section>
</main>
@endsection

@push('scripts')
    <script>
        window.scheduleData = {
            courts: {{ Illuminate\Support\Js::from($courts->map(fn($court) => [
                'id' => $court->id,
                'name' => $court->name,
                'description' => $court->description,
                'price' => (float) $court->price_per_hour,
                'available' => (bool) $court->is_available,
                'image' => $court->image,
            ])) }},

            bookings: {{ Illuminate\Support\Js::from($bookings->map(fn($booking) => [
                'court_id' => $booking->court_id,
                'start_time' => substr($booking->start_time, 0, 5),
                'end_time' => substr($booking->end_time, 0, 5),
            ])) }},

            openTime: {{ Illuminate\Support\Js::from($operatingHour?->open_time ? substr($operatingHour->open_time, 0, 5) : null) }},
            closeTime: {{ Illuminate\Support\Js::from($operatingHour?->close_time ? substr($operatingHour->close_time, 0, 5) : null) }},
            isOpen: {{ Illuminate\Support\Js::from((bool) ($operatingHour?->is_open ?? false)) }},
            minimumStart: {{ Illuminate\Support\Js::from($minimumStartTime) }},
            racketPrice: {{ Illuminate\Support\Js::from((float) $racketPrice) }}
        };
    </script>
@endpush