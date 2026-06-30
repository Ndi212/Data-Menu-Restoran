@extends('layouts.admin')

@section('title', 'Data Menu')

@section('content')
<h1 class="page-title"><i class="fas fa-book-open"></i> Data Menu</h1>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list"></i> Daftar Menu Restoran</span>
        <a href="{{ route('menus.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus"></i> Tambah Menu
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="menuTable" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Menu</th>
                        <th>Gambar</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $key => $menu)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $menu->id_menu }}</td>
                        <td>
                            @if($menu->gambar)
                            <img src="{{ asset('storage/' . $menu->gambar) }}" width="60" class="rounded" alt="{{ $menu->nama_menu }}" onerror="this.src='https://via.placeholder.com/60'">
                            @else
                            <img src="https://via.placeholder.com/60" width="60" class="rounded" alt="No Image">
                            @endif
                        </td>
                        <td>{{ $menu->nama_menu }}</td>
                        <td><span class="badge bg-info">{{ $menu->kategori }}</span></td>
                        <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>{{ Str::limit($menu->deskripsi, 50) }}</td>
                        <td>
                            <a href="{{ route('menus.show', $menu->id) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-danger" onclick="deleteMenu({{ $menu->id }})" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                            <form id="delete-form-{{ $menu->id }}" action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#menuTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
            },
            "pageLength": 10,
            "order": [[0, 'asc']]
        });
    });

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
