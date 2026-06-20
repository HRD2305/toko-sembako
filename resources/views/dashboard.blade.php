@extends('layouts.app')

@section('title', 'Panel Kendali Admin')

@section('content')
<div class="mt-2">
    <div class="p-4 mb-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #198754 0%, #145c32 100%); color: white;">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-speedometer2 fs-1"></i>
            <div>
                <h2 class="fw-bold mb-0">Laporan & Kasir Admin</h2>
                <p class="mb-0 opacity-75">Pantau pendapatan, keuntungan, dan riwayat penjualan.</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <h6 class="text-muted text-uppercase fw-bold small">Total Produk</h6>
                    <h2 class="fw-bold text-dark">{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <h6 class="text-muted text-uppercase fw-bold small">Total Stok Fisik</h6>
                    <h2 class="fw-bold text-dark">{{ $totalStock }}</h2>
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

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history"></i> Riwayat Penjualan</h5>
            <span class="badge bg-primary rounded-pill">{{ $sales->count() }} Transaksi Berhasil</span>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>Produk</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Modal/Pcs</th>
                        <th class="text-end">Jual/Pcs</th>
                        <th class="text-end">Total Bayar</th>
                        <th class="text-end pe-4">Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td class="ps-4 text-muted small">{{ $sale->created_at->format('d M y - H:i') }}</td>
                        <td class="fw-bold">{{ $sale->product_name }}</td>
                        <td class="text-center"><span class="badge bg-dark rounded-pill">{{ $sale->quantity }}</span></td>
                        <td class="text-end text-danger small">Rp {{ number_format($sale->purchase_price, 0, ',', '.') }}</td>
                        <td class="text-end text-primary small">Rp {{ number_format($sale->selling_price, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                        <td class="text-end pe-4 fw-bold text-success">+ Rp {{ number_format($sale->profit, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-receipt fs-1 d-block mb-2"></i>
                            Belum ada riwayat penjualan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection