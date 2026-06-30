@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1><i class="fas fa-utensils"></i> Selamat Datang di Restoran Sedap</h1>
        <p>Nikmati Hidangan Terbaik dengan Cita Rasa yang Tak Terlupakan</p>
        <a href="#menu" class="btn btn-light btn-lg">
            <i class="fas fa-book-open"></i> Lihat Menu
        </a>
    </div>
</section>

<!-- Tentang Restoran -->
<section id="tentang" class="about-section">
    <div class="container">
        <h2 class="section-title">Tentang Kami</h2>
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4>Restoran Terpercaya Sejak 2020</h4>
                <p>Restoran Sedap adalah tempat yang sempurna untuk menikmati berbagai hidangan berkualitas dengan cita rasa autentik. Kami menggunakan bahan-bahan segar dan resep tradisional yang telah diwariskan turun-temurun.</p>
                <p>Dengan suasana yang nyaman dan pelayanan yang ramah, kami berkomitmen untuk memberikan pengalaman kuliner terbaik bagi setiap pelanggan kami.</p>
            </div>
            <div class="col-md-6 text-center">
                <i class="fas fa-store" style="font-size: 10rem; color: var(--primary-color);"></i>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Menu -->
<section id="menu" class="container">
    <h2 class="section-title">Menu Terbaru Kami</h2>
    
    @if($menus->count() > 0)
    <div class="row">
        @foreach($menus as $menu)
        <div class="col-md-4 col-lg-3 mb-4">
            <div class="card h-100">
                @if($menu->gambar)
                <img src="{{ asset('storage/' . $menu->gambar) }}" class="card-img-top" alt="{{ $menu->nama_menu }}" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                @else
                <img src="https://via.placeholder.com/300x200?text={{ urlencode($menu->nama_menu) }}" class="card-img-top" alt="{{ $menu->nama_menu }}">
                @endif
                <div class="card-body">
                    <span class="badge-kategori">{{ $menu->kategori }}</span>
                    <h5 class="card-title mt-2">{{ $menu->nama_menu }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($menu->deskripsi, 50) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                        <a href="{{ route('menu.show', $menu->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-info-circle"></i> Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle"></i> Belum ada menu tersedia.
    </div>
    @endif
</section>

<!-- Keunggulan -->
<section class="container my-5">
    <h2 class="section-title">Mengapa Memilih Kami?</h2>
    <div class="row text-center">
        <div class="col-md-3">
            <div class="card p-4">
                <i class="fas fa-leaf" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Bahan Segar</h5>
                <p class="text-muted">Kami menggunakan bahan-bahan segar setiap hari</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4">
                <i class="fas fa-award" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Kualitas Terjamin</h5>
                <p class="text-muted">Cita rasa yang konsisten dan berkualitas tinggi</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4">
                <i class="fas fa-clock" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Pelayanan Cepat</h5>
                <p class="text-muted">Proses pemesanan yang efisien dan cepat</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4">
                <i class="fas fa-smile" style="font-size: 3rem; color: var(--primary-color);"></i>
                <h5 class="mt-3">Ramah & Nyaman</h5>
                <p class="text-muted">Suasana yang nyaman dan pelayanan ramah</p>
            </div>
        </div>
    </div>
</section>
@endsection
