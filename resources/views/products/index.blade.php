@extends('layouts.app')

@section('title', 'Etalase Produk Sembako')

@section('content')
<div class="mt-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-bag-heart text-danger"></i> Etalase Produk</h2>
        
        @auth
            <a href="{{ route('products.create') }}" class="btn btn-primary shadow-sm rounded-pill fw-bold">
                <i class="bi bi-plus-circle"></i> Tambah Produk
            </a>
        @endauth
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @forelse($products as $product)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card">
                    <div class="position-relative">
                        {{-- PERBAIKAN DI SINI: Memanggil gambar dari storage --}}
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="card-img-top" alt="{{ $product->name }}" 
                                 style="height: 180px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=No+Image" 
                                 class="card-img-top" alt="No Image" 
                                 style="height: 180px; object-fit: cover;">
                        @endif
                        
                        <span class="position-absolute top-0 end-0 m-2 badge bg-dark opacity-75 rounded-pill">
                            {{ $product->category }}
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mb-1 text-dark text-truncate">{{ $product->name }}</h5>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold text-success fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <small class="text-muted">Stok: <strong>{{ $product->stock }}</strong></small>
                        </div>

                        <div class="mt-auto">
                            @auth
                                <div class="d-flex gap-2">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning btn-sm w-100 fw-bold rounded-pill">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="w-100">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 fw-bold rounded-pill" onclick="return confirm('Hapus produk ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                @if($product->stock > 0)
                                    <button type="button" class="btn btn-success w-100 fw-bold rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCart{{ $product->id }}">
                                        <i class="bi bi-cart-plus"></i> Masukkan Keranjang
                                    </button>
                                @else
                                    <button class="btn btn-secondary w-100 fw-bold rounded-pill" disabled>Stok Habis</button>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            @guest
            <div class="modal fade" id="modalCart{{ $product->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow">
                        <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold">Atur Jumlah</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center pt-2">
                                <p class="text-muted mb-3">{{ $product->name }}</p>
                                <div class="input-group mb-3 w-75 mx-auto">
                                    <button class="btn btn-outline-secondary" type="button" onclick="changeQty({{ $product->id }}, -1)">-</button>
                                    <input type="number" name="quantity" id="qty{{ $product->id }}" class="form-control text-center fw-bold" value="1" min="1" max="{{ $product->stock }}">
                                    <button class="btn btn-outline-secondary" type="button" onclick="changeQty({{ $product->id }}, 1, {{ $product->stock }})">+</button>
                                </div>
                                <small class="text-success fw-bold">Tersedia: {{ $product->stock }}</small>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold">Tambahkan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endguest

        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-box2 fs-1 text-muted opacity-25"></i>
                <p class="text-muted mt-2">Belum ada produk untuk ditampilkan.</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.1) !important;
    }
    /* Mencegah input number menampilkan spinner panah */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>

<script>
    function changeQty(id, delta, max = 999) {
        let input = document.getElementById('qty' + id);
        let val = parseInt(input.value) + delta;
        if (val >= 1 && val <= max) {
            input.value = val;
        }
    }
</script>
@endsection