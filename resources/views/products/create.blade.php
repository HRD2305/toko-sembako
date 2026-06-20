@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-plus-circle-fill text-success fs-3"></i>
                    <h4 class="fw-bold mb-0">Tambah Produk Baru</h4>
                </div>
                
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Foto Produk</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal ukuran: 2MB</small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nama Produk</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Beras Rojo Lele 5kg" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Kategori Produk</label>
                        <select name="category" id="category" class="form-select" required>
                            <option value="Lainnya">-- Pilih Kategori --</option>
                            <option value="Sembako Utama">Sembako Utama</option>
                            <option value="Bumbu Dapur">Bumbu Dapur</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Makanan Ringan">Makanan Ringan / Mie</option>
                            <option value="Alat Mandi & Cuci">Alat Mandi & Cuci</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Harga Modal</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control format-rupiah" placeholder="0" required>
                                <input type="hidden" name="purchase_price" value="{{ old('purchase_price') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Harga Jual</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control format-rupiah" placeholder="0" required>
                                <input type="hidden" name="price" value="{{ old('price') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Stok</label>
                            <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" required>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-5">
                        <a href="{{ route('products.index') }}" class="btn btn-light border w-50 fw-bold rounded-pill">Batal</a>
                        <button type="submit" class="btn btn-success w-50 fw-bold rounded-pill shadow-sm">Simpan Produk</button>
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
            hiddenInput.value = val; // Set angka asli ke input hidden
            this.value = val.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        });
    });

    // Otomatis pilih kategori
    document.getElementById('name').addEventListener('input', function() {
        let name = this.value.toLowerCase();
        let categorySelect = document.getElementById('category');

        const rules = [
            { keywords: ['beras', 'minyak', 'gula', 'telur', 'tepung', 'mentega', 'margarin', 'sagu'], cat: 'Sembako Utama' },
            { keywords: ['garam', 'kecap', 'saus', 'sambal', 'masako', 'royco', 'lada', 'bumbu', 'bawang', 'terasi'], cat: 'Bumbu Dapur' },
            { keywords: ['kopi', 'teh', 'susu', 'air', 'aqua', 'pucuk', 'sirup', 'pucuk'], cat: 'Minuman' },
            { keywords: ['mie', 'indomie', 'sedap', 'snack', 'biskuit', 'wafer', 'roti', 'keripik'], cat: 'Makanan Ringan' },
            { keywords: ['sabun', 'shampo', 'sampo', 'rinso', 'soklin', 'odol', 'sikat', 'sunlight', 'daya'], cat: 'Alat Mandi & Cuci' }
        ];

        for (let rule of rules) {
            if (rule.keywords.some(k => name.includes(k))) {
                categorySelect.value = rule.cat;
                break;
            }
        }
    });
</script>
@endsection