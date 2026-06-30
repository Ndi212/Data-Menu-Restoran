@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="page-title"><i class="fas fa-home"></i> Dashboard</h1>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Menu</p>
                        <h3>{{ $totalMenu }}</h3>
                    </div>
                    <div>
                        <i class="fas fa-book-open fa-3x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card" style="border-left-color: #28a745;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Jumlah Kategori</p>
                        <h3>{{ $totalKategori }}</h3>
                    </div>
                    <div>
                        <i class="fas fa-tags fa-3x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card" style="border-left-color: #ffc107;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Menu Terbaru</p>
                        <h3>{{ $menuTerbaru->count() }}</h3>
                    </div>
                    <div>
                        <i class="fas fa-clock fa-3x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bolt"></i> Quick Actions
            </div>
            <div class="card-body">
                <a href="{{ route('menus.create') }}" class="btn btn-primary me-2">
                    <i class="fas fa-plus"></i> Tambah Menu Baru
                </a>
                <a href="{{ route('menus.index') }}" class="btn btn-info me-2">
                    <i class="fas fa-list"></i> Lihat Semua Menu
                </a>
                <a href="{{ route('export.pdf') }}" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Menu Terbaru -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-clock"></i> Menu Terbaru
            </div>
            <div class="card-body">
                @if($menuTerbaru->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID Menu</th>
                                <th>Gambar</th>
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menuTerbaru as $menu)
                            <tr>
                                <td>{{ $menu->id_menu }}</td>
                                <td>
                                    @if($menu->gambar)
                                    <img src="{{ asset('storage/' . $menu->gambar) }}" width="50" class="rounded" alt="{{ $menu->nama_menu }}" onerror="this.src='https://via.placeholder.com/50'">
                                    @else
                                    <img src="https://via.placeholder.com/50" width="50" class="rounded" alt="No Image">
                                    @endif
                                </td>
                                <td>{{ $menu->nama_menu }}</td>
                                <td><span class="badge bg-info">{{ $menu->kategori }}</span></td>
                                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('menus.show', $menu->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-center text-muted">Belum ada menu.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Welcome Message -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h5><i class="fas fa-info-circle"></i> Selamat Datang, {{ Auth::user()->username }}!</h5>
            <p class="mb-0">Anda login sebagai Administrator. Gunakan menu di sidebar untuk mengelola data restoran.</p>
        </div>
    </div>
</div>
@endsection
