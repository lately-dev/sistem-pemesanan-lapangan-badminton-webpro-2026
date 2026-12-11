
@extends('layout.app')

@section('title', 'Pembayaran - BookBadmin')

@push('styles')
    @vite('resources/css/schedule.css')
@endpush

@section('navbar')
    @include('layout.navbar')
@endsection

@section('content')
<main class="bg-body-tertiary px-3 px-md-5 py-4">
    <div class="container-fluid d-flex align-items-center gap-2">
        <a href="{{ route('schedule') }}" class="text-reset text-decoration-none"><h2 class="mb-4 text-secondary">Jadwal</h2></a>
        <h1 class="mb-4">> Pembayaran</h1>
    </div>

    <section class="container-fluid d-flex flex-column flex-lg-row align-items-start mb-4 gap-3">

        <div class="modal fade" id="imagePopup" tabindex="-1" aria-labelledby="imagePopupLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="imagePopupLabel"> Gambar {{ $booking->court->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body text-center">
                        <img src="{{ $booking->court->image }}" id="selectedCourtImage" class="img-fluid rounded" alt="Gambar {{ $booking->court->name }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="w-100" style="min-width: 0;">
            <div class="card mb-3 shadow-sm">
                <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
                    <div>
                        <h5 class="fw-bold mb-1">
                            {{ $booking->court->name }}
                        </h5>

                        <p class="text-secondary mb-0">
                            {{ $booking->court->description ?? 'Tidak ada deskripsi lapangan.' }}
                        </p>
                    </div>

                    <button class="btn btn-outline-success" type="button" data-bs-toggle="modal" data-bs-target="#imagePopup">
                        <i class="bi bi-image me-2"></i>
                        Lihat gambar
                    </button>
                </div>
            </div>
        </div>

        <div class="card shadow-sm w-100" style="max-width: 24rem;">
            <div class="card-body p-4">
                <h5 class="fw-bold">Ringkasan Pemesanan</h5>

                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Lapangan</span>
                        <span class="fw-semibold">{{ $booking->court->name }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Tanggal</span>
                        <span class="fw-semibold">
                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Mulai</span>
                        <span class="fw-semibold">{{ substr($booking->start_time, 0, 5) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Selesai</span>
                        <span class="fw-semibold">{{ substr($booking->end_time, 0, 5) }}</span>
                    </div>
                </div>

                <hr>

                <h5 class="fw-bold">Total Pembayaran</h5>
                <h2 class="text-success fw-bold text-end">
                    Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                </h2>

                <span class="badge text-bg-warning mb-3">
                    Menunggu Pembayaran
                </span>

                <p class="small text-secondary mb-0">
                    Silakan lakukan pembayaran menggunakan QRIS dan unggah bukti
                    pembayaran untuk melanjutkan proses pemesanan.
                </p>

                <button type="submit" class="btn btn-success w-100 mt-4" id="btn_booking">
                    Pesan
                </button>
            </div>
        </div>
    </section>
</main>
@endsection
