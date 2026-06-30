@extends('layouts.admin')

@section('title', 'Detail Menu')

@section('content')
<h1 class="page-title"><i class="fas fa-eye"></i> Detail Menu</h1>

<div class="card">
    <div class="card-header">
        <i class="fas fa-info-circle"></i> Informasi Menu
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                @if($menu->gambar)
                <img src="{{ asset('storage/' . $menu->gambar) }}" class="img-fluid rounded" alt="{{ $menu->nama_menu }}" onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                @else
                <img src="https://via.placeholder.com/400x300?text=No+Image" class="img-fluid rounded" alt="No Image">
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="200">ID Menu</th>
                        <td>{{ $menu->id_menu }}</td>
                    </tr>
                    <tr>
                        <th>Nama Menu</th>
                        <td><strong>{{ $menu->nama_menu }}</strong></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><span class="badge bg-info">{{ $menu->kategori }}</span></td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td><strong class="text-primary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $menu->deskripsi }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat Pada</th>
                        <td>{{ $menu->created_at->format('d F Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Diupdate</th>
                        <td>{{ $menu->updated_at->format('d F Y, H:i') }}</td>
                    </tr>
                </table>

                <div class="d-flex gap-2 mt-3">
                    <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <button class="btn btn-danger" onclick="deleteMenu({{ $menu->id }})">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                    <a href="{{ route('menus.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <form id="delete-form-{{ $menu->id }}" action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function deleteMenu(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data menu akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endpush
