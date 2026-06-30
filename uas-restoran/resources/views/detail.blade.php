@extends('layouts.app')

@section('title', $menu->nama_menu)

@section('content')
<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active">{{ $menu->nama_menu }}</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    @if($menu->gambar)
                    <img src="{{ asset('storage/' . $menu->gambar) }}" class="img-fluid rounded" alt="{{ $menu->nama_menu }}" onerror="this.src='https://via.placeholder.com/500x400?text=No+Image'">
                    @else
                    <img src="https://via.placeholder.com/500x400?text={{ urlencode($menu->nama_menu) }}" class="img-fluid rounded" alt="{{ $menu->nama_menu }}">
                    @endif
                </div>
                <div class="col-md-7">
                    <h2 class="mb-3">{{ $menu->nama_menu }}</h2>
                    <span class="badge-kategori mb-3 d-inline-block">{{ $menu->kategori }}</span>
                    
                    <div class="mb-4">
                        <h4 class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h4>
                    </div>

                    <div class="mb-4">
                        <h5><i class="fas fa-info-circle"></i> Deskripsi</h5>
                        <p class="text-muted">{{ $menu->deskripsi }}</p>
                    </div>

                    <div class="mb-4">
                        <h5><i class="fas fa-tag"></i> Informasi Produk</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>ID Menu</strong></td>
                                <td>: {{ $menu->id_menu }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori</strong></td>
                                <td>: {{ $menu->kategori }}</td>
                            </tr>
                            <tr>
                                <td><strong>Harga</strong></td>
                                <td>: Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-arrow-left"></i> Kembali ke Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Lainnya -->
    <div class="mt-5">
        <h3 class="mb-4">Menu Lainnya</h3>
        <div class="row">
            @php
                $otherMenus = App\Models\Menu::where('id', '!=', $menu->id)->take(4)->get();
            @endphp
            @foreach($otherMenus as $other)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    @if($other->gambar)
                    <img src="{{ asset('storage/' . $other->gambar) }}" class="card-img-top" alt="{{ $other->nama_menu }}" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                    @else
                    <img src="https://via.placeholder.com/300x200?text={{ urlencode($other->nama_menu) }}" class="card-img-top" alt="{{ $other->nama_menu }}">
                    @endif
                    <div class="card-body">
                        <h6 class="card-title">{{ $other->nama_menu }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price" style="font-size: 1.2rem;">Rp {{ number_format($other->harga, 0, ',', '.') }}</span>
                            <a href="{{ route('menu.show', $other->id) }}" class="btn btn-primary btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
