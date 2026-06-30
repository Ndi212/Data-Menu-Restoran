@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
<h1 class="page-title"><i class="fas fa-edit"></i> Edit Menu</h1>

<div class="card">
    <div class="card-header">
        <i class="fas fa-edit"></i> Form Edit Menu
    </div>
    <div class="card-body">
        <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="id_menu" class="form-label">ID Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('id_menu') is-invalid @enderror" id="id_menu" name="id_menu" value="{{ old('id_menu', $menu->id_menu) }}" placeholder="Contoh: MN001" required>
                        @error('id_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_menu') is-invalid @enderror" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                        @error('nama_menu')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Makanan Utama" {{ old('kategori', $menu->kategori) == 'Makanan Utama' ? 'selected' : '' }}>Makanan Utama</option>
                            <option value="Makanan Ringan" {{ old('kategori', $menu->kategori) == 'Makanan Ringan' ? 'selected' : '' }}>Makanan Ringan</option>
                            <option value="Minuman" {{ old('kategori', $menu->kategori) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                            <option value="Dessert" {{ old('kategori', $menu->kategori) == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                        </select>
                        @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga', $menu->harga) }}" required>
                        @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Menu</label>
                @if($menu->gambar)
                <div class="mb-2">
                    <label class="form-label">Gambar Saat Ini:</label><br>
                    <img src="{{ asset('storage/' . $menu->gambar) }}" width="150" class="img-thumbnail" alt="{{ $menu->nama_menu }}" onerror="this.src='https://via.placeholder.com/150'">
                </div>
                @endif
                <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/jpg,image/jpeg,image/png">
                @error('gambar')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal: 2MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                
                <div class="mt-2">
                    <img id="preview" src="#" alt="Preview" style="display: none; max-width: 200px; border-radius: 10px;" class="img-thumbnail">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('menus.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview gambar
    document.getElementById('gambar').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('preview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
