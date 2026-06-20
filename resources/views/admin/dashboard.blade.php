@extends('layouts.app')

@section('title', 'Panel Kendali Admin')

@section('content')
<div class="mt-2">
    <!-- Header Dashboard -->
    <div class="p-4 mb-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #198754 0%, #145c32 100%); color: white;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-speedometer2 fs-1"></i>
                <div>
                    <h2 class="fw-bold mb-0">Laporan & Kasir Admin</h2>
                    <p class="mb-0 opacity-75">Pantau pendapatan, keuntungan, dan status pengiriman secara real-time.</p>
                </div>
            </div>
            <div class="text-md-end border-start border-white border-opacity-25 ps-md-4">
                <h5 class="mb-1 fw-bold" id="live-date">{{ $currentTime }}</h5>
                <h3 class="mb-0 fw-black" id="live-clock">00:00:00 <small class="fs-6 opacity-75">WIB</small></h3>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-start border-success border-5">
                <div class="card-body p-4">
                    <h6 class="text-muted text-uppercase fw-bold small">Total Produk</h6>
                    <h2 class="fw-bold text-dark">{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-start border-warning border-5">
                <div class="card-body p-4">
                    <h6 class="text-muted text-uppercase fw-bold small">Total Stok Fisik</h6>
                    <h2 class="fw-bold text-{{ $totalStock <= 10 ? 'danger' : 'dark' }}">{{ $totalStock }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold small opacity-75">Total Pendapatan</h6>
                    <h3 class="fw-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-success text-white">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold small opacity-75">Total Keuntungan</h6>
                    <h3 class="fw-bold">Rp {{ number_format($totalProfit, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if($lowStockProducts->count() > 0)
    <div class="alert alert-warning shadow-sm rounded-4 border-0 mb-4">
        <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill"></i> Peringatan Stok Menipis!</h6>
        <div class="d-flex flex-wrap gap-2">
            @foreach($lowStockProducts as $product)
                <span class="badge bg-danger rounded-pill px-3 py-2">
                    {{ $product->name }} (Sisa: {{ $product->stock }})
                </span>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Tabel Antrian Pesanan -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-success"><i class="bi bi-list-check me-2"></i>Antrian Pesanan & Status</h5>
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-success rounded-pill fw-bold">Kelola Stok</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Waktu & Pemesan</th>
                            <th>Metode</th>
                            <th>Produk</th>
                            <th>Status Pesanan</th>
                            <th class="text-end pe-4">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold text-dark">{{ $sale->customer_name }}</div>
                                <div class="text-muted small">
                                    {{ $sale->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB | 
                                    <span class="text-success fw-bold">{{ $sale->customer_phone }}</span>
                                </div>
                                @if($sale->delivery_method == 'kirim')
                                    <div class="mt-2">
                                        <div class="p-2 bg-light rounded border text-dark shadow-sm" style="font-size: 0.75rem; line-height: 1.4;">
                                            <div class="fw-bold text-danger mb-1"><i class="bi bi-geo-alt-fill me-1"></i>ALAMAT:</div>
                                            {{ $sale->customer_address }}
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($sale->delivery_method == 'kirim')
                                    <span class="badge bg-primary rounded-pill"><i class="bi bi-truck me-1"></i>Kirim</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill"><i class="bi bi-shop me-1"></i>Ambil</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-dark fw-bold small">{{ $sale->product_name }}</div>
                                <span class="badge bg-light text-dark border">x{{ $sale->quantity }}</span>
                            </td>
                            <td>
                                <form action="{{ route('admin.sales.updateStatus', $sale->id) }}" method="POST">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm rounded-pill w-auto fw-bold 
                                        @if($sale->status == 'Menunggu Pembayaran') text-warning 
                                        @elseif($sale->status == 'Selesai') text-success 
                                        @else text-primary @endif" onchange="this.form.submit()">
                                        <option value="Menunggu Pembayaran" @if($sale->status == 'Menunggu Pembayaran') selected @endif>Menunggu Pembayaran</option>
                                        <option value="Dibayar" @if($sale->status == 'Dibayar') selected @endif>Dibayar</option>
                                        <option value="Diproses" @if($sale->status == 'Diproses') selected @endif>Diproses</option>
                                        <option value="Dikirim" @if($sale->status == 'Dikirim') selected @endif>Dikirim</option>
                                        <option value="Selesai" @if($sale->status == 'Selesai') selected @endif>Selesai</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end pe-4 fw-bold text-primary">
                                Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada transaksi tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const timeOptions = { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
        const dateOptions = { timeZone: 'Asia/Jakarta', weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('live-clock').innerHTML = new Intl.DateTimeFormat('en-GB', timeOptions).format(now) + ' <small class="fs-6 opacity-75">WIB</small>';
        document.getElementById('live-date').innerHTML = new Intl.DateTimeFormat('id-ID', dateOptions).format(now);
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
<style>
    .fw-black { font-weight: 900; letter-spacing: 1px; }
</style>
@endsection