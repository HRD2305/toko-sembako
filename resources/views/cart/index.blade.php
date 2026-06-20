@extends('layouts.app')

@section('title', 'Keranjang & Checkout')

@section('content')
<div class="mt-2">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3 text-success"></i> Keranjang & Checkout</h2>

    @if(session('cart') && count(session('cart')) > 0)
    <div class="row g-4">
        <!-- DAFTAR BELANJA -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3">Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('cart') as $id => $details)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        @if(!empty($details['image']))
                                            <img src="{{ asset('storage/' . $details['image']) }}" class="rounded-3 border shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark small">{{ $details['name'] }}</div>
                                            <div class="text-muted small">Rp {{ number_format($details['price'], 0, ',', '.') }}</div>
                                            <!-- TOMBOL HAPUS -->
                                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0 small text-decoration-none" style="font-size: 0.7rem;">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <!-- KURANG BARANG -->
                                        <form action="{{ route('cart.update', $id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="decrease">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 25px; height: 25px; padding: 0;">-</button>
                                        </form>
                                        
                                        <span class="fw-bold mx-1">{{ $details['quantity'] }}</span>
                                        
                                        <!-- TAMBAH BARANG -->
                                        <form action="{{ route('cart.update', $id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="increase">
                                            <button type="submit" class="btn btn-sm btn-outline-success rounded-circle" style="width: 25px; height: 25px; padding: 0;">+</button>
                                        </form>
                                    </div>
                                </td>
                                <td class="text-end pe-4 fw-bold text-success">
                                    Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="{{ route('home') }}" class="btn btn-light rounded-pill border fw-bold text-muted px-4 shadow-sm mb-4">
                <i class="bi bi-arrow-left me-2"></i>Tambah Produk Lagi
            </a>
        </div>

        <!-- FORMULIR DATA PEMESAN -->
        <div class="col-lg-5">
            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 20px;">
                    <h5 class="fw-bold mb-4 text-success border-bottom pb-2">Data Pemesan & Pengiriman</h5>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="customer_name" class="form-control rounded-3" placeholder="Nama Anda" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">No. HP / WhatsApp</label>
                        <input type="number" name="customer_phone" class="form-control rounded-3" placeholder="08xxxxxxxxxx" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Opsi Pengambilan</label>
                        <select name="delivery_method" id="delivery_method" class="form-select rounded-3" required onchange="toggleAddress()">
                            <option value="ambil">Ambil Sendiri di Toko</option>
                            <option value="kirim">Kirim ke Alamat (Kurir Toko)</option>
                        </select>
                    </div>

                    <div class="mb-4 d-none" id="address_box">
                        <label class="form-label small fw-bold text-danger"><i class="bi bi-geo-alt-fill"></i> Alamat Pengiriman Lengkap</label>
                        <textarea name="customer_address" id="customer_address" class="form-control rounded-3" rows="3" placeholder="Jl. Contoh No. 123..."></textarea>
                    </div>

                    <div class="bg-light p-3 rounded-4 mb-4 border shadow-sm text-center">
                        <span class="text-muted d-block small">Total Harga:</span>
                        <h3 class="fw-bold text-success mb-0">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow-sm py-3 border-0">
                        <i class="bi bi-bag-check-fill me-2"></i>Selesaikan Pesanan & Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
    @else
    <div class="text-center py-5 bg-white rounded-4 shadow-sm border">
        <i class="bi bi-cart-x display-1 text-muted opacity-25"></i>
        <h4 class="mt-3 fw-bold text-muted">Wah, keranjangmu masih kosong!</h4>
        <a href="{{ route('home') }}" class="btn btn-success rounded-pill px-5 fw-bold py-2 shadow mt-3">Mulai Belanja</a>
    </div>
    @endif
</div>

<script>
    function toggleAddress() {
        const method = document.getElementById('delivery_method').value;
        const addressBox = document.getElementById('address_box');
        const addressInput = document.getElementById('customer_address');
        
        if (method === 'kirim') {
            addressBox.classList.remove('d-none');
            addressInput.setAttribute('required', 'required');
        } else {
            addressBox.classList.add('d-none');
            addressInput.removeAttribute('required');
            addressInput.value = '';
        }
    }
</script>
@endsection