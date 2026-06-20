@extends('layouts.app')

@section('title', 'Ubah Data Produk')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Ubah Produk</h4>
                
                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4 text-center">
                        <label class="form-label d-block fw-bold">Foto Produk Saat Ini</label>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="img-thumbnail mb-2" style="height: 150px;">
                        @else
                            <div class="p-4 border rounded mb-2 bg-light text-muted">Belum ada foto</div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Pilih foto baru jika ingin mengganti foto lama.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nama Produk</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Kategori Produk</label>
                        <select name="category" id="category" class="form-select" required>
                            <option value="Sembako Utama" {{ $product->category == 'Sembako Utama' ? 'selected' : '' }}>Sembako Utama</option>
                            <option value="Bumbu Dapur" {{ $product->category == 'Bumbu Dapur' ? 'selected' : '' }}>Bumbu Dapur</option>
                            <option value="Minuman" {{ $product->category == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                            <option value="Makanan Ringan" {{ $product->category == 'Makanan Ringan' ? 'selected' : '' }}>Makanan Ringan / Mie</option>
                            <option value="Alat Mandi & Cuci" {{ $product->category == 'Alat Mandi & Cuci' ? 'selected' : '' }}>Alat Mandi & Cuci</option>
                            <option value="Lainnya" {{ $product->category == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Harga Modal</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control format-rupiah" value="{{ number_format($product->purchase_price, 0, ',', '.') }}" required>
                                <input type="hidden" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Harga Jual</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control format-rupiah" value="{{ number_format($product->price, 0, ',', '.') }}" required>
                                <input type="hidden" name="price" value="{{ old('price', $product->price) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Stok</label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-5">
                        <a href="{{ route('products.index') }}" class="btn btn-light border w-50 fw-bold rounded-pill">Batal</a>
                        <button type="submit" class="btn btn-warning w-50 fw-bold rounded-pill text-dark shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Format Rupiah Real-time
    document.querySelectorAll('.format-rupiah').forEach(input => {
        input.addEventListener('keyup', function(e) {
            let val = this.value.replace(/\D/g, '');
            let hiddenInput = this.nextElementSibling;
            hiddenInput.value = val;
            this.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        });
    });
</script>
@endsection