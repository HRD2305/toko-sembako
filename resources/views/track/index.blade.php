@extends('layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h4 class="fw-bold text-success mb-3"><i class="bi bi-geo-alt-fill"></i> Lacak Pesanan Anda</h4>
                <p class="text-muted small">Masukkan Nomor HP yang Anda gunakan saat checkout untuk melihat status pesanan.</p>
                
                <form action="{{ route('track.search') }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="number" name="customer_phone" class="form-control form-control-lg rounded-start-pill ps-4" placeholder="Contoh: 081234567890" required>
                        <button type="submit" class="btn btn-success px-4 rounded-end-pill fw-bold">Cari Pesanan</button>
                    </div>
                </form>
            </div>

            @if(isset($results))
                <h5 class="fw-bold mb-3">Hasil Pencarian ({{ count($results) }})</h5>
                @forelse($results as $res)
                    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start border-5 @if($res->status == 'Selesai') border-success @elseif($res->status == 'Menunggu Pembayaran') border-warning @else border-primary @endif">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="small text-muted">{{ $res->created_at->format('d M Y, H:i') }}</div>
                                    <h5 class="fw-bold mt-1 mb-0">{{ $res->product_name }}</h5>
                                    <span class="badge bg-light text-dark border mt-2">Jumlah: {{ $res->quantity }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill px-3 py-2 @if($res->status == 'Selesai') bg-success @elseif($res->status == 'Menunggu Pembayaran') bg-warning text-dark @else bg-primary @endif">
                                        {{ $res->status }}
                                    </span>
                                    <div class="fw-bold mt-2 text-success fs-5">Rp {{ number_format($res->total_price, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            @if($res->delivery_method == 'kirim')
                                <hr>
                                <div class="small"><i class="bi bi-truck me-2"></i>Alamat Pengiriman: <span class="text-muted">{{ $res->customer_address }}</span></div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-search display-1 text-muted opacity-25"></i>
                        <p class="text-muted mt-3">Tidak ditemukan pesanan dengan nomor HP tersebut.</p>
                    </div>
                @endforelse
            @endif
        </div>
    </div>
</div>
@endsection