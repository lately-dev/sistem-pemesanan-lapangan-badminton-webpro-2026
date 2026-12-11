@extends('layout.app')

@push('styles')
    <style>
        .header-beranda {
            background-image: 
                linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
                url('https://mahasiswa.poltekparprima.ac.id/uploads/ukm/1786427452_b9dd83c16ded455c6671.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
@endpush

@section('navbar')
    @include('layout.navbar')
@endsection

@section('content')
    <main class="bg-body-tertiary px-3 px-md-5 py-4">
        <div class="px-3">
            <div class="header-beranda container-fluid p-0 mb-4 bg-body-secondary rounded-3 position-relative text-white">
                <div class="p-5" style="z-index: 2">
                    <h1 class="fs-2 fw-bold">Pesan Lapangan Badminton</h1>
                    <p>Tersedia banyak lapangan untuk umum, untuk pemesanan silakan cek jadwal tersedia.</p>
                    <a href="{{ route('schedule') }}"><button class="btn btn-success px-4 py-2 fw-bold">Cek Jadwal</button></a>
                </div>
                <!--<img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR4SBKmpIAazOjz5xEGu9unjyjgqpSqdzaoqypA4giIhyemkPgEDWQwFng&s=10" class="img-fluid position-absolute top-0" alt="...">-->
            </div>            
        </div>

        
        <section class="container-fluid mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <h2 class="fs-4 fw-bold mb-0">Pilihan Lapangan</h2>
                {{--<div class="d-flex flex-wrap gap-2">
                    <input type="radio" class="btn-check" name="options-base" id="option5" autocomplete="off" checked>
                    <label class="btn" for="option5">Semua</label>

                    <input type="radio" class="btn-check" name="options-base" id="option6" autocomplete="off">
                    <label class="btn" for="option6">Tersedia</label>

                    <input type="radio" class="btn-check" name="options-base" id="option8" autocomplete="off">
                    <label class="btn" for="option8">Favorit</label>                    
                </div>--}}
            </div>

            
            <div class="row g-3">
                @forelse ($courts as $court)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card p-3 shadow-sm border-0 h-100">

                            @if ($court->image)
                                <img
                                    src="{{ $court->image }}"
                                    class="rounded"
                                    alt="{{ $court->name }}"
                                >
                            @else
                                <div class="bg-body-secondary rounded d-flex align-items-center justify-content-center"
                                    style="height: 180px;">
                                    <i class="bi bi-image fs-1 text-secondary"></i>
                                </div>
                            @endif

                            <div class="card-body px-1 pb-1">
                                <h5 class="card-title fw-bold">
                                    {{ $court->name }}
                                </h5>

                                <p class="card-text text-body-secondary">
                                    {{ $court->description ?? 'Belum ada deskripsi lapangan.' }}
                                </p>

                                <p class="fw-semibold mb-3">
                                    Rp{{ number_format($court->price_per_hour, 0, ',', '.') }}
                                    <span class="text-body-secondary fw-normal">/ jam</span>
                                </p>

                                @if ($court->is_available)
                                    <a href="{{ route('schedule') }}"
                                    class="btn btn-primary w-100">
                                        Cek ketersediaan
                                    </a>
                                @else
                                    <button class="btn btn-secondary w-100" disabled>
                                        Tidak tersedia
                                    </button>
                                @endif
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-secondary mb-0">
                            Belum ada lapangan yang terdaftar.
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="container-fluid mb-4">
            <h2 class="fs-4 fw-bold mb-3">Sewa Raket</h2>
            <div class="row g-3">
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="card p-3 shadow-sm border-0">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ1sgCbjAFeW6cha30i0Oo9taZMuwusskrtCHRbAIwcWsiUf2phwJn7RJTO&s=10" class="rounded" alt="...">
                        <div class="card-body px-1 pb-1">
                            <h5 class="card-title fw-bold">Raket 1</h5>
                            <p class="card-text text-body-secondary">Karpet vinyl standar BWF, penerangan LED.</p>
                            <a href="#" class="btn btn-primary w-100">Cek ketersediaan</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="card p-3 shadow-sm border-0">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQOFn6nPZkixgI9PygzM0H2v5T6s6d5l9G05fEntkNR_Q&s=10" class="rounded" alt="...">
                        <div class="card-body px-1 pb-1">
                            <h5 class="card-title fw-bold">Raket</h5>
                            <p class="card-text text-body-secondary">Karpet vinyl standar BWF, penerangan LED.</p>
                            <a href="#" class="btn btn-primary w-100">Cek ketersediaan</a>
                        </div>
                    </div>
                </div>                
            </div>
        </section>
        
        <section class="container-fluid mb-4">
            <h2 class="fs-4 fw-bold mb-3">Informasi GOR</h2>
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 fs-6 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <p class="m-0"><i class="bi bi-geo-alt-fill pe-2"></i>Jl. Olahraga No. 12, Jakarta</p>
                    <p class="m-0"><i class="bi bi-telephone-fill pe-2"></i>08123456789</p>
                    <p class="m-0"><i class="bi bi-clock-fill pe-2"></i></i>08.00 - 22.00 WIB</p>
                    <button class="btn btn-success"><i class="bi bi-whatsapp pe-3"></i>Hubungi via WhatsApp</button>
                </div>
            </div>
        </section>
  </main>
@endsection
